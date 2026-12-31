<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Samplecategory extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'image',
        'serial',
        'status',
        'add_info_1',
        'add_info_2',
    ];
}