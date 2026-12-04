<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product_Images extends Model
{
    protected $fillable =[
        'product_id',
        'name',
        'is_main',
        'hash'
    ];

    // start relation
    public function product(){
        return $this->belongsTo(Product::class);
    }
    // end relation
}
