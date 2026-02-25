<?php

namespace Workdo\Po\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Workdo\Po\Entities\PurchaseOrder;

class PoController extends Controller
{
    public function dashboard(): Renderable
    {
        return view('po::dashboard');
    }

    public function index(): Renderable
{
    $pos = PurchaseOrder::with('vendor')->orderBy('id', 'desc')->get();
    return view('po::po.index', compact('pos'));
}


    public function create(): Renderable
    {
        // Products from ProductService
        $products = DB::table('product_services')
            ->select('id', 'name', 'purchase_price as price')
            ->where('type', 0)
            ->orderBy('name')
            ->get();

        // Vendors (try common tables)
        $vendors = collect();

        if (DB::getSchemaBuilder()->hasTable('venders')) {
            $vendors = DB::table('venders')->select('id', 'name', 'email')->orderBy('name')->get();
        } elseif (DB::getSchemaBuilder()->hasTable('vendors')) {
            $vendors = DB::table('vendors')->select('id', 'name', 'email')->orderBy('name')->get();
        } elseif (DB::getSchemaBuilder()->hasTable('clients')) {
            $vendors = DB::table('clients')->select('id', 'name', 'email')->orderBy('name')->get();
        }

        return view('po::po.create', compact('products', 'vendors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vendor_id' => 'required|integer',
            'notes' => 'nullable|string',

            'product_id' => 'required|array|min:1',
            'product_id.*' => 'required|integer',

            'quantity' => 'required|array|min:1',
            'quantity.*' => 'required|integer|min:1',

            'price' => 'required|array|min:1',
            'price.*' => 'required|numeric|min:0',
        ]);

        // Generate PO number
        $lastPo = PurchaseOrder::orderBy('id', 'desc')->first();
        $nextNumber = 1;

        if ($lastPo && $lastPo->po_number) {
            $number = preg_replace('/[^0-9]/', '', $lastPo->po_number);
            $nextNumber = (int) $number + 1;
        }

        $poNumber = 'PO-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        // Create PO
        $po = PurchaseOrder::create([
            'po_number'    => $poNumber,
            'vendor_id'    => $request->vendor_id,
            'notes'        => $request->notes,
            'status'       => 'Draft',
            'total'        => 0,
            'created_by'   => auth()->id() ?? null,
            'workspace_id' => function_exists('getActiveWorkSpace') ? getActiveWorkSpace() : null,
        ]);

        // Save items + compute total
        $total = 0;

        foreach ($request->product_id as $i => $productId) {
            $qty = (int) ($request->quantity[$i] ?? 1);
            $price = (float) ($request->price[$i] ?? 0);
            $subtotal = $qty * $price;

            $po->items()->create([
                'product_id' => $productId,
                'quantity'   => $qty,
                'price'      => $price,
                'subtotal'   => $subtotal,
            ]);

            $total += $subtotal;
        }

        $po->update(['total' => $total]);

        return redirect()->route('po.show', $po->id)->with('success', 'PO created successfully.');
    }

    public function show($id): Renderable
    {
        $po = PurchaseOrder::with('items')->findOrFail($id);

        // Vendor info (same logic as create)
        $vendor = null;
        if (DB::getSchemaBuilder()->hasTable('venders')) {
            $vendor = DB::table('venders')->where('id', $po->vendor_id)->first();
        } elseif (DB::getSchemaBuilder()->hasTable('vendors')) {
            $vendor = DB::table('vendors')->where('id', $po->vendor_id)->first();
        } elseif (DB::getSchemaBuilder()->hasTable('clients')) {
            $vendor = DB::table('clients')->where('id', $po->vendor_id)->first();
        }

        // Product name map from product_services
        $productIds = $po->items->pluck('product_id')->filter()->unique()->values();

        $productsMap = DB::table('product_services')
            ->whereIn('id', $productIds)
            ->pluck('name', 'id');

        return view('po::po.show', compact('po', 'vendor', 'productsMap'));
    }

    public function send($id)
    {
        $po = PurchaseOrder::findOrFail($id);
        $po->status = 'Sent';
        $po->save();

        // redirect to view page (like invoice)
        return redirect()->route('po.show', $po->id)->with('success', 'PO Sent successfully.');
    }

   public function download($id)
{
    $po = PurchaseOrder::with('items')->findOrFail($id);

    // Vendor
    $vendor = null;
    if (DB::getSchemaBuilder()->hasTable('venders')) {
        $vendor = DB::table('venders')->where('id', $po->vendor_id)->first();
    } elseif (DB::getSchemaBuilder()->hasTable('vendors')) {
        $vendor = DB::table('vendors')->where('id', $po->vendor_id)->first();
    } elseif (DB::getSchemaBuilder()->hasTable('clients')) {
        $vendor = DB::table('clients')->where('id', $po->vendor_id)->first();
    }

    // Product map
    $productIds = $po->items->pluck('product_id')->filter()->unique()->values();
    $productsMap = DB::table('product_services')
        ->whereIn('id', $productIds)
        ->pluck('name', 'id');

    // ✅ Company = workspace owner/company user
    $company = DB::table('users')
        ->select('id', 'name', 'email', 'mobile_no', 'workspace_id', 'type')
        ->where('workspace_id', $po->workspace_id)
        ->where(function ($q) {
            $q->where('type', 'company')
              ->orWhere('type', 1);
        })
        ->first();

    // fallback: if not found, take workspace created_by
    if (!$company && !empty($po->created_by)) {
        $company = DB::table('users')
            ->select('id', 'name', 'email', 'mobile_no', 'workspace_id', 'type')
            ->where('id', $po->created_by)
            ->first();
    }

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('po::po.print', compact('po', 'vendor', 'productsMap', 'company'));

    return $pdf->download($po->po_number . '.pdf');
}


    public function edit($id): Renderable
    {
        return view('po::po.edit', compact('id'));
    }

    public function update($id)
    {
        return redirect()->route('po.index')->with('success', 'PO updated (dummy).');
    }

    public function destroy($id)
{
    $po = PurchaseOrder::findOrFail($id);

    // ✅ If items exist, delete them first (avoid FK constraint errors)
    if (method_exists($po, 'items')) {
        $po->items()->delete();
    }

    $po->delete();

    return redirect()->route('po.index')->with('success', 'PO deleted successfully.');
}


//vendor
public function vendorIndex(): Renderable
{
    $userId = auth()->id();

    // get vendor row for this logged-in user
    $vendor = DB::table('vendors')->where('user_id', $userId)->first();

    if (!$vendor) {
        abort(403, 'Vendor profile not found for this login.');
    }

    $pos = PurchaseOrder::with('vendor')
        ->where('vendor_id', $vendor->id)
        ->whereIn('status', ['Sent', 'Partially Received', 'Received', 'Accepted', 'Rejected'])
        ->orderBy('id', 'desc')
        ->get();

    return view('po::vendor.po.index', compact('pos'));
}
public function vendorShow($id): Renderable
{
    $userId = auth()->id();

    $vendor = DB::table('vendors')->where('user_id', $userId)->first();
    if (!$vendor) {
        abort(403, 'Vendor profile not found for this login.');
    }

    // ✅ vendor can only open their own PO
    $po = PurchaseOrder::with('items')
        ->where('id', $id)
        ->where('vendor_id', $vendor->id)
        ->firstOrFail();

    // ✅ Company details (who created/sent the PO)
    $company = DB::table('users')
        ->select('id', 'name', 'email', 'mobile_no')
        ->where('id', $po->created_by)
        ->first();

    // fallback: workspace company user
    if (!$company && !empty($po->workspace_id)) {
        $company = DB::table('users')
            ->select('id', 'name', 'email', 'mobile_no', 'workspace_id', 'type')
            ->where('workspace_id', $po->workspace_id)
            ->where(function ($q) {
                $q->where('type', 'company')
                  ->orWhere('type', 1);
            })
            ->first();
    }

    // product names map
    $productIds = $po->items->pluck('product_id')->filter()->unique()->values();
    $productsMap = DB::table('product_services')
        ->whereIn('id', $productIds)
        ->pluck('name', 'id');

    return view('po::vendor.po.show', compact('po', 'vendor', 'productsMap', 'company'));
}


public function vendorAccept($id)
{
    $userId = auth()->id();

    $vendor = DB::table('vendors')->where('user_id', $userId)->first();
    if (!$vendor) {
        abort(403, 'Vendor profile not found for this login.');
    }

    $po = PurchaseOrder::where('id', $id)
        ->where('vendor_id', $vendor->id)
        ->firstOrFail();

    // ✅ allow accept only when Sent
    if ($po->status !== 'Sent') {
        return back()->with('error', 'Only Sent POs can be accepted.');
    }

    $po->status = 'Accepted';
    $po->save();

return redirect()->route('vendor.po.index')
    ->with('success', 'PO Accepted successfully.');
}

public function vendorReject($id)
{
    $userId = auth()->id();

    $vendor = DB::table('vendors')->where('user_id', $userId)->first();
    if (!$vendor) {
        abort(403, 'Vendor profile not found for this login.');
    }

    $po = PurchaseOrder::where('id', $id)
        ->where('vendor_id', $vendor->id)
        ->firstOrFail();

    // ✅ allow reject only when Sent
    if ($po->status !== 'Sent') {
        return back()->with('error', 'Only Sent POs can be rejected.');
    }

    $po->status = 'Rejected';
    $po->save();

    return redirect()->route('vendor.po.index')
        ->with('success', 'PO Rejected successfully.');
}



}
