
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;

// Home
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

// Login
Route::get('/login', function () {
    return view('layouts.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Register
Route::get('/register', function () {
    return view('register');
})->name('register');

// Customer pages
Route::get('/menu', [MenuController::class, 'index'])
    ->name('menu');

Route::get('/orders', function () {
    return view('layouts.orders');
})->name('orders');

Route::get('/customer/categories', [CategoryController::class, 'customerCategories'])
    ->name('customer.categories');

// Admin Dashboard
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('layouts.dashboard');
    })->name('dashboard');

    // Admin Categories
    Route::get('/categories', function () {
        abort_unless(auth()->user()->role === 'admin', 403);

        return app(CategoryController::class)->index();
    })->name('categories');

    Route::post('/categories', function () {
        abort_unless(auth()->user()->role === 'admin', 403);

        return app(CategoryController::class)->store(request());
    })->name('categories.store');

    Route::put('/categories/{id}', function ($id) {
        abort_unless(auth()->user()->role === 'admin', 403);

        return app(CategoryController::class)->update(request(), $id);
    })->name('categories.update');

    Route::delete('/categories/{id}', function ($id) {
        abort_unless(auth()->user()->role === 'admin', 403);

        return app(CategoryController::class)->destroy($id);
    })->name('categories.destroy');

    // Offers
    Route::get('/offers', function () {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('layouts.offers');
    })->name('offers');

    // Customers
    Route::get('/customers', function () {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('layouts.customers');
    })->name('customers');

    // Reports
    Route::get('/reports', function () {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('layouts.reports');
    })->name('reports');

    // Settings
    Route::get('/settings', function () {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('layouts.settings');
    })->name('settings');
});