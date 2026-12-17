<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Worldclasspartners extends Model
{
    protected $table = 'worldclasspartners';

    protected $fillable = [
        'title',
        'link',
        'image',
        'serial',
        'status',
    ];
}
