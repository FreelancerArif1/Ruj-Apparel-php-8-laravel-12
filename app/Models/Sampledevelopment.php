<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sampledevelopment extends Model
{
    protected $fillable = [
        'title',
        'short_description',
        'description',
        'banner',
        'image',
        'serial',
        'status',
        'add_info_1',
        'add_info_2',
    ];
}
