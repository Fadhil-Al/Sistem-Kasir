<?php

use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});

Route::get('/dashboard', function () {
    return view('products.dashboard');
});

Route::get('/kasir', [ProdukController::class, 'kasir'])->name('products.kasir');

Route::get('/produk', [ProdukController::class, 'index'])->name('products.produk');

Route::post('/products', [ProdukController::class, 'store'])->name('products.store');
Route::get('/produk/create', [ProdukController::class, 'create'])->name('products.create');

Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])->name('products.edit');
Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('products.update');

Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('products.destroy');

Route::get('/transaksi', [TransaksiController::class, 'transaksi']);


