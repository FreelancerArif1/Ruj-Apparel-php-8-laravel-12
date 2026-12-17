<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Storygallery extends Model
{
    protected $table = 'storygallery';

    protected $fillable = [
        'title',
        'image',
        'description',
        'serial',
        'status',
    ];
}
