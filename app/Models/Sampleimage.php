<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sampleimage extends Model
{
    protected $fillable = [
        'sampledevelopment_id',
        'image',
        'serial',
        'status',
        'add_info_1',
        'add_info_2',
    ];
}