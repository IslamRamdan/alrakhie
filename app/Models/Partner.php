<?php

namespace App\Models;

use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    //
    protected $fillable = ['name', 'logo'];
    // accessor لإرجاع رابط الصورة الكامل إذا كان موجودًا
    public function getLogoUrlAttribute()
    {
        if (! $this->logo) return null;
        return Storage::disk('public')->url($this->logo);
    }
}
