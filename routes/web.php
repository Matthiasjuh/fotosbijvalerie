<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/over-mij', [SiteController::class, 'about'])->name('about');
Route::get('/fotoshoots', [SiteController::class, 'shoots'])->name('shoots');
Route::get('/bruiloft', [SiteController::class, 'wedding'])->name('wedding');
Route::get('/portfolio', [SiteController::class, 'portfolio'])->name('portfolio');
Route::get('/contact', [SiteController::class, 'contactPage'])->name('contact.show');
Route::get('/blog', [SiteController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [SiteController::class, 'post'])->name('post');
Route::get('/algemene-voorwaarden', [SiteController::class, 'terms'])->name('terms');
Route::post('/contact', [SiteController::class, 'contact'])->middleware('throttle:5,10')->name('contact');

Route::prefix('beheer')->name('admin.')->group(function () {
    Route::get('/login', [Admin\AuthController::class, 'show'])->name('login');
    Route::post('/login', [Admin\AuthController::class, 'login'])->middleware('throttle:8,5');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::get('/teksten', [Admin\TextController::class, 'edit'])->name('texts');
        Route::post('/teksten', [Admin\TextController::class, 'update']);
        Route::get('/voorwaarden', [Admin\TextController::class, 'terms'])->name('terms');
        Route::post('/voorwaarden', [Admin\TextController::class, 'saveTerms']);
        Route::resource('shoots', Admin\ShootController::class)->except('show');
        Route::post('/posts/upload', [Admin\PostController::class, 'upload'])->name('posts.upload');
        Route::resource('posts', Admin\PostController::class)->except('show');
        Route::get('/fotos', [Admin\PhotoController::class, 'index'])->name('photos');
        Route::post('/fotos', [Admin\PhotoController::class, 'store']);
        Route::put('/fotos/{photo}', [Admin\PhotoController::class, 'update'])->name('photos.update');
        Route::delete('/fotos/{photo}', [Admin\PhotoController::class, 'destroy'])->name('photos.destroy');
        Route::get('/aanvragen', [Admin\InquiryController::class, 'index'])->name('inquiries');
        Route::post('/aanvragen/{inquiry}/afgehandeld', [Admin\InquiryController::class, 'toggle'])->name('inquiries.toggle');
        Route::delete('/aanvragen/{inquiry}', [Admin\InquiryController::class, 'destroy'])->name('inquiries.destroy');
        Route::get('/account', [Admin\AuthController::class, 'account'])->name('account');
        Route::post('/account', [Admin\AuthController::class, 'password']);
    });
});
