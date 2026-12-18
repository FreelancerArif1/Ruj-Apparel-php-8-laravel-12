<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Strengthslider extends Model
{
    protected $table = 'strengthsliders';

    protected $fillable = [
        'title',
        'description',
        'image',
        'serial',
        'status',
        'icon',
        'link',
    ];
}
