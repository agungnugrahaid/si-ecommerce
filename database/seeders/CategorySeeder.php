<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Mengisi 4 kategori awal Official Store SI UMBY ke tabel categories.
     */
    public function run(): void
    {
        $categories = [
            [
                'slug'      => 'merchandise',
                'nama'      => 'Merchandise & Apparel',
                'deskripsi' => 'Kaos angkatan, jaket hoodie, varsity, dan polo shirt resmi SI UMBY.',
                'icon_path' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z',
            ],
            [
                'slug'      => 'modul',
                'nama'      => 'Buku & Modul Praktikum',
                'deskripsi' => 'Modul panduan praktikum pemrograman web, basis data, dan rekayasa perangkat lunak.',
                'icon_path' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
            ],
            [
                'slug'      => 'aksesoris',
                'nama'      => 'Aksesoris & Gadget Kampus',
                'deskripsi' => 'Lanyard ID card, tumbler stainless grafir, flashdisk kayu, dan perlengkapan harian.',
                'icon_path' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
            ],
            [
                'slug'      => 'event',
                'nama'      => 'Tiket Event & Seminar',
                'deskripsi' => 'Tiket workshop hands-on, seminar nasional teknologi informasi, dan sertifikasi.',
                'icon_path' => 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z',
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }
    }
}