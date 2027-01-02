<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Giants extends Model
{
    protected $fillable = [
        'image',
        'title',
        'link',

        'add_info_1',
        'add_info_2',
        'add_info_3',

        'serial',
        'status',
    ];
}
