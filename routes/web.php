<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductVariantController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

// Public pages (no controller needed: they only show a view)
Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

// Public product pages (searching + pagination)
Route::get('/interior', [ProductController::class, 'interior'])->name('interior');
Route::get('/exterior', [ProductController::class, 'exterior'])->name('exterior');

// Slides: "Creating Login Routes"
Route::view('/login', 'login')->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

// Slides: "Grouping Protected Routes"
Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout']);
});

// Slides: "Authorization Using Middleware"
Route::view('/admin', 'admin')
    ->middleware(['auth', AdminOnly::class]);

// Admin-only product CRUD
Route::middleware(['auth', AdminOnly::class])->group(function () {
    Route::resource('products', ProductController::class)->except('show');
    Route::resource('products.variants', ProductVariantController::class)
        ->only(['store', 'update', 'destroy']);
});