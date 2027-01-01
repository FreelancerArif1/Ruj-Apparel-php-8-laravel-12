<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallerytext extends Model
{
    protected $fillable = [
        'main_title',
        'main_description',
        'slug',

        'globalpresence_tile',
        'globalpresence_icon',
        'globalpresence_description',

        'peoplefirst_tile',
        'peoplefirst_icon',
        'peoplefirst_description',

        'inspiredspaces_tile',
        'inspiredspaces_icon',
        'inspiredspaces_description',

        'globaloffices_tile',
        'globaloffices_icon',
        'globaloffices_description',

        'teammembers_tile',
        'teammembers_icon',
        'teammembers_description',

        'showrooms_tile',
        'showrooms_icon',
        'showrooms_description',

        'purpose_tile',
        'purpose_icon',
        'purpose_description',

        'serial',
        'status',
    ];
}