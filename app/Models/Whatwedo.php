<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Whatwedo extends Model
{
    protected $table = 'whatwedo';

    protected $fillable = [
        'title',
        'description',
        'image_1',
        'image_2',
        'image_3',
        'image_4',
    ];
}
