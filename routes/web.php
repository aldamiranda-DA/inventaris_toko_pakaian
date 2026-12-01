<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\ReportController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login.process');

// Halaman setelah login
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Data barang
    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');

    // Khusus Admin
    Route::middleware('role:admin')->group(function () {

        Route::resource('products', ProductController::class)
            ->except(['index', 'show']);

        Route::resource('categories', CategoryController::class);

        Route::resource('locations', LocationController::class);
    });

    // Detail barang (diletakkan setelah route create)
    Route::get('/products/{product}', [ProductController::class, 'show'])
        ->name('products.show');

    // Barang masuk dan keluar
    Route::get('/stock-movements', [StockMovementController::class, 'index'])
        ->name('stock-movements.index');

    Route::get('/stock-movements/create', [StockMovementController::class, 'create'])
        ->name('stock-movements.create');

    Route::post('/stock-movements', [StockMovementController::class, 'store'])
        ->name('stock-movements.store');

    // Laporan
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
