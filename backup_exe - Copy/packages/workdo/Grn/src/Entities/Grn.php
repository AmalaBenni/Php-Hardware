<?php

namespace Workdo\Grn\Entities;

use Illuminate\Database\Eloquent\Model;

class Grn extends Model
{
    protected $table = 'grns';

    protected $fillable = [
    'grn_number',
    'po_id',
    'vendor_id',
    'received_date',   
    'status',
    'total_received_qty',
    'workspace_id',
    'created_by',
];


    public function items()
    {
        return $this->hasMany(GrnItem::class, 'grn_id');
    }
}
