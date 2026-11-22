<?php

use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Kasir (POS)
Route::get('/', [PosController::class, 'index'])->name('pos.index');
Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');

// Ekspor & Quick Restock Produk (sebelum resource route agar tidak tertabrak parameter ID)
Route::get('/products/export', [ProductController::class, 'export'])->name('products.export');
Route::patch('/products/{product}/restock', [ProductController::class, 'restock'])->name('products.restock');

// CRUD Barang
Route::resource('products', ProductController::class)->except(['show']);

// Riwayat & Laporan Transaksi
Route::get('/transactions/export', [TransactionController::class, 'export'])->name('transactions.export');
Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
Route::get('/transactions/{sale}', [TransactionController::class, 'show'])->name('transactions.show');
