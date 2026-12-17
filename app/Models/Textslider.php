<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Textslider extends Model
{
    protected $table = 'textslider';

    protected $fillable = [
        'title',
        'link',
        'serial',
        'imagel',
        'status',
    ];
}
