<?php

namespace Workdo\Po\Entities;

use Illuminate\Database\Eloquent\Model;

class VendorInvoice extends Model
{
    protected $table = 'vendor_invoices';

   protected $fillable = [
    'po_id',
    'vendor_id',
    'company_id',
    'invoice_no',
    'invoice_date',
    'gst_type',
    'gst_percent',
    'subtotal',
    'cgst_total',
    'sgst_total',
    'igst_total',
    'grand_total',
    'status',
    'sent_at',
];


    public function items()
    {
        return $this->hasMany(VendorInvoiceItem::class, 'invoice_id');
    }
    public function purchaseOrder()
{
    return $this->belongsTo(PurchaseOrder::class, 'po_id');
}

}
