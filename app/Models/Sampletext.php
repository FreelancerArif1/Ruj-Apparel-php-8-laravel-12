<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sampletext extends Model
{
    protected $fillable = [
        'main_title',
        'main_description',

        'turnaround_time_title',
        'turnaround_time_icon',
        'turnaround_time_count',
        'turnaround_time_description',

        'first_sample_title',
        'first_sample_icon',
        'first_sample_count',
        'first_sample_description',

        'fast_turnaround_title',
        'fast_turnaround_icon',
        'fast_turnaround_description',

        'quality_assured_title',
        'quality_assured_icon',
        'quality_assured_description',

        'production_ready_title',
        'production_ready_icon',
        'production_ready_description',

        'sample_procces_1',
        'sample_procces_2',
        'sample_procces_3',
        'sample_procces_4',
        'sample_procces_5',
    ];
}