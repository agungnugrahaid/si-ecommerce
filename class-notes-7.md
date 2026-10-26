# class-notes-7.md
## Ringkasan perubahan hari ini (2024‑10‑26)

### 1️⃣ Model `User.php`
- Perbaikan syntax `$fillable` dan penambahan field **role** sehingga mass‑assignment untuk peran dapat bekerja.

```php
protected $fillable = [
    'name',
    'email',
    'password',
    'role',
];
```

### 2️⃣ Migration `2026_10_26_104606_add_role_to_users_table.php`
- Menambahkan kolom `role` (string, default `mahasiswa`) ke tabel `users`. Migrasi sudah dijalankan (`php artisan migrate`).

### 3️⃣ Seeder **AdminUserSeeder**
- File baru: `database/seeders/AdminUserSeeder.php`
```php
<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@umby.ac.id'],
            [
                'name' => 'Administrator SI UMBY',
                'role' => 'admin',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );
    }
}
```
- `DatabaseSeeder.php` kini memanggil `$this->call(AdminUserSeeder::class);`.

### 4️⃣ Routing (`routes/web.php`)
- **Public pages** (`home`, `kategori`, `produk`, `tentang`).
- **Dashboard route** memeriksa role: admin diarahkan ke admin‑panel, user biasa ke Breeze dashboard.
- **Admin group** dilindungi middleware `auth` dan abort 403 untuk non‑admin.
- Semua route admin berada di prefix `admin.` (`/admin/dashboard`).

### 5️⃣ Blade Header (`resources/views/partials/header.blade.php`)
- UI login‑logout berbasis peran:
  - `@auth` → tampil “Halo, {Nama}” + tombol **Keluar**.
  - `@else` → tautan **Masuk** & **Daftar**.
- Styling tailwind untuk tampilan premium.

### 6️⃣ Admin Navbar (`resources/views/admin/partials/navbar.blade.php`)
- Home → admin dashboard.
- “Lihat Toko” (link ke storefront dengan target `_blank`).
- Dropdown profil admin dengan opsi Pengaturan Akun & Logout (placeholder).

### 7️⃣ Lain‑lain
- **Composer & NPM**: `composer install` & `npm install` dijalankan (file `composer.json`, `package.json` di‑update).
- **Vite**: `vite.config.js` ditambahkan/diubah untuk compile assets.
- **Breeze**: semua file auth (login, register, verify, reset, dll.) ter‑generate di `resources/views/auth/*` dan route‑nya di `routes/auth.php`.
- **Test suite**: feature‑tests dibuat (`tests/Feature/Auth/*`, `tests/Feature/ProfileTest.php`).

### 8️⃣ Commit
- Semua perubahan di‑stage (`git add -A`) dan di‑commit dengan pesan:
```
Add AdminUserSeeder, role column handling, route/auth updates,
header Blade auth UI, and documentation (class-notes-7)
```

---
## 🚀 Cara login admin di browser
1. Pastikan Sail berjalan: `./vendor/bin/sail up -d`.
2. Buka aplikasi: `http://localhost` (atau nilai `APP_URL` di `.env`).
3. Klik **Login** → masukkan:
   - **Email:** `admin@umby.ac.id`
   - **Password:** `admin123`
4. Setelah login, Anda akan **di‑redirect ke** `/admin/dashboard`.
5. Header menampilkan “Halo, Administrator” dan tombol **Keluar**.

---
### 📌 Troubleshooting umum
| Masalah | Penyebab | Solusi |
|---|---|---|
| “These credentials do not match our records.” | Admin belum ter‑seed atau password tidak ter‑hash. | Jalankan `php artisan db:seed` (atau `php artisan db:seed --class=AdminUserSeeder`). |
| Redirect tidak ke `/admin/dashboard` | Role pada user bukan `admin`. | Periksa kolom `role` di tabel `users` (`SELECT role FROM users WHERE email='admin@umby.ac.id';`). |
| Header tidak menampilkan “Halo, …” | Cache route atau view. | `php artisan route:clear && php artisan view:clear` lalu refresh. |
| Akses admin panel ditolak (403) | User non‑admin mencoba mengakses `/admin/*`. | Login sebagai admin atau ubah peran di tabel `users`. |

---
## 🎯 Langkah selanjutnya (opsional)
- Buat middleware `CheckAdmin` untuk melindungi semua route admin secara terpusat.
- Tambahkan halaman pengaturan akun admin (ubah nama, password, role).
- Kembangkan dashboard admin UI dengan statistik toko, manajemen produk, kategori, dll.

Jika ada hal lain yang ingin Anda tambahkan atau pertanyaan lebih lanjut, beri tahu saya! 🚀
