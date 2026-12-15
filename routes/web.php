<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::redirect('/products', '/');
Route::resource('products', ProductController::class)->except(['index', 'show']);