<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportPost extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'details',
        'status'
    ];
    public function images(){
        return $this->morphMany(Image::class, 'imageable');
    }
    public function user()     {
        return $this->belongsTo(User::class);
         }
    public function comments() {
     return $this->hasMany(SupportComments::class);
     }
}
