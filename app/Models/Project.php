<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'project_name',
        'location',
        'executed_at',
        'details',
        'client_name',
        'client_review'
    ];
public function images()
{

     return $this->morphMany(Image::class, 'imageable');
}
}
