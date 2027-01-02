<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Satisfaction extends Model
{
    protected $fillable = [
        'title',
        'description',

        'on_time_delevery_title',
        'on_time_delevery_count',

        'quality_acceptance_title',
        'quality_acceptance_count',

        'happy_partner_title',
        'happy_partner_count',

        'delivered_title',
        'delivered_count',

        'add_info_1',
        'add_info_2',
        'add_info_3',

        'serial',
        'status',
    ];
}