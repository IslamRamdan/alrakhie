<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ProfileController;
use App\Models\Partner;
use App\Models\Video;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $partners = Partner::all();
    $news = \App\Models\News::paginate(3);
    $video = Video::first();


    return view('welcome', compact('partners', 'news', 'video'));
});
Route::get('/who', function () {
    $video = Video::first();

    return view('who', compact('video'));
})->name('who');

Route::get('/about', function () {
    $video = Video::first();
    $partners = \App\Models\Partner::all();

    return view('about', compact('video', 'partners'));
})->name('about');

Route::get('/achievements', function () {
    $partners = \App\Models\Partner::all();
    $achievements = \App\Models\Achievement::get();
    $video = Video::first();

    return view('achievements', compact('partners', 'achievements', 'video'));
})->name('achievements');

Route::get('/certificates', function () {
    $certificates = \App\Models\Certificate::paginate(12);
    $partners = \App\Models\Partner::all();
    $video = Video::first();

    return view('certificates', compact('certificates', 'partners', 'video'));
})->name('certificates');

Route::get('/gallery', function () {
    $galleries = \App\Models\Gallery::paginate(12);
    $partners = \App\Models\Partner::all();
    $video = Video::first();

    return view('gallery', compact('galleries', 'partners', 'video'));
})->name('gallery');

Route::get('/contact-form', function () {
    $partners = \App\Models\Partner::all();
    $video = Video::first();

    return view('contact-form', compact('partners', 'video'));
})->name('contact-form');


Route::get('/dashboard', function () {
    $video = Video::first();

    return view('dashboard', compact('video'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::prefix('admin')->group(function () {
        Route::resource('partners', PartnerController::class);
    });
    Route::prefix('admin')->group(function () {
        Route::resource('gallery', GalleryController::class);
        Route::resource('news', \App\Http\Controllers\NewsController::class);
    });

    Route::prefix('admin')->group(function () {
        Route::resource('certificates', CertificateController::class);
    });
    Route::prefix('admin')->group(function () {
        Route::resource('achievements', AchievementController::class);
    });

    Route::post('/video/save', [GalleryController::class, 'save'])->name('video.save');
});

require __DIR__ . '/auth.php';
