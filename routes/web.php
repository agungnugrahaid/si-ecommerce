<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LatihanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TentangController;

// Halaman Utama Ecommerce Prodi SI UMBY
Route::get('/', function () {
    return view('home');
})->name('home');

// Halaman Kategori Produk & Filter Kategori
Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori');

// Halaman Katalog Produk Lengkap
Route::get('/produk', [ProdukController::class, 'index'])->name('produk');

// Halaman Tentang Kami
Route::get('/tentang', [TentangController::class, 'index'])->name('tentang');

Route::get('/halo', function () {
    return "Hallo Nama Saya Albert";
});

Route::get('/latihan', [LatihanController::class, 'index']);

Route::get('/latihan-home', function () {
    return view('latihan-home');
});

Route::get('/latihan-tentang', [TentangController::class, 'index']);