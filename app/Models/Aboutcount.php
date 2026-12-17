<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aboutcount extends Model
{
    protected $table = 'aboutcount';

    protected $fillable = [
        'title',
        'count',
        'image',
        'serial',
        'status',
        'suffix'
    ];
}
