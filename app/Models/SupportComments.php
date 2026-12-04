<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportComments extends Model
{
    protected $fillable = [
        'support_post_id',
        'user_id',
        'body',
        'is_solution'
    ];
    public function post() {
        return $this->belongsTo(SupportPost::class, 'support_post_id');
        }
    public function user() {
        return $this->belongsTo(User::class);
    }
}
