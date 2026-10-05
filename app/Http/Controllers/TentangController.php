<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TentangController extends Controller
{
    /**
     * Menampilkan Halaman Tentang Kami (Profil Toko, Praktikum Kuliah, & Titik Pengambilan)
     */
    public function index()
    {
        $campuses = [
            [
                'name' => 'Kampus I UMBY (Sedayu)',
                'address' => 'Jl. Wates Km. 10, Argomulyo, Sedayu, Bantul, D.I. Yogyakarta 55753',
                'description' => 'Titik pengambilan pesanan mahasiswa wilayah Sedayu. Pengambilan dilayani di ruang 
                Laboratorium Komputer Kampus 1.',
                'phone' => '(0274) 6498212',
                'badge' => 'Kampus 1 Sedayu',
            ],
            [
                'name' => 'Kampus II UMBY (Gejayan)',
                'address' => 'Jl. Jembatan Merah No. 84C, Gejayan, Condongcatur, Sleman, D.I. Yogyakarta 55283',
                'description' => 'Gedung Fakultas Teknologi Informasi dan sekretariat Prodi SI. Pengambilan bertempat di 
                Laboratorium Sistem Informasi.',
                'phone' => '(0274) 584922',
                'badge' => 'Home Base FTI & Prodi SI',
            ],
            [
                'name' => 'Kampus III UMBY (Ring Road Utara)',
                'address' => 'Jl. Ring Road Utara, Condongcatur, Depok, Sleman, D.I. Yogyakarta 55281',
                'description' => 'Titik pengambilan mahasiswa Kampus 3. Loket berada di loket layanan Laboratorium Komputer 
                Terpadu.',
                'phone' => '(0274) 487711',
                'badge' => 'Kampus 3 Condongcatur',
            ],
        ];

        $values = [
            [
                'title' => 'Merchandise Resmi Prodi',
                'desc' => 'Jaket angkatan, kemeja prodi, polo shirt, dan atribut himpunan menggunakan desain dan standar 
                bahan yang disetujui resmi oleh prodi.',
            ],
            [
                'title' => 'Modul Kuliah Berbasis RPS',
                'desc' => 'Diktat praktikum dan buku ajar disusun langsung oleh dosen pengampu, dicetak rapi, dan sesuai 
                dengan materi semester berjalan.',
            ],
            [
                'title' => 'Ambil Sendiri Tanpa Ongkir',
                'desc' => 'Pesanan bisa diambil langsung di loket Lab SI di Kampus 1, Kampus 2, atau Kampus 3 tanpa dipungut 
                biaya pengiriman.',
            ],
            [
                'title' => 'Bahan Praktik Mahasiswa',
                'desc' => 'Website ini sekaligus dipakai sebagai sarana studi kasus mahasiswa pada mata kuliah E-Commerce 
                agar memahami alur sistem secara riil.',
            ],
        ];

        return view('tentang', [
            'campuses' => $campuses,
            'values' => $values,
            'operationalHours' => [
                'weekdays' => 'Senin – Jumat: 08.00 – 16.00 WIB',
                'saturday' => 'Sabtu: 08.00 – 12.00 WIB',
                'sunday' => 'Minggu & Hari Libur: Tutup (website tetap bisa diakses untuk order)',
            ],
        ]);
    }
}
