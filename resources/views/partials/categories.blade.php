<!-- Kategori Produk - Store SI UMBY -->
<section id="kategori" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 sm:mt-14">
    <div class="flex items-end justify-between mb-6">
        <div>
            <h3 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Kategori Produk</h3>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Pilih perlengkapan kuliah dan atribut resmi 
                berdasarkan kategori</p>
        </div>
        <a href="{{ url('/kategori') }}" class="text-xs sm:text-sm font-semibold text-blue-800 hover:text-blue-900 
        transition flex items-center gap-1">
            <span>Lihat Semua</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>

    @php
        $kategoriList = [
            [
                'slug' => 'merchandise',
                'nama' => 'Merchandise & Apparel',
                'deskripsi' => 'Kaos angkatan, jaket hoodie, dan polo resmi SI',
                'jumlah' => 4,
                'svg' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z',
                'link' => url('/kategori?filter=merchandise'),
            ],
            [
                'slug' => 'modul',
                'nama' => 'Buku & Modul Praktikum',
                'deskripsi' => 'Modul praktikum pemrograman, basis data, dan RPL',
                'jumlah' => 4,
                'svg' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                'link' => url('/kategori?filter=modul'),
            ],
            [
                'slug' => 'aksesoris',
                'nama' => 'Aksesoris & Gadget Kampus',
                'deskripsi' => 'Lanyard ID card, tumbler stainless, dan flashdisk',
                'jumlah' => 4,
                'svg' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
                'link' => url('/kategori?filter=aksesoris'),
            ],
            [
                'slug' => 'event',
                'nama' => 'Tiket Event & Seminar',
                'deskripsi' => 'Pendaftaran workshop, kuliah pakar, & sertifikasi',
                'jumlah' => 3,
                'svg' => 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z',
                'link' => url('/kategori?filter=event'),
            ],
        ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        @foreach ($kategoriList as $kat)
            <a href="{{ $kat['link'] }}" 
               class="group bg-white p-5 rounded-xl border border-slate-200/90 hover:border-blue-700/60 hover:shadow-md 
               transition-all duration-200 flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-lg bg-slate-100 group-hover:bg-blue-900 group-hover:text-white 
                    text-slate-700 flex items-center justify-center transition-colors duration-200 mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $kat['svg'] }}"/>
                        </svg>
                    </div>
                    <h4 class="font-bold text-slate-900 text-sm group-hover:text-blue-900 transition-colors">
                        {{ $kat['nama'] }}
                    </h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                        {{ $kat['deskripsi'] }}
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs 
                font-medium text-slate-600">
                    <span>{{ $kat['jumlah'] }} Produk</span>
                    <span class="text-blue-800 group-hover:translate-x-0.5 transition-transform">→</span>
                </div>
            </a>
        @endforeach
    </div>
</section>
