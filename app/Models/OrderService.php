<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderService extends Model
{
    protected $table = 'orderservices';

    protected $fillable = [
        'title',
        'description',
        'icon',
        'serial',
        'status',
    ];
}
