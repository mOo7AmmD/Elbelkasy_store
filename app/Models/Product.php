<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'discount_price',
        'stock',
        'sku',
        'status',
    ];
    // start relation
    public function categorie(){
        return $this->belongsTo(Categories::class,'category_id');
        }
        public function product_image(){
        return $this->hasMany(Product_Images::class);
        }
        public function order_item(){
            return $this->hasMany(Order_Items::class);
    }
    public function cart_item(){
        return $this->hasMany(cart_items::class);
        }


        // end relation

        
          public function scopeSearch($query, $term)
    {
        if (!$term) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('description', 'like', "%{$term}%");
        });
    }

    /**
     * فلترة بالسعر من - إلى
     */
    public function scopePriceBetween($query, $min, $max)
    {
        if ($min !== null) {
            $query->where('price', '>=', $min);
        }

        if ($max !== null) {
            $query->where('price', '<=', $max);
        }

        return $query;
    }

    /**
     * فلترة بالكاتيجوري (المنتج بيتبع كاتيجوري واحدة)
     */
    public function scopeInCategory($query, $categoryId)
    {
        if (!$categoryId) {
            return $query;
        }

        return $query->where('category_id', $categoryId);
    }

    /**
     * الترتيب: الأحدث / الأقدم / الأرخص / الأعلى سعرًا
     */
    public function scopeSortBy($query, $sort)
    {
        if ($sort === 'oldest') {
            return $query->orderBy('created_at', 'asc');
        }

        if ($sort === 'price_low') {
            return $query->orderBy('price', 'asc');
        }

        if ($sort === 'price_high') {
            return $query->orderBy('price', 'desc');
        }

        // الافتراضي: الأحدث أولاً
        return $query->orderBy('created_at', 'desc');
    }
}
