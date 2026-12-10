<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductVariantController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

Route::get('/interior', [ProductController::class, 'interior'])->name('interior');
Route::get('/exterior', [ProductController::class, 'exterior'])->name('exterior');

Route::view('/login', 'login')->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

Route::middleware('auth')->group(function () {
    Route::redirect('/dashboard', '/products')->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::view('/admin', 'admin')
    ->middleware(['auth', AdminOnly::class]);

Route::middleware(['auth', AdminOnly::class])->group(function () {
    Route::resource('products', ProductController::class)->except('show');
    Route::resource('products.variants', ProductVariantController::class)
        ->only(['store', 'update', 'destroy']);
});