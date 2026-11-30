<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Halaman Dashboard
Route::get('/', [ProductController::class, 'dashboard'])->name('dashboard');

// CRUD Produk
Route::resource('products', ProductController::class);