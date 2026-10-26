<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

// ---------------------------------------------------------------------
// Public pages
// ---------------------------------------------------------------------
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori');
Route::get('/produk',    [ProdukController::class,    'index'])->name('produk');
Route::get('/tentang',  [TentangController::class,   'index'])->name('tentang');

// ---------------------------------------------------------------------
// Dashboard – redirect admin ke admin‑panel
// ---------------------------------------------------------------------
Route::get('/dashboard', function () {
    // Jika yang login adalah admin, arahkan ke admin dashboard
    if (auth()->check() && auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    // User biasa → Breeze dashboard
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ---------------------------------------------------------------------
// Auth‑protected user profile routes (Breeze)
// ---------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ---------------------------------------------------------------------
// Admin panel – hanya untuk role = admin
// ---------------------------------------------------------------------
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/dashboard', function () {
            // Cegah mahasiswa/non‑admin masuk ke admin panel
            if (auth()->user()->role !== 'admin') {
                abort(403, 'Akses Ditolak: Anda tidak memiliki hak akses administrator.');
            }
            return app(AdminDashboardController::class)->index();
        })->name('dashboard');
    });

// ---------------------------------------------------------------------
// Breeze auth routes (login, register, reset password, dll)
// ---------------------------------------------------------------------
require __DIR__.'/auth.php';

