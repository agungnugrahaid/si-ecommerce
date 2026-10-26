@extends('layouts.storefront')

@section('title', 'Tentang Kami - Ecommerce Prodi SI UMBY')

@section('content')
<div class="bg-slate-50 min-h-screen pb-16">
    <!-- Breadcrumb Navigasi -->
    <div class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <nav class="flex items-center space-x-2 text-xs text-slate-500 font-medium">
                <a href="{{ url('/') }}" class="hover:text-blue-900 transition flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Beranda
                </a>
                <span>/</span>
                <span class="text-blue-900 font-bold">Tentang Kami</span>
            </nav>
        </div>
    </div>

    <!-- Header Banner -->
    <div class="bg-blue-950 text-white py-12 border-b border-blue-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-blue-900/80 border border-blue-800 text-amber-300 rounded-full text-xs font-semibold mb-3">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Layanan Resmi Prodi Sistem Informasi UMBY
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Pusat Merchandise & Modul Kuliah Sistem Informasi UMBY
                </h1>
                <p class="mt-3 text-sm sm:text-base text-slate-300 leading-relaxed">
                    Website ini melayani pemesanan merchandise resmi prodi, kaos himpunan, modul praktikum cetak, serta pendaftaran kegiatan akademik bagi mahasiswa dan dosen di lingkungan Universitas Mercu Buana Yogyakarta.
                </p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 space-y-10">
        <!-- Section 1: Cerita & Latar Belakang -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-7 space-y-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-blue-900">Latar Belakang</span>
                        <h2 class="text-xl font-bold text-slate-900 tracking-tight mt-1">
                            Mempermudah Kebutuhan Kuliah & Menjadi Sarana Belajar Nyata
                        </h2>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Website ini dikelola bersama oleh Program Studi Sistem Informasi dan Himpunan Mahasiswa Sistem Informasi (HIMASI), Fakultas Teknologi Informasi, Universitas Mercu Buana Yogyakarta.
                    </p>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Awalnya, pemesanan jaket angkatan, kemeja prodi, modul praktikum, dan tiket seminar dilakukan manual lewat pesan chat atau form terpisah. Cara tersebut sering membuat rekap pesanan tercecer dan mahasiswa harus bolak-balik menanyakan ketersediaan barang ke ruang sekretariat. Lewat sistem ini, seluruh produk kami tampilkan secara terbuka dengan harga yang jelas dan stok yang terpantau.
                    </p>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Selain dipakai untuk pemesanan rutin, website ini juga kami fungsikan sebagai studi kasus nyata pada mata kuliah <strong>E-Commerce (SIF26065)</strong>. Mahasiswa dapat melihat langsung bagaimana teori arsitektur web, navigasi filter, manajemen produk, hingga perancangan antarmuka yang bersih diterapkan pada aplikasi yang benar-benar digunakan.
                    </p>
                </div>

                <!-- Kotak Data Pengelola -->
                <div class="lg:col-span-5 bg-slate-50 border border-slate-200 rounded-xl p-5 space-y-4">
                    <h3 class="text-sm font-bold text-slate-900 border-b border-slate-200 pb-2.5 flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Informasi Pengelola & Akademik
                    </h3>
                    <dl class="space-y-2.5 text-xs">
                        <div class="flex justify-between border-b border-slate-200/60 pb-2">
                            <dt class="text-slate-500 font-medium">Program Studi</dt>
                            <dd class="text-slate-800 font-semibold text-right">Sistem Informasi (S1)</dd>
                        </div>
                        <div class="flex justify-between border-b border-slate-200/60 pb-2">
                            <dt class="text-slate-500 font-medium">Fakultas</dt>
                            <dd class="text-slate-800 font-semibold text-right">Fakultas Teknologi Informasi</dd>
                        </div>
                        <div class="flex justify-between border-b border-slate-200/60 pb-2">
                            <dt class="text-slate-500 font-medium">Perguruan Tinggi</dt>
                            <dd class="text-slate-800 font-semibold text-right">Universitas Mercu Buana Yogyakarta</dd>
                        </div>
                        <div class="flex justify-between border-b border-slate-200/60 pb-2">
                            <dt class="text-slate-500 font-medium">Mata Kuliah</dt>
                            <dd class="text-slate-800 font-semibold text-right">E-Commerce (SIF26065)</dd>
                        </div>
                        <div class="flex justify-between border-b border-slate-200/60 pb-2">
                            <dt class="text-slate-500 font-medium">Dosen Pengampu</dt>
                            <dd class="text-slate-800 font-semibold text-right">Albert Yakobus Chandra, M.Eng.</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-500 font-medium">Akreditasi Prodi</dt>
                            <dd class="text-emerald-700 font-bold text-right">Baik Sekali (LAM INFOKOM)</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Section 2: Tujuan & Komitmen Kami -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Tujuan -->
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center gap-3 mb-3">
                    <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-900 flex items-center justify-center font-bold text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </span>
                    <h3 class="text-base font-bold text-slate-900">Tujuan Layanan</h3>
                </div>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Menyediakan tempat pemesanan perlengkapan kuliah yang pasti, terkoordinasi, dan terjangkau untuk mahasiswa. Dengan sistem ini, pengadaan jaket, baju prodi, maupun diktat praktikum tidak lagi bergantung pada pencatatan manual yang rentan keliru.
                </p>
            </div>

            <!-- Komitmen -->
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center gap-3 mb-3">
                    <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center font-bold text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                    <h3 class="text-base font-bold text-slate-900">Komitmen Pengelolaan</h3>
                </div>
                <ul class="space-y-2 text-xs sm:text-sm text-slate-600">
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-emerald-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span><strong>Harga Terbuka:</strong> Seluruh harga dicantumkan jelas tanpa biaya tambahan tersembunyi.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-emerald-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span><strong>Bebas Biaya Kirim:</strong> Pesanan bisa diambil langsung di loket lab komputer kampus tempat kuliahmu.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-emerald-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span><strong>Materi Kuliah Valid:</strong> Modul praktikum dicetak berdasarkan persetujuan dosen pengampu.</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Section 3: Keunggulan Layanan -->
        <div>
            <div class="mb-5">
                <span class="text-xs font-bold uppercase tracking-wider text-blue-900">Keunggulan</span>
                <h2 class="text-xl font-bold text-slate-900 tracking-tight mt-1">Keuntungan Berbelanja di Website Prodi</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($values as $index => $item)
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-900 flex items-center justify-center font-bold text-xs mb-3">
                        0{{ $index + 1 }}
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm mb-1.5">{{ $item['title'] }}</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $item['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Section 4: Lokasi Pengambilan Barang di Kampus -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-5 border-b border-slate-200 gap-3 mb-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-900">Titik Pengambilan</span>
                    <h2 class="text-xl font-bold text-slate-900 tracking-tight mt-1">Lokasi Pengambilan Barang di Kampus</h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Bebas biaya kirim. Pilih kampus yang paling dekat dengan jadwal kuliahmu saat checkout.</p>
                </div>
                <div class="inline-flex items-center gap-1.5 text-xs text-emerald-800 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-200 font-medium self-start sm:self-auto">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Pengambilan di Kampus Tersedia</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach ($campuses as $camp)
                <div class="border border-slate-200 rounded-xl p-5 bg-slate-50/50 flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-semibold bg-blue-100 text-blue-800 mb-2">
                            {{ $camp['badge'] }}
                        </span>
                        <h3 class="font-bold text-slate-900 text-sm mb-1.5">{{ $camp['name'] }}</h3>
                        <p class="text-xs text-slate-600 mb-2.5 leading-relaxed">{{ $camp['address'] }}</p>
                        <p class="text-xs text-slate-500 mb-4">{{ $camp['description'] }}</p>
                    </div>
                    <div class="pt-3 border-t border-slate-200 text-xs text-slate-600 flex items-center gap-1.5 font-medium">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>Telp: {{ $camp['phone'] }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Section 5: Jam Layanan & Bantuan -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Jam Layanan -->
            <div class="lg:col-span-6 bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center gap-2.5 mb-4">
                    <span class="w-7 h-7 rounded-lg bg-blue-50 text-blue-900 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                    <h3 class="font-bold text-slate-900 text-sm">Jadwal Layanan Pengambilan di Loket Lab</h3>
                </div>
                <div class="space-y-2.5 text-xs">
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-600 font-medium">Senin – Jumat</span>
                        <span class="font-semibold text-slate-900">08.00 – 16.00 WIB</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-600 font-medium">Sabtu</span>
                        <span class="font-semibold text-slate-900">08.00 – 12.00 WIB</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-slate-600 font-medium">Minggu & Hari Libur</span>
                        <span class="font-medium text-slate-500">Loket tutup (website tetap buka untuk pemesanan)</span>
                    </div>
                </div>
            </div>

            <!-- Bantuan / Narahubung -->
            <div class="lg:col-span-6 bg-white rounded-xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2.5 mb-3">
                        <span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </span>
                        <h3 class="font-bold text-slate-900 text-sm">Butuh Bantuan atau Ingin Tanya Produk?</h3>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">
                        Kalau kamu bingung memilih ukuran baju, ingin menanyakan ketersediaan modul praktikum yang belum tertera, atau butuh bantuan verifikasi pembayaran, silakan hubungi tim asisten lab atau datang langsung ke ruang laboratorium prodi saat jam kerja.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2.5">
                    <a href="{{ url('/produk') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold rounded-lg transition">
                        <span>Lihat Katalog Produk</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                    <a href="{{ url('/kategori') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold rounded-lg transition">
                        <span>Pilih Berdasarkan Kategori</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
