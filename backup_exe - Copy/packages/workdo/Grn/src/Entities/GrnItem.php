<?php

namespace Workdo\Grn\Entities;

use Illuminate\Database\Eloquent\Model;

class GrnItem extends Model
{
    protected $table = 'grn_items';

    protected $fillable = [
        'grn_id',
        'product_id',
        'ordered_qty',
        'received_qty',
    ];

    public function grn()
    {
        return $this->belongsTo(Grn::class, 'grn_id');
    }
}
