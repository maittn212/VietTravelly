<?php

use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\TourController;
use App\Http\Controllers\clients\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/gioi-thieu', [HomeController::class, 'about'])->name('about');
Route::get('/tours', [HomeController::class, 'tours'])->name('tours');
Route::get('/travel-guide', [HomeController::class, 'travelGuide'])->name('travel-guide');
Route::get('/destination', [HomeController::class, 'destination'])->name('destination');
Route::get('/blog', [HomeController::class, 'blog'])->name('blog');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/faqs', [HomeController::class, 'faqs'])->name('faqs');
Route::get('/login', [HomeController::class, 'login'])->name('login');

Route::prefix('admin')->name('admin.')->group(function() {
    Route::get('/', [PageController::class, 'dashboard'])->name('dashboard');
    Route::resource('tours', TourController::class);
});




