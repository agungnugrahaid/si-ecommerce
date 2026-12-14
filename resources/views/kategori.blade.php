@extends('layouts.storefront')

@section('title', 'Kategori Produk - Official Store Prodi SI UMBY')

@section('content')
<div class="bg-slate-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb Navigasi -->
        <nav class="flex items-center gap-2 text-xs text-slate-500 mb-6">
            <a href="{{ url('/') }}" class="hover:text-blue-900 transition">Beranda</a>
            <span>/</span>
            <span class="text-slate-800 font-semibold">Kategori</span>
            @if ($activeCategory)
                <span>/</span>
                <span class="text-blue-900 font-bold">{{ $activeCategory['nama'] }}</span>
            @endif
        </nav>

        <!-- Header Halaman Kategori -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 mb-8 shadow-xs">
            <div class="max-w-3xl">
                <span class="text-xs font-bold uppercase tracking-wider text-blue-900 bg-blue-50 px-2.5 py-1 rounded-md inline-block mb-3">
                    Katalog Resmi Fakultas
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    {{ $activeCategory ? $activeCategory['nama'] : 'Semua Kategori Produk' }}
                </h1>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                    {{ $activeCategory ? $activeCategory['deskripsi'] : 'Pilih dan saring perlengkapan perkuliahan, buku ajar modul praktikum, merchandise ormawa, dan tiket workshop resmi mahasiswa Sistem Informasi UMBY.' }}
                </p>
            </div>
        </div>

        <!-- Filter Tab Kategori (Pill Buttons) -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">
                    Saring Berdasarkan Kategori
                </h3>
                <span class="text-xs text-slate-500 font-medium">
                    Menampilkan <strong class="text-slate-900">{{ count($products) }}</strong> produk
                </span>
            </div>

            <!-- Tab Buttons Container -->
            <div class="flex items-center gap-2.5 overflow-x-auto pb-2 scrollbar-none" id="categoryFilterContainer">
                <!-- Tombol Semua Kategori -->
                <a href="{{ url('/kategori?filter=all') }}" 
                   data-category="all"
                   class="filter-tab-btn px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-all duration-150 flex items-center gap-2 {{ $selectedCategory === 'all' ? 'bg-blue-900 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-700 hover:border-blue-900 hover:text-blue-900' }}">
                    <span>Semua Kategori</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $selectedCategory === 'all' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                        {{ $totalAll }}
                    </span>
                </a>

                <!-- Looping Tombol Kategori -->
                @foreach ($categories as $cat)
                    <a href="{{ url('/kategori?filter=' . $cat['slug']) }}" 
                       data-category="{{ $cat['slug'] }}"
                       class="filter-tab-btn px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-all duration-150 flex items-center gap-2 {{ $selectedCategory === $cat['slug'] ? 'bg-blue-900 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-700 hover:border-blue-900 hover:text-blue-900' }}">
                        <span>{{ $cat['nama'] }}</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $selectedCategory === $cat['slug'] ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                            {{ $cat['count'] }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Grid Produk Terfilter -->
        @if (count($products) > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="productsGrid">
                                @foreach ($products as $item)
                    @php $itemKey = !empty($item['firebase_key']) ? $item['firebase_key'] : $item['id']; @endphp
                    <div class="product-card bg-white rounded-xl border border-slate-200/90 overflow-hidden hover:shadow-lg transition-all duration-200 flex flex-col group"
                         data-category="{{ $item['kategori_slug'] }}">
                        
                        <!-- Gambar / Mockup Visual -->
                        <a href="{{ route('produk.detail', $itemKey) }}"
                           class="block relative aspect-square bg-slate-50 flex items-center justify-center 
                           {{ !empty($item['gambar']) ? '' : 'p-6' }} border-b border-slate-100 overflow-hidden">
                            @if (!empty($item['is_promo']) && !empty($item['diskon']))
                                <span class="absolute top-3 left-3 z-10 bg-rose-600 text-white font-bold 
                                text-xs px-2 py-0.5 rounded shadow-2xs">
                                    -{{ $item['diskon'] }}
                                </span>
                            @elseif (!empty($item['tag']))
                                <span class="absolute top-3 left-3 z-10 bg-slate-900 text-white 
                                font-medium text-[11px] px-2 py-0.5 rounded shadow-2xs">
                                    {{ $item['tag'] }}
                                </span>
                            @endif

                            @include('partials.product-image', ['item' => $item])
                        </a>

                        <!-- Detail Informasi Produk -->
                        <div class="p-4 sm:p-5 flex flex-col flex-grow">
                            <div class="flex items-center justify-between text-xs text-slate-500 mb-1.5">
                                <span class="text-[11px] font-medium uppercase tracking-wider text-blue-900">
                                    {{ $item['kategori'] }}
                                </span>
                                <div class="flex items-center gap-1 text-slate-600">
                                    <span class="text-amber-500">★</span>
                                    <span class="font-semibold text-slate-800">{{ $item['rating'] }}</span>
                                    <span class="text-[11px] text-slate-400">({{ $item['reviews'] }})</span>
                                </div>
                            </div>

                            <h4 class="font-semibold text-slate-900 text-sm leading-snug line-clamp-2 group-hover:text-blue-900 transition-colors">
                                <a href="{{ route('produk.detail', $itemKey) }}" class="hover:underline">
                                    {{ $item['nama'] }}
                                </a>
                            </h4>

                            <!-- Bagian Harga & Tombol Aksi -->
                            <div class="mt-auto pt-4">
                                <div class="flex items-baseline gap-2 mb-3">
                                    <span class="text-base font-bold text-slate-950">
                                        Rp {{ number_format($item['harga'], 0, ',', '.') }}
                                    </span>
                                    @if (!empty($item['harga_asli']) && $item['harga_asli'] > $item['harga'])
                                        <span class="text-xs text-slate-400 line-through">
                                            Rp {{ number_format($item['harga_asli'], 0, ',', '.') }}
                                        </span>
                                    @endif
                                </div>

                                <button class="w-full py-2 px-3 text-xs font-semibold text-blue-900 bg-blue-50 hover:bg-blue-900 hover:text-white rounded-lg transition-colors duration-150 flex items-center justify-center gap-1.5 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                    <span>Tambah ke Keranjang</span>
                                </button>
                            </div>

                        </div>

                    </div>
                @endforeach
            </div>
        @else
            <!-- Keadaan Kosong (Empty State) -->
            <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center max-w-md mx-auto">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h4 class="font-bold text-slate-900 text-sm">Tidak Ada Produk</h4>
                <p class="text-xs text-slate-500 mt-1">Belum ada produk yang tersedia pada kategori ini.</p>
                <a href="{{ url('/kategori') }}" class="inline-block mt-4 px-4 py-2 text-xs font-semibold text-blue-900 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                    Lihat Semua Produk
                </a>
            </div>
        @endif

    </div>
</div>
@endsection