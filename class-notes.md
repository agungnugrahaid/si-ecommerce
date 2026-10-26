## This Week (Week6)
Aplikasi
- Bootstrap 5 - https://getbootstrap.com/docs/5.3/examples/blog/
- Adminlte - adminlte.io/themes/v3/index2.html

Struktur Direktori
- resources/views/admin/layout.blade.php - Layout utama
    - partials/
        - sidebar.blade.php - Sidebar
        - header.blade.php - Header
        - footer.blade.php - Footer
        - scripts.blade.php - Scripts
- routes/web.php

Buat Controller Baru
> php artisan make:controller Admin\DashboardController --class="Admin\DashboardController"
> php artisan make:controller Admin\DashboardController

Atau kalau dalam environment docker
> ./vendor/bin/sail bash
>php artisan make:controller Admin\DashboardController

### Kemudian add di Route /routes/web.php

-- Line 9
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

-- Line 25
// Grup Panel Backend Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
});

### Run Command
$ php artisan optimize

   INFO  Caching framework bootstrap, configuration, and metadata.  

  config .............................................................................................................................. 16.72ms DONE
  events ............................................................................................................................... 1.79ms DONE
  routes .............................................................................................................................. 75.31ms DONE
  views .............................................................................................................................. 383.71ms DONE

### Buka Admin Dashboard di web
https://ecommerce.tugaskuliah.id/admin/dashboard

## Week 7 - Laravel Auth
