<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    //
    protected $fillable = [
        'title_ar',
        'title_en',
        'title_de',
        'description_ar',
        'description_en',
        'description_de'
    ];
}
