<?php

namespace App\Services;

class ProductCatalog
{
    /**
     * Daftar Kategori Resmi Toko SI UMBY
     */
    public static function getCategories(): array
    {
        return [
            [
                'slug' => 'merchandise',
                'nama' => 'Merchandise & Apparel',
                'deskripsi' => 'Kaos angkatan, jaket hoodie, varsity, dan polo shirt resmi SI UMBY.',
                'icon_path' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z',
            ],
            [
                'slug' => 'modul',
                'nama' => 'Buku & Modul Praktikum',
                'deskripsi' => 'Modul panduan praktikum pemrograman web, basis data, dan rekayasa perangkat lunak.',
                'icon_path' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
            ],
            [
                'slug' => 'aksesoris',
                'nama' => 'Aksesoris & Gadget Kampus',
                'deskripsi' => 'Lanyard ID card, tumbler stainless grafir, flashdisk kayu, dan perlengkapan harian.',
                'icon_path' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
            ],
            [
                'slug' => 'event',
                'nama' => 'Tiket Event & Seminar',
                'deskripsi' => 'Tiket workshop hands-on, seminar nasional teknologi informasi, dan sertifikasi.',
                'icon_path' => 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z',
            ],
        ];
    }

    /**
     * Daftar Semua Produk Toko SI UMBY
     */
    public static function getProducts(): array
    {
        return [
            // 1. Merchandise
            [
                'id' => 1,
                'nama' => 'Hoodie Angkatan SI UMBY Navy Blue (Official)',
                'kategori_slug' => 'merchandise',
                'kategori' => 'Merchandise & Apparel',
                'harga_asli' => 245000,
                'harga' => 185000,
                'diskon' => '24%',
                'is_promo' => true,
                'is_new' => false,
                'tag' => 'Promo Diskon',
                'rating' => '4.9',
                'reviews' => 48,
                'terjual' => 42,
                'sisa_stok' => 6,
                'icon_path' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z',
            ],
            [
                'id' => 2,
                'nama' => 'Kaos Polo SI UMBY Cotton Pique (Navy/White)',
                'kategori_slug' => 'merchandise',
                'kategori' => 'Merchandise & Apparel',
                'harga_asli' => 120000,
                'harga' => 120000,
                'diskon' => null,
                'is_promo' => false,
                'is_new' => true,
                'tag' => 'Baru',
                'rating' => '4.9',
                'reviews' => 12,
                'terjual' => 18,
                'sisa_stok' => 24,
                'icon_path' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z',
            ],
            [
                'id' => 3,
                'nama' => 'Jaket Varsity SI UMBY Leather Sleeve Edition',
                'kategori_slug' => 'merchandise',
                'kategori' => 'Merchandise & Apparel',
                'harga_asli' => 265000,
                'harga' => 265000,
                'diskon' => null,
                'is_promo' => false,
                'is_new' => false,
                'tag' => 'Edisi Khusus',
                'rating' => '5.0',
                'reviews' => 19,
                'terjual' => 25,
                'sisa_stok' => 10,
                'icon_path' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z',
            ],
            [
                'id' => 4,
                'nama' => 'T-Shirt Dies Natalis SI UMBY Combed 30s',
                'kategori_slug' => 'merchandise',
                'kategori' => 'Merchandise & Apparel',
                'harga_asli' => 85000,
                'harga' => 85000,
                'diskon' => null,
                'is_promo' => false,
                'is_new' => false,
                'tag' => 'Favorit',
                'rating' => '4.8',
                'reviews' => 31,
                'terjual' => 56,
                'sisa_stok' => 30,
                'icon_path' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z',
            ],

            // 2. Modul & Buku
            [
                'id' => 5,
                'nama' => 'Paket Bundling Modul Praktikum Pemrograman Web & DB',
                'kategori_slug' => 'modul',
                'kategori' => 'Buku & Modul Praktikum',
                'harga_asli' => 140000,
                'harga' => 110000,
                'diskon' => '21%',
                'is_promo' => true,
                'is_new' => false,
                'tag' => 'Paket Hemat',
                'rating' => '5.0',
                'reviews' => 45,
                'terjual' => 68,
                'sisa_stok' => 12,
                'icon_path' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
            ],
            [
                'id' => 6,
                'nama' => 'Buku Ajar: Rekayasa Sistem Informasi Berbasis Bisnis',
                'kategori_slug' => 'modul',
                'kategori' => 'Buku & Modul Praktikum',
                'harga_asli' => 75000,
                'harga' => 75000,
                'diskon' => null,
                'is_promo' => false,
                'is_new' => true,
                'tag' => 'Edisi 2026',
                'rating' => '4.8',
                'reviews' => 20,
                'terjual' => 34,
                'sisa_stok' => 18,
                'icon_path' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
            ],
            [
                'id' => 7,
                'nama' => 'Modul Praktikum Algoritma & Struktur Data (Python)',
                'kategori_slug' => 'modul',
                'kategori' => 'Buku & Modul Praktikum',
                'harga_asli' => 55000,
                'harga' => 55000,
                'diskon' => null,
                'is_promo' => false,
                'is_new' => false,
                'tag' => 'Modul Resmi',
                'rating' => '4.7',
                'reviews' => 16,
                'terjual' => 40,
                'sisa_stok' => 20,
                'icon_path' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
            ],
            [
                'id' => 8,
                'nama' => 'Buku Panduan Enterprise Architecture Framework',
                'kategori_slug' => 'modul',
                'kategori' => 'Buku & Modul Praktikum',
                'harga_asli' => 80000,
                'harga' => 80000,
                'diskon' => null,
                'is_promo' => false,
                'is_new' => false,
                'tag' => 'Buku Ajar',
                'rating' => '4.9',
                'reviews' => 14,
                'terjual' => 22,
                'sisa_stok' => 15,
                'icon_path' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
            ],

            // 3. Aksesoris
            [
                'id' => 9,
                'nama' => 'Tumbler Stainless Steel Termos Grafir SI UMBY 500ml',
                'kategori_slug' => 'aksesoris',
                'kategori' => 'Aksesoris & Gadget Kampus',
                'harga_asli' => 85000,
                'harga' => 68000,
                'diskon' => '20%',
                'is_promo' => true,
                'is_new' => false,
                'tag' => 'Promo Diskon',
                'rating' => '4.8',
                'reviews' => 22,
                'terjual' => 29,
                'sisa_stok' => 8,
                'icon_path' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
            ],
            [
                'id' => 10,
                'nama' => 'Tali Lanyard Satin SI + Card Holder Kulit Sintetis',
                'kategori_slug' => 'aksesoris',
                'kategori' => 'Aksesoris & Gadget Kampus',
                'harga_asli' => 35000,
                'harga' => 35000,
                'diskon' => null,
                'is_promo' => false,
                'is_new' => true,
                'tag' => 'Restock',
                'rating' => '5.0',
                'reviews' => 41,
                'terjual' => 52,
                'sisa_stok' => 35,
                'icon_path' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
            ],
            [
                'id' => 11,
                'nama' => 'Flashdisk Kayu Custom Grafir Laser SI 32GB',
                'kategori_slug' => 'aksesoris',
                'kategori' => 'Aksesoris & Gadget Kampus',
                'harga_asli' => 75000,
                'harga' => 75000,
                'diskon' => null,
                'is_promo' => false,
                'is_new' => false,
                'tag' => 'Kayu Alami',
                'rating' => '4.8',
                'reviews' => 28,
                'terjual' => 38,
                'sisa_stok' => 15,
                'icon_path' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
            ],
            [
                'id' => 12,
                'nama' => 'Totebag Canvas Heavy Duty SI UMBY Edition',
                'kategori_slug' => 'aksesoris',
                'kategori' => 'Aksesoris & Gadget Kampus',
                'harga_asli' => 45000,
                'harga' => 45000,
                'diskon' => null,
                'is_promo' => false,
                'is_new' => false,
                'tag' => 'Kuat & Tebal',
                'rating' => '4.9',
                'reviews' => 33,
                'terjual' => 60,
                'sisa_stok' => 20,
                'icon_path' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
            ],

            // 4. Tiket Event
            [
                'id' => 13,
                'nama' => 'Tiket Hands-on Workshop: Laravel 11 & Cloud API',
                'kategori_slug' => 'event',
                'kategori' => 'Tiket Event & Seminar',
                'harga_asli' => 45000,
                'harga' => 45000,
                'diskon' => null,
                'is_promo' => false,
                'is_new' => true,
                'tag' => 'Terbatas',
                'rating' => '4.9',
                'reviews' => 15,
                'terjual' => 27,
                'sisa_stok' => 13,
                'icon_path' => 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z',
            ],
            [
                'id' => 14,
                'nama' => 'Tiket Seminar Nasional: AI for Business Intelligence 2026',
                'kategori_slug' => 'event',
                'kategori' => 'Tiket Event & Seminar',
                'harga_asli' => 35000,
                'harga' => 35000,
                'diskon' => null,
                'is_promo' => false,
                'is_new' => false,
                'tag' => 'Sertifikat SKPI',
                'rating' => '5.0',
                'reviews' => 50,
                'terjual' => 90,
                'sisa_stok' => 30,
                'icon_path' => 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z',
            ],
            [
                'id' => 15,
                'nama' => 'Bootcamp Sertifikasi Kompetensi Junior Web Developer',
                'kategori_slug' => 'event',
                'kategori' => 'Tiket Event & Seminar',
                'harga_asli' => 200000,
                'harga' => 150000,
                'diskon' => '25%',
                'is_promo' => true,
                'is_new' => false,
                'tag' => 'Sertifikasi BNSP',
                'rating' => '4.9',
                'reviews' => 18,
                'terjual' => 15,
                'sisa_stok' => 5,
                'icon_path' => 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z',
            ],
        ];
    }

    /**
     * Ambil produk berdasarkan slug kategori
     */
    public static function getByCategory(?string $slug = null): array
    {
        $products = self::getProducts();
        if (!$slug || $slug === 'all') {
            return $products;
        }

        return array_values(array_filter($products, function ($p) use ($slug) {
            return $p['kategori_slug'] === $slug;
        }));
    }
}
