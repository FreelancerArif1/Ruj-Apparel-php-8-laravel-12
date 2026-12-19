<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Productcategory extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'parent_id',
        'image',
        'add_info_1',
        'add_info_2',
        'description',
        'have_product',
        'video',
        'serial',
        'status',
    ];

    // Parent Category
    public function parent()
    {
        return $this->belongsTo(Productcategory::class, 'parent_id');
    }

    // Direct Child Categories
    public function children()
    {
        return $this->hasMany(Productcategory::class, 'parent_id')
            ->orderBy('serial', 'asc');
    }

    // Unlimited Nested Children
    public function descendants()
    {
        return $this->children()->with('descendants');
    }

    // Product Relationship
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    // Category Full Path
    public function getFullPathAttribute()
    {
        $path = [];
        $category = $this;

        while ($category) {
            array_unshift($path, $category->title);
            $category = $category->parent;
        }

        return implode(' / ', $path);
    }
}