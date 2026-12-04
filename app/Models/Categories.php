<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    // protected $casts = [
    //     "products"=>"array"
    // ];
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
    ];
    public function products()
    {
        return $this->hasMany(Product::class,'category_id');
    }
    public function images(){
        return $this->morphMany(image::class,"imageable");
    }


}
