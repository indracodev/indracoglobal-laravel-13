<?php

use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/products', 'pages.products')->name('products.index');
Route::view('/products/supresso', 'pages.products-supresso')->name('products.supresso');
Route::view('/products/non-supresso', 'pages.products-non-supresso')->name('products.non-supresso');
Route::view('/foodservice', 'pages.foodservice')->name('foodservice');
Route::view('/equipment', 'pages.equipment')->name('equipment');
Route::view('/businesses', 'pages.businesses')->name('businesses');
Route::view('/store', 'pages.store')->name('store');
Route::view('/news', 'pages.news')->name('news');
Route::view('/downloads', 'pages.downloads')->name('downloads');
Route::view('/career', 'pages.career')->name('career');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');

// Autentikasi
Route::view('/login', 'auth.login')->name('login');

// Panel Admin
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
});