<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organisation extends Model
{
    protected $table = 'organisations';

    protected $fillable = [
        'name',
        'slug',
        'status',
        'is_disable',
        'created_by',
    ];

    public function ownerUser()
    {
        // created_by stores the organisation user's id
        return $this->belongsTo(User::class, 'created_by');
    }

    public function users()
    {
        // users.organisation_id points to organisations.id
        return $this->hasMany(User::class, 'organisation_id');
    }
}