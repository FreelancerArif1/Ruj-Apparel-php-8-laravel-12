<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partnertext extends Model
{
    protected $fillable = [
        'main_title',
        'main_description',

        'box_1_title',
        'box_1_icon',
        'box_1_description',

        'box_2_title',
        'box_2_icon',
        'box_2_description',

        'box_3_title',
        'box_3_icon',
        'box_3_description',

        'left_bottom_title',
        'left_bottom_description',

        'right_bottom_title',
        'right_bottom_description',

        'certifications_word',

        'add_info_1',
        'add_info_2',
        'add_info_3',

        'serial',
        'status',
    ];
}
