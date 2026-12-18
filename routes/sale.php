<?php

use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

// Rute penjualan ini sudah dibungkus middleware auth pada routes/web.php.
Route::get('/sale', [SaleController::class, 'index'])->name('sale.index');
Route::get('/sale/create', [SaleController::class, 'create'])->name('sale.create');
Route::post('/sale', [SaleController::class, 'store'])->name('sale.store');
Route::get('/sale/{sale}', [SaleController::class, 'show'])
    ->whereNumber('sale')
    ->name('sale.show');
