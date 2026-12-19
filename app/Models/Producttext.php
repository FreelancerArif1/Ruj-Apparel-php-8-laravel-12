<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producttext extends Model
{
    protected $table = 'producttexts';

    protected $fillable = [
        'home_page_title',
        'home_page_description',

        'product_page_title',
        'product_page_description',
        'product_page_image',

        'product_page_product_title',
        'product_page_loocking_for_title',
        'product_page_loocking_for_description',

        'add_info_1',
        'add_info_2',
    ];
}
