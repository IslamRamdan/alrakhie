<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    //
    protected $fillable = [
        'date',
        'title_ar',
        'description_ar',
        'title_en',
        'description_en',
        'title_de',
        'description_de',
    ];

    protected $casts = [
        'date' => 'date',
    ];
}
