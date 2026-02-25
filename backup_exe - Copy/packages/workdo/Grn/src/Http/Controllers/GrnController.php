<?php

namespace Workdo\Grn\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Support\Facades\DB;
use Workdo\Grn\Entities\Grn;
use Illuminate\Http\Request;
use Workdo\Grn\Entities\GrnItem;
use Workdo\Po\Entities\PurchaseOrder;

class GrnController extends Controller
{
    public function index(): Renderable
    {
        $grns = Grn::orderBy('id', 'desc')->get();
        return view('grn::grn.index', compact('grns'));
    }

    public function create(): Renderable
    {
        return view('grn::grn.create');
    }

    public function getPoByNumber($poNumber)
    {
        // Load PO with items
        $po = \Workdo\Po\Entities\PurchaseOrder::with('items')
            ->where('po_number', $poNumber)
            ->first();

        if (!$po) {
            return response()->json(['status' => false, 'message' => 'PO not found']);
        }

        // Vendor (try common tables)
        $vendor = null;

        if (DB::getSchemaBuilder()->hasTable('venders')) {
            $vendor = DB::table('venders')->where('id', $po->vendor_id)->first();
        } elseif (DB::getSchemaBuilder()->hasTable('vendors')) {
            $vendor = DB::table('vendors')->where('id', $po->vendor_id)->first();
        } elseif (DB::getSchemaBuilder()->hasTable('clients')) {
            $vendor = DB::table('clients')->where('id', $po->vendor_id)->first();
        }

        // Product info (name + purchase price)
        $productIds = $po->items->pluck('product_id')->filter()->unique()->values();

        $productRows = DB::table('product_services')
            ->select('id', 'name', 'purchase_price')
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        // Build item list
        $items = $po->items->map(function ($item) use ($productRows) {
            $p = $productRows->get($item->product_id);

            return [
                'product_id'   => $item->product_id,
                'product_name' => $p->name ?? ('#' . $item->product_id),
                'price'        => (float) ($p->purchase_price ?? 0),
                'ordered_qty'  => (int) ($item->quantity ?? 0),
            ];
        });

        return response()->json([
            'status'    => true,
            'po_id'     => $po->id,
            'vendor_id' => $po->vendor_id,
            'vendor'    => [
                'name'  => $vendor->name ?? '-',
                'email' => $vendor->email ?? '-',
                'mobile_no' => $vendor->mobile_no ?? '-',

            ],
            'items'     => $items,
        ]);
    }
   public function store(Request $request)
{
    $request->validate([
        'po_id' => 'required|integer',
        'vendor_id' => 'required|integer',

        // ✅ received date validation
        'received_date' => 'required|date',

        'product_id' => 'required|array|min:1',
        'product_id.*' => 'required|integer',

        'ordered_qty' => 'required|array|min:1',
        'ordered_qty.*' => 'required|integer|min:0',

        'received_qty' => 'required|array|min:1',
        'received_qty.*' => 'required|integer|min:0',
    ]);

    DB::beginTransaction();

    try {
        // Load PO
        $po = PurchaseOrder::with('items')->findOrFail($request->po_id);

        // ✅ Generate GRN number (GRN-0001...)
        $last = \Workdo\Grn\Entities\Grn::orderBy('id', 'desc')->first();
        $next = 1;

        if ($last && $last->grn_number) {
            $num = preg_replace('/[^0-9]/', '', $last->grn_number);
            $next = ((int)$num) + 1;
        }

        $grnNumber = 'GRN-' . str_pad($next, 4, '0', STR_PAD_LEFT);

        $workspaceId = function_exists('getActiveWorkSpace') ? getActiveWorkSpace() : null;

        // ✅ Create GRN
        $grn = \Workdo\Grn\Entities\Grn::create([
            'grn_number' => $grnNumber,
            'po_id' => $po->id,
            'vendor_id' => $request->vendor_id,

            // ✅ store received date
            'received_date' => $request->received_date,

            'status' => 'Draft',
            'total_received_qty' => 0,
            'workspace_id' => $workspaceId,
            'created_by' => auth()->id(),
        ]);

        $totalReceived = 0;

        // Save GRN items + update stock
        foreach ($request->product_id as $i => $pid) {
            $ordered = (int) ($request->ordered_qty[$i] ?? 0);
            $received = (int) ($request->received_qty[$i] ?? 0);

            // Save item
            GrnItem::create([
                'grn_id' => $grn->id,
                'product_id' => $pid,
                'ordered_qty' => $ordered,
                'received_qty' => $received,
            ]);

            $totalReceived += $received;

            // ✅ Update product stock quantity in product_services table
            DB::table('product_services')
                ->where('id', $pid)
                ->increment('quantity', $received);
        }

        // Update GRN totals + status
        $grn->update([
            'total_received_qty' => $totalReceived,
            'status' => 'Completed',
        ]);

        // ✅ Update PO status based on received vs ordered
        $totalOrdered = $po->items->sum('quantity');

        $poStatus = 'Partially Received';
        if ($totalReceived >= $totalOrdered) {
            $poStatus = 'Received';
        }

        $po->update(['status' => $poStatus]);

        DB::commit();

        return redirect()->route('grn.index')->with('success', 'GRN created successfully.');
    } catch (\Throwable $e) {
        DB::rollBack();
        return back()->with('error', $e->getMessage());
    }
}


}
