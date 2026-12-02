<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::get('/products/{category}', [ProductController::class, 'index'])->name('products.index');
Route::redirect('/interior', '/products/interior', 301);
Route::redirect('/exterior', '/products/exterior', 301);