<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;

// Menampilkan semua barang
Route::get('/products', [ProductApiController::class, 'index']);

// Menampilkan detail barang
Route::get('/products/{id}', [ProductApiController::class, 'show']);

// Menambahkan barang
Route::post('/products', [ProductApiController::class, 'store']);

// Mengubah barang
Route::put('/products/{id}', [ProductApiController::class, 'update']);

// Menghapus barang
Route::delete('/products/{id}', [ProductApiController::class, 'destroy']);
