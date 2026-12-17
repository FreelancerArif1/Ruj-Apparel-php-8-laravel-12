<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Statistics extends Model
{
    protected $fillable = [
        'title',
        'counting',
        'serial',
        'status',
        'created_at',
        'updated_at',
    ];
}