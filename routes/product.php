<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/product', [ProductController::class, 'index'])
    ->name('product.index');

Route::get('/product/create', [ProductController::class, 'create'])
    ->name('product.create');

Route::post('/product', [ProductController::class, 'store'])
    ->name('product.store');

Route::get('/product/{product}/edit', [ProductController::class, 'edit'])
    ->whereNumber('product')
    ->name('product.edit');

Route::put('/product/{product}', [ProductController::class, 'update'])
    ->whereNumber('product')
    ->name('product.update');

Route::patch('/product/{product}/status', [ProductController::class, 'toggleStatus'])
    ->whereNumber('product')
    ->name('product.status');