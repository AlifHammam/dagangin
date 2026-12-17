<?php

use Illuminate\Support\Facades\Route;

// Rute dipisah per modul. Tiap pemilik fitur mengisi file rute miliknya.
require __DIR__.'/auth.php';

// Semua halaman modul hanya bisa dibuka setelah login.
Route::middleware('auth')->group(function () {
    require __DIR__.'/dashboard.php';
    require __DIR__.'/product.php';
    require __DIR__.'/sale.php';
});
