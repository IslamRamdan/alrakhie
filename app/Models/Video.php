<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    //
    protected $table = 'videos';

    // الحقول القابلة للتعبئة
    protected $fillable = [
        'video_url',
        'title_ar',
        'title_en',
        'title_de',
        'whatsapp_number',
        'phone1',
        'phone2',
        'phone3',
        'phone4',
        'email1',
        'email2',
    ];
}
