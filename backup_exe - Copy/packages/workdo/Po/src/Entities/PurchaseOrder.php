<?php

namespace Workdo\Po\Entities;

use Illuminate\Database\Eloquent\Model;
use Workdo\Account\Entities\Vender;

class PurchaseOrder extends Model
{
    protected $table = 'purchase_orders';

    protected $fillable = [
        'po_number',
        'vendor_id',
        'po_date',
        'notes',
        'status',
        'total',
        'created_by',
        'workspace_id',
    ];

    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    // ✅ add this
    public function vendor()
    {
        return $this->belongsTo(Vender::class, 'vendor_id');
    }
}
