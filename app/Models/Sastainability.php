<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sastainability extends Model
{
    protected $fillable = [
        'main_title',
        'main_description',
        'slug',
        'background_image',
        'video_title',
        'video',
        'video_image',

        'box_1_title',
        'box_1_icon',
        'box_1_description',

        'box_2_title',
        'box_2_icon',
        'box_2_description',

        'box_3_title',
        'box_3_icon',
        'box_3_description',

        'box_4_title',
        'box_4_icon',
        'box_4_description',

        'box_bellow_title_1',
        'box_bellow_title_2',
    ];
}