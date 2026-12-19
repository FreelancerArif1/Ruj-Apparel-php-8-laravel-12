<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'description',
        'image',
        'banner',
        'video',
        'serial',
        'status',
        'additional_info_1',
        'additional_info_2',
    ];

    public function category()
    {
        return $this->belongsTo(Productcategory::class, 'category_id');
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    
}