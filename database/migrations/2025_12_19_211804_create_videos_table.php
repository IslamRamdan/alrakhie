<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->string('video_url')->nullable();
            // العنوان باللغات الثلاث
            $table->string('title_ar')->nullable();
            $table->string('title_en')->nullable();
            $table->string('title_de')->nullable();

            // رقم واتساب
            $table->string('whatsapp_number')->nullable();

            // 4 أرقام هواتف أخرى
            $table->string('phone1')->nullable();
            $table->string('phone2')->nullable();
            $table->string('phone3')->nullable();
            $table->string('phone4')->nullable();

            // 2 بريد إلكتروني
            $table->string('email1')->nullable();
            $table->string('email2')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
