@extends('layouts.storefront')

@section('title', 'Katalog Produk - Official Store Prodi SI UMBY')

@section('content')
<div class="bg-slate-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb Navigasi -->
        <nav class="flex items-center gap-2 text-xs text-slate-500 mb-6">
            <a href="{{ url('/') }}" class="hover:text-blue-900 transition">Beranda</a>
            <span>/</span>
            <span class="text-slate-800 font-semibold">Semua Produk</span>
            @if (!empty($search))
                <span>/</span>
                <span class="text-blue-900 font-bold">Cari: "{{ $search }}"</span>
            @endif
        </nav>

        <!-- Header Halaman Katalog -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 mb-8 shadow-xs">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="max-w-2xl">
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-900 bg-blue-50 px-2.5 py-1 rounded-md inline-block mb-3">
                        Katalog Lengkap
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Katalog Produk Resmi SI UMBY
                    </h1>
                    <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                        Seluruh pilihan seragam almamater, apparel himpunan, modul perkuliahan terstandarisasi, dan aksesoris penunjang studi.
                    </p>
                </div>

                <!-- Form Pencarian Cepat di Katalog -->
                <form action="{{ url('/produk') }}" method="GET" class="w-full md:w-80">
                    <div class="relative">
                        <input type="text" 
                               name="q" 
                               value="{{ $search ?? '' }}" 
                               placeholder="Cari nama produk..." 
                               class="w-full pl-10 pr-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-blue-700 focus:ring-2 focus:ring-blue-100 outline-none transition">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-2.85z"/>
                        </svg>
                        @if (!empty($search))
                            <a href="{{ url('/produk') }}" class="absolute right-3 top-2.5 text-xs text-slate-400 hover:text-slate-600">✕</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Bar Kontrol Katalog: Filter Status & Pengurutan (Sorting) -->
        <div class="bg-white rounded-xl border border-slate-200/90 p-4 mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            
            <!-- Filter Kategori & Status Singkat -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0 scrollbar-none">
                <a href="{{ url('/produk') }}" 
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap {{ empty($currentStatus) ? 'bg-blue-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Semua
                </a>
                <a href="{{ url('/produk?status=promo') }}" 
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap {{ $currentStatus === 'promo' ? 'bg-rose-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Sedang Promo
                </a>
                <a href="{{ url('/produk?status=baru') }}" 
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap {{ $currentStatus === 'baru' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Rilis Baru
                </a>
            </div>

            <!-- Kontrol Pengurutan / Sort Dropdown -->
            <div class="flex items-center gap-3 self-end sm:self-auto text-xs text-slate-500">
                <span>Urutkan:</span>
                <form id="sortForm" action="{{ url('/produk') }}" method="GET">
                    @if (!empty($search)) <input type="hidden" name="q" value="{{ $search }}"> @endif
                    @if (!empty($currentStatus)) <input type="hidden" name="status" value="{{ $currentStatus }}"> @endif
                    
                    <select name="sort" 
                            onchange="document.getElementById('sortForm').submit()" 
                            class="bg-slate-50 border border-slate-200 text-slate-800 font-semibold text-xs rounded-lg px-3 py-1.5 outline-none focus:border-blue-900 cursor-pointer">
                        <option value="terbaru" {{ $currentSort === 'terbaru' ? 'selected' : '' }}>Paling Baru</option>
                        <option value="termurah" {{ $currentSort === 'termurah' ? 'selected' : '' }}>Harga: Terendah</option>
                        <option value="termahal" {{ $currentSort === 'termahal' ? 'selected' : '' }}>Harga: Tertinggi</option>
                        <option value="terlaris" {{ $currentSort === 'terlaris' ? 'selected' : '' }}>Terlaris</option>
                        <option value="rating" {{ $currentSort === 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                    </select>
                </form>
            </div>

        </div>

        <!-- Grid Produk -->
        @if (count($products) > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                               @foreach ($products as $item)
                    @php $itemKey = !empty($item['firebase_key']) ? $item['firebase_key'] : $item['id']; @endphp
                    <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden hover:shadow-lg transition-all duration-200 flex flex-col group">
                        
                        <!-- Gambar / Mockup Visual -->
                        <a href="{{ route('produk.detail', $itemKey) }}"
                           class="block relative aspect-square bg-slate-50 flex items-center justify-center 
                           {{ !empty($item['gambar']) ? '' : 'p-6' }} border-b border-slate-100 overflow-hidden">
                            @if (!empty($item['is_promo']) && !empty($item['diskon']))
                                <span class="absolute top-3 left-3 z-10 bg-rose-600 text-white 
                                font-bold text-xs px-2 py-0.5 rounded shadow-2xs">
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <h4 class="font-bold text-slate-900 text-sm">Produk Tidak Ditemukan</h4>
                <p class="text-xs text-slate-500 mt-1">Tidak ada produk yang sesuai dengan filter atau kata kunci "{{ $search }}".</p>
                <a href="{{ url('/produk') }}" class="inline-block mt-4 px-4 py-2 text-xs font-semibold text-blue-900 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                    Reset Filter
                </a>
            </div>
        @endif

    </div>
</div>
@endsection