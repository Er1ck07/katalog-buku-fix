<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

// Redirect home to books
Route::redirect('/', '/books', 301);

// Books CRUD routes
Route::resource('books', BookController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);