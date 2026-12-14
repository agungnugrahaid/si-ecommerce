<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Middleware\AdminMiddleware;


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori');
Route::get('/produk', [ProdukController::class, 'index'])->name('produk');
Route::get('/produk/{key}', [ProdukController::class, 'show'])->name('produk.detail');
Route::get('/tentang', [TentangController::class, 'index'])->name('tentang');


Route::get('/dashboard', function () {
    // Jika yang login ternyata admin, arahkan ke AdminLTE
    if (auth()->check() && auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// //Admin
// Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
//     Route::get('/dashboard', function () {
//         // Blokir jika mahasiswa mencoba masuk ke dashboard admin
//         if (auth()->user()->role !== 'admin') {
//             abort(403, 'Akses Ditolak: Anda tidak memiliki hak akses administrator.');
//         }
//         return app(AdminDashboardController::class)->index();
//     })->name('dashboard');
// });

Route::prefix('admin')->name('admin.')->middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('kategori', AdminKategoriController::class)
        ->except(['show']);

    Route::resource('produk', AdminProdukController::class)
        ->except(['show'])
        ->parameters(['produk' => 'key']);

});

// Memuat rute login, register, dan reset password dari Breeze
require __DIR__.'/auth.php';