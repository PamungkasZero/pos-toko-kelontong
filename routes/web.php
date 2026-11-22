<?php

use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Kasir (POS)
Route::get('/', [PosController::class, 'index'])->name('pos.index');
Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');

// CRUD Barang
Route::resource('products', ProductController::class)->except(['show']);

// Riwayat Transaksi
Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
Route::get('/transactions/{sale}', [TransactionController::class, 'show'])->name('transactions.show');
