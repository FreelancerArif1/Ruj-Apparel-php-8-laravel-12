<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Approach extends Model
{
    protected $table = 'approach';

    protected $fillable = [
        'title',
        'description',
        'image',
        'serial',
        'status',
    ];
}
