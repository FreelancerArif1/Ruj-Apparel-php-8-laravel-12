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
                'image_1_title',
        'image_1_slogan',

        'image_2_title',
        'image_2_slogan',

        'image_3_title',
        'image_3_slogan',

        'image_4_title',
        'image_4_slogan',
    ];
}
