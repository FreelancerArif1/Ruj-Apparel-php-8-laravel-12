<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sastainabilitypage extends Model
{
    protected $fillable = [
        'main_title',
        'main_description',
        'background_image',

        'counting_box_1_title',
        'counting_box_1_count',

        'counting_box_2_title',
        'counting_box_2_count',

        'counting_box_3_title',
        'counting_box_3_count',

        'counting_box_4_title',
        'counting_box_4_count',

        'counting_box_5_title',
        'counting_box_5_count',

        'commitment_title',
        'commitment_description',
        'commitment_image',
        'commitment_image_title',
        'commitment_image_icon',
        'commitment_image_description',

        'certifications_up_title',
        'certifications_bottom_title',
        'certifications_word',

        'partner_up_title',
        'partner_bottom_title',
    ];
}
