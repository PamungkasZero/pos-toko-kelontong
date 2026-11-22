<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Kasir (Fase 3)
Route::get('/', function () {
    return redirect()->route('products.index');
})->name('pos.index');

// CRUD Barang (Fase 2)
Route::resource('products', ProductController::class)->except(['show']);

// Riwayat Transaksi (Fase 3)
Route::get('/transactions', function () {
    return 'Riwayat Transaksi (Fase 3)';
})->name('transactions.index');
