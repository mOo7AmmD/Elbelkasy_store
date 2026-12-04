<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'city',
        'area',
        'street',
        'building',
        'floor',
        'apartment',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
