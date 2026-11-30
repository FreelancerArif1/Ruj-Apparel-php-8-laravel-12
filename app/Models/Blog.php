<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'short_description',
        'description',
        'image',
        'banner',
        'serial',
        'views',
        'created_by',
        'comments',
        'status',
        'category_id',
        'slug',
    ];
}
