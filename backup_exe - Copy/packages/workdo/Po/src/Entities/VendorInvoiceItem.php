<?php

namespace Workdo\Po\Entities;

use Illuminate\Database\Eloquent\Model;

class VendorInvoiceItem extends Model
{
    protected $table = 'vendor_invoice_items';

    protected $fillable = [
        'invoice_id','product_id','product_name',
        'qty','price','taxable','cgst','sgst','igst','line_total'
    ];
}
