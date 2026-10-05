<!-- Produk Terbaru - Store SI UMBY -->
<section id="terbaru" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14 sm:mt-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <h3 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Produk Terbaru</h3>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Koleksi merchandise dan modul perkuliahan edisi tahun ajaran baru</p>
        </div>
        
        <div class="flex items-center gap-2">
            <span class="text-xs text-slate-400">Total: 4 Item Terbaru</span>
        </div>
    </div>

    @php
        $terbaruList = [
            [
                'id' => 101,
                'nama' => 'Kaos Polo SI UMBY Cotton Pique (Navy/White)',
                'kategori' => 'Apparel',
                'harga' => 120000,
                'terjual' => 18,
                'rating' => '4.9',
                'reviews' => 12,
                'tag' => 'Baru',
                'icon_path' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z',
            ],
            [
                'id' => 102,
                'nama' => 'Buku Ajar: Rekayasa Sistem Informasi Berbasis Bisnis',
                'kategori' => 'Buku Ajar',
                'harga' => 75000,
                'terjual' => 34,
                'rating' => '4.8',
                'reviews' => 20,
                'tag' => 'Edisi 2026',
                'icon_path' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
            ],
            [
                'id' => 103,
                'nama' => 'Tali Lanyard Satin SI + Card Holder Kulit Sintetis',
                'kategori' => 'Aksesoris',
                'harga' => 35000,
                'terjual' => 52,
                'rating' => '5.0',
                'reviews' => 41,
                'tag' => 'Restock',
                'icon_path' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
            ],
            [
                'id' => 104,
                'nama' => 'Tiket Hands-on Workshop: Laravel 11 & Cloud API',
                'kategori' => 'Workshop',
                'harga' => 45000,
                'terjual' => 27,
                'rating' => '4.9',
                'reviews' => 15,
                'tag' => 'Terbatas',
                'icon_path' => 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z',
            ],
        ];
    @endphp

    <!-- Grid 4 Kolom Produk Terbaru -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach ($terbaruList as $item)
            <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden hover:shadow-lg transition-all 
            duration-200 flex flex-col group">
                
                <!-- Gambar Produk Mockup Clean -->
                <div class="relative aspect-square bg-slate-50 flex items-center justify-center p-6 border-b border-slate-100 
                overflow-hidden">
                    <span class="absolute top-3 left-3 bg-slate-900 text-white text-[11px] font-medium px-2 py-0.5 rounded 
                    shadow-2xs">
                        {{ $item['tag'] }}
                    </span>

                    <div class="w-16 h-16 rounded-xl bg-white text-slate-700 flex items-center justify-center shadow-xs border 
                    border-slate-200/50 group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-8 h-8 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="{{ $item['icon_path'] }}"/>
                        </svg>
                    </div>
                </div>

                <!-- Konten Produk -->
                <div class="p-4 sm:p-5 flex flex-col flex-grow">
                    <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                        <span class="text-[11px] font-medium uppercase tracking-wider text-slate-500">{{ $item['kategori'] }}</span>
                        <div class="flex items-center gap-1 text-slate-600">
                            <span class="text-amber-500">★</span>
                            <span class="font-semibold text-slate-800">{{ $item['rating'] }}</span>
                            <span class="text-[11px] text-slate-400">({{ $item['reviews'] }})</span>
                        </div>
                    </div>

                    <h4 class="font-semibold text-slate-900 text-sm leading-snug line-clamp-2 group-hover:text-blue-900 
                    transition-colors">
                        {{ $item['nama'] }}
                    </h4>

                    <div class="mt-auto pt-4">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-base font-bold text-slate-950">
                                Rp {{ number_format($item['harga'], 0, ',', '.') }}
                            </span>
                            <span class="text-[11px] text-slate-500">Terjual {{ $item['terjual'] }}</span>
                        </div>

                        <button class="w-full py-2 px-3 text-xs font-semibold text-blue-900 bg-blue-50 hover:bg-blue-900 
                        hover:text-white rounded-lg transition-colors duration-150 flex items-center justify-center gap-1.5 
                        cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Keranjang</span>
                        </button>
                    </div>

                </div>

            </div>
        @endforeach
    </div>
</section>
