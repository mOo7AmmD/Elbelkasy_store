<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'old_price',
        'offer_name'
];
    public function images()
    {
         return $this->morphMany(Image::class, 'imageable');
    }
}
