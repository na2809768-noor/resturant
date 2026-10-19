<?php

use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'index']);
Route::post('/products', [ProductController::class, 'store']);

Route::put('/products/{id}', [ProductController::class, 'update']);
Route::delete('/products/{id}', [ProductController::class, 'destroy']);

Route::post('/orders', [OrderController::class, 'store']);

/*
|--------------------------------------------------------------------------
| Categories API
|--------------------------------------------------------------------------
*/

Route::get('/categories', [CategoryController::class, 'apiIndex']);