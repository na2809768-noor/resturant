<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/register', function () {
    return view('register');
})->name('register');
Route::get('/products',[ProductController::class,'index']
)->name('products');

Route::get('/home', function () {
    return view('home');
})->name('home');
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/menu', [ProductController::class, 'index'])->name('menu');
 Route::get('/categories', function () { return view('categories'); })->name('categories');
 Route::get('/offers', function () {
    return view('offers');
})->name('offers');
 Route::get('/cart', function () {
    return view('cart');
})->name('cart'); 

Route::get('/orders', function () {
    return view('orders');
})->name('orders');