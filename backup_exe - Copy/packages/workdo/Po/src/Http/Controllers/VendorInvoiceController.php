<?php

namespace Workdo\Po\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Workdo\Po\Entities\PurchaseOrder;
use Barryvdh\DomPDF\Facade\Pdf;   
use Illuminate\Support\Facades\Mail; 


use Workdo\Po\Entities\VendorInvoice;
use Workdo\Po\Entities\VendorInvoiceItem;

class VendorInvoiceController extends Controller
{
    // STEP 1: Show editable invoice page
    public function create($poId)
{
    $userId = auth()->id();

    $vendor = DB::table('vendors')->where('user_id', $userId)->first();
    abort_if(!$vendor, 403, 'Vendor profile not found.');

    $po = PurchaseOrder::with('items')
        ->where('id', $poId)
        ->where('vendor_id', $vendor->id)
        ->firstOrFail();

    abort_if($po->status !== 'Accepted', 403);

    // ✅ if invoice already created for this PO -> redirect to invoice page
    $existing = VendorInvoice::where('po_id', $po->id)
        ->where('vendor_id', $vendor->id)
        ->first();

    if ($existing) {
        return redirect()
            ->route('vendor.invoice.show', $existing->id)
            ->with('success', 'Invoice already created for this Purchase Order.');
        // if you prefer red alert:
        // ->with('error', 'Invoice already created for this Purchase Order.');
    }

    return view('po::vendor.invoice.create', compact('po'));
}

    // STEP 2: Store invoice after editing qty
    public function store(Request $request, $poId)
    {
        $userId = auth()->id();

        $vendor = DB::table('vendors')->where('user_id', $userId)->first();
        abort_if(!$vendor, 403);

        $po = PurchaseOrder::with('items')
            ->where('id', $poId)
            ->where('vendor_id', $vendor->id)
            ->firstOrFail();

        $gstType = 'CGST_SGST';
        $gstPercent = 18;

        $subtotal = 0;

        DB::beginTransaction();
        try {

            $invoiceNo = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(5));

            $invoice = VendorInvoice::create([
                'po_id' => $po->id,
                'vendor_id' => $vendor->id,
                'company_id' => $po->created_by ?? null,
                'invoice_no' => $invoiceNo,
                'invoice_date' => date('Y-m-d'),
                'gst_type' => $gstType,
                'gst_percent' => $gstPercent,
            ]);

            foreach ($po->items as $item) {

                $qty = (float)$request->qty[$item->id];

                if ($qty <= 0) continue;

                if ($qty > $item->quantity) {
                    throw new \Exception("Invoice qty cannot exceed PO qty.");
                }

                $taxable = $qty * $item->price;
                $subtotal += $taxable;

                $lineTax = ($taxable * $gstPercent) / 100;

                $cgst = $lineTax / 2;
                $sgst = $lineTax / 2;
                $igst = 0;

                $lineTotal = $taxable + $lineTax;

                $productName = DB::table('product_services')
                    ->where('id', $item->product_id)
                    ->value('name');

                VendorInvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'product_id' => $item->product_id,
                    'product_name' => $productName,
                    'qty' => $qty,
                    'price' => $item->price,
                    'taxable' => $taxable,
                    'cgst' => $cgst,
                    'sgst' => $sgst,
                    'igst' => $igst,
                    'line_total' => $lineTotal,
                ]);
            }

            $taxTotal = ($subtotal * $gstPercent) / 100;

            $invoice->update([
                'subtotal' => $subtotal,
                'cgst_total' => $taxTotal / 2,
                'sgst_total' => $taxTotal / 2,
                'grand_total' => $subtotal + $taxTotal,
            ]);

            DB::commit();

            return redirect()->route('vendor.invoice.show', $invoice->id);

        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    // Show final invoice page
public function show($invoiceId)
{
    $invoice = VendorInvoice::with('items')->findOrFail($invoiceId);

    // authorize vendor
    $userId = auth()->id();
    $vendor = DB::table('vendors')->where('user_id', $userId)->first();
    abort_if(!$vendor || $invoice->vendor_id != $vendor->id, 403);

    // ✅ Buyer/Company from users table
    $company = DB::table('users')->where('id', $invoice->company_id)->first();

    return view('po::vendor.invoice.show', compact('invoice', 'vendor', 'company'));
}
public function downloadPdf($invoiceId)
{
    $invoice = VendorInvoice::with('items')->findOrFail($invoiceId);

    // authorize vendor
    $userId = auth()->id();
    $vendor = DB::table('vendors')->where('user_id', $userId)->first();
    abort_if(!$vendor || $invoice->vendor_id != $vendor->id, 403);

    // Company from users table (as you decided)
    $company = DB::table('users')->where('id', $invoice->company_id)->first();

    $pdf = Pdf::loadView('po::vendor.invoice.pdf', compact('invoice', 'vendor', 'company'))
        ->setPaper('A4', 'portrait');

    return $pdf->download($invoice->invoice_no . '.pdf');
}
public function send($invoiceId)
{
    $invoice = VendorInvoice::findOrFail($invoiceId);

    $userId = auth()->id();
    $vendor = DB::table('vendors')->where('user_id', $userId)->first();
    abort_if(!$vendor || $invoice->vendor_id != $vendor->id, 403);

    if ($invoice->status === 'Sent') {
        return redirect()->route('vendor.po.index')->with('success', 'Invoice already sent.');
    }

    $invoice->status = 'Sent';
    $invoice->sent_at = now();
    $invoice->save();

    return redirect()->route('vendor.po.index')->with('success', 'Invoice sent successfully.');
}

public function companyIndex()
{
    $companyId = auth()->id();

    $invoices = VendorInvoice::with('purchaseOrder')   // ✅ add this
        ->where('company_id', $companyId)
        ->where('status', 'Sent')
        ->orderByDesc('id')
        ->get();

    return view('po::company.invoice.index', compact('invoices'));
}


public function companyShow($invoiceId)
{
    $companyId = auth()->id();

$invoice = VendorInvoice::with(['items','purchaseOrder'])
        ->where('id', $invoiceId)
        ->where('company_id', $companyId)
        ->where('status', 'Sent')
        ->firstOrFail();

    $vendor = DB::table('vendors')->where('id', $invoice->vendor_id)->first();
    $company = DB::table('users')->where('id', $companyId)->first();

    return view('po::company.invoice.show', compact('invoice', 'vendor', 'company'));
}
public function companyDownloadPdf($invoiceId)
{
    $companyId = auth()->id();

$invoice = VendorInvoice::with(['items','purchaseOrder'])
        ->where('id', $invoiceId)
        ->where('company_id', $companyId)
        ->where('status', 'Sent')
        ->firstOrFail();

    $vendor = DB::table('vendors')->where('id', $invoice->vendor_id)->first();
    $company = DB::table('users')->where('id', $companyId)->first();

    $pdf = Pdf::loadView('po::company.invoice.pdf', compact('invoice', 'vendor', 'company'))
        ->setPaper('A4', 'portrait');

    return $pdf->download($invoice->invoice_no . '.pdf');
}



}
