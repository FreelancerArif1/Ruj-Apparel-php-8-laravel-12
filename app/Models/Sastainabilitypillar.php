<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sastainabilitypillar extends Model
{
    protected $fillable = [
        'title',
        'icon',
        'first_description',
        'second_description',

        'add_info_1',
        'add_info_2',
        'add_info_3',

        'serial',
        'status',
    ];
}
