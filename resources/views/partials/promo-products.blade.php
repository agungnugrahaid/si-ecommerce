<!-- Produk Promo / Penawaran Khusus Mahasiswa - Store SI UMBY -->
<section id="promo" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14 sm:mt-16">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-7 shadow-xs">
        
        <!-- Header Promo & Timer Countdown -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
            <div>
                <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-md text-xs font-semibold bg-rose-50 
                text-rose-700 border border-rose-200/60 mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-600 animate-pulse"></span>
                    Penawaran Terbatas Awal Semester
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Promo & Diskon Khusus Mahasiswa</h3>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Potongan harga resmi untuk paket perkuliahan dan apparel 
                    angkatan</p>
            </div>

            <!-- Timer Minimalis Non-AI Style -->
            <div class="flex items-center gap-2 bg-slate-50 border border-slate-200 px-3.5 py-2 rounded-xl 
            text-xs font-medium text-slate-600 self-start sm:self-auto">
                <span class="text-slate-500">Berakhir dalam:</span>
                <div class="flex items-center gap-1 font-mono font-bold text-slate-900">
                    <span class="bg-white px-2 py-0.5 rounded border border-slate-200" id="promo-days">02</span>
                    <span>h</span>
                    <span class="bg-white px-2 py-0.5 rounded border border-slate-200" id="promo-hours">14</span>
                    <span>j</span>
                    <span class="bg-white px-2 py-0.5 rounded border border-slate-200" id="promo-mins">35</span>
                    <span>m</span>
                </div>
            </div>
        </div>

        @php
            $promoList = [
                [
                    'id' => 1,
                    'nama' => 'Hoodie Angkatan SI UMBY Navy Blue (Official)',
                    'kategori' => 'Apparel Resmi',
                    'harga_asli' => 245000,
                    'harga_promo' => 185000,
                    'diskon' => '24%',
                    'terjual' => 42,
                    'sisa_stok' => 6,
                    'rating' => '4.9',
                    'reviews' => 38,
                    'bg_mockup' => 'bg-slate-100',
                    'icon_path' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z',
                ],
                [
                    'id' => 2,
                    'nama' => 'Paket Bundling Modul Praktikum Pemrograman Web & DB',
                    'kategori' => 'Buku & Modul',
                    'harga_asli' => 140000,
                    'harga_promo' => 110000,
                    'diskon' => '21%',
                    'terjual' => 68,
                    'sisa_stok' => 12,
                    'rating' => '5.0',
                    'reviews' => 45,
                    'bg_mockup' => 'bg-slate-100',
                    'icon_path' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                ],
                [
                    'id' => 3,
                    'nama' => 'Tumbler Stainless Steel Termos Grafir SI UMBY 500ml',
                    'kategori' => 'Aksesoris Kampus',
                    'harga_asli' => 85000,
                    'harga_promo' => 68000,
                    'diskon' => '20%',
                    'terjual' => 29,
                    'sisa_stok' => 8,
                    'rating' => '4.8',
                    'reviews' => 22,
                    'bg_mockup' => 'bg-slate-100',
                    'icon_path' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
                ],
            ];
        @endphp

        <!-- Grid Produk Promo  -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            @foreach ($promoList as $item)
                <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden hover:shadow-lg 
                transition-all duration-200 flex flex-col group">
                    
                    <!-- Container Gambar & Tag Diskon -->
                    <div class="relative aspect-[4/3] {{ $item['bg_mockup'] }} flex items-center 
                    justify-center p-6 border-b border-slate-100 overflow-hidden">
                        <!-- Diskon Badge Minimalis -->
                        <div class="absolute top-3 left-3 bg-rose-600 text-white font-bold text-xs px-2 py-0.5 
                        rounded shadow-xs tracking-tight">
                            -{{ $item['diskon'] }}
                        </div>

                        <!-- Badge Kuota Tipis -->
                        <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-xs text-slate-700 text-[11px] 
                        font-medium px-2 py-0.5 rounded border border-slate-200/80">
                            Sisa {{ $item['sisa_stok'] }} slot
                        </div>

                        <!-- Representasi Produk Visual Bersih -->
                        <div class="w-20 h-20 rounded-2xl bg-white text-slate-700 flex items-center justify-center shadow-xs 
                        border border-slate-200/60 group-hover:scale-105 transition-transform duration-200">
                            <svg class="w-10 h-10 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="{{ $item['icon_path'] }}"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Informasi Produk -->
                    <div class="p-5 flex flex-col flex-grow">
                        <div class="flex items-center justify-between text-xs text-slate-500 mb-1.5">
                            <span class="font-medium uppercase tracking-wider text-[11px] text-blue-900">{{ $item['kategori'] }}</span>
                            <div class="flex items-center gap-1 text-slate-600">
                                <span class="text-amber-500">★</span>
                                <span class="font-bold text-slate-800">{{ $item['rating'] }}</span>
                                <span class="text-[11px] text-slate-400">({{ $item['reviews'] }})</span>
                            </div>
                        </div>

                        <h4 class="font-semibold text-slate-900 text-sm leading-snug line-clamp-2 
                        group-hover:text-blue-900 transition-colors">
                            {{ $item['nama'] }}
                        </h4>

                        <!-- Harga & Tombol Aksi --> 
                        <div class="mt-auto pt-4">
                            <div class="flex items-baseline gap-2 mb-3">
                                <span class="text-lg font-bold text-slate-950">
                                    Rp {{ number_format($item['harga_promo'], 0, ',', '.') }}
                                </span>
                                <span class="text-xs text-slate-400 line-through">
                                    Rp {{ number_format($item['harga_asli'], 0, ',', '.') }}
                                </span>
                            </div>

                            <button class="w-full py-2.5 px-4 text-xs font-semibold text-white bg-blue-900 
                            hover:bg-blue-950 active:scale-[0.99] rounded-lg transition-all duration-150 flex items-center
                             justify-center gap-2 cursor-pointer shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                                <span>Tambah ke Keranjang</span>
                            </button>
                        </div>

                    </div>

                </div>
            @endforeach
        </div>

    </div>
</section>
