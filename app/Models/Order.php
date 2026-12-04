<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Order extends Model
{


           protected $casts = [
    'shipping_address' => 'array',
    ];

    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'payment_status',
        'total',
        'payment_method',
        'shipping_address',
        'notes',
        'address_id'

    ];
    // start realiton
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function orderItem()
    {
        return $this->hasMany(OrderItems::class);
    }

    // alias عشان الفواتير
    public function items()
    {
        return $this->hasMany(OrderItems::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
    public function address()
{
    return $this->belongsTo(Address::class);
}

    // end realiton
}
