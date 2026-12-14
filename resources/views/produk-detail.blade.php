@extends('layouts.storefront')

@section('title', $product['nama'] . ' - Official Store Prodi SI UMBY')

@section('content')
@php
    $harga = $product['harga'];
    $hargaAsli = $product['harga_asli'];
    $stok = $product['sisa_stok'];
@endphp
<div class="bg-slate-50 min-h-screen py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumb -->
        <nav class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mb-6">
            <a href="{{ url('/') }}" class="hover:text-blue-900 transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('produk') }}" class="hover:text-blue-900 transition">Produk</a>
            <span>/</span>
            <a href="{{ route('kategori', ['filter' => $product['kategori_slug']]) }}" class="hover:text-blue-900 transition">{{ $product['kategori'] }}</a>
            <span>/</span>
            <span class="text-slate-800 font-semibold">{{ $product['nama'] }}</span>
        </nav>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-8 shadow-xs">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                <!-- Gambar Produk -->
                <div class="group relative aspect-square bg-slate-50 rounded-xl border border-slate-100 flex items-center justify-center overflow-hidden {{ !empty($product['gambar']) ? '' : 'p-10' }}">
                    @if (!empty($product['is_promo']) && !empty($product['diskon']))
                        <span class="absolute top-4 left-4 z-10 bg-rose-600 text-white font-bold text-xs px-2.5 py-1 rounded">
                            -{{ $product['diskon'] }}
                        </span>
                    @endif
                    @include('partials.product-image', ['item' => $product, 'boxSize' => 'w-28 h-28 rounded-2xl', 'iconSize' => 'w-14 h-14'])
                </div>

                <!-- Informasi Produk -->
                <div class="flex flex-col">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-blue-900">{{ $product['kategori'] }}</span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">{{ $product['nama'] }}</h1>

                    <div class="flex flex-wrap items-center gap-3 text-sm text-slate-500 mt-3">
                        <span class="flex items-center gap-1">
                            <span class="text-amber-500">★</span>
                            <span class="font-semibold text-slate-800">{{ $product['rating'] }}</span>
                            <span class="text-xs">({{ $product['reviews'] }} ulasan)</span>
                        </span>
                        <span class="text-slate-300">|</span>
                        <span>{{ $product['terjual'] }} terjual</span>
                        @if (!empty($product['tag']))
                            <span class="text-xs font-medium bg-slate-900 text-white px-2 py-0.5 rounded">{{ $product['tag'] }}</span>
                        @endif
                    </div>

                    <div class="flex items-baseline gap-3 mt-5">
                        <span class="text-3xl font-extrabold text-slate-950">Rp {{ number_format($harga, 0, ',', '.') }}</span>
                        @if ($hargaAsli > $harga)
                            <span class="text-sm text-slate-400 line-through">Rp {{ number_format($hargaAsli, 0, ',', '.') }}</span>
                        @endif
                    </div>

                    <div class="mt-4 text-sm">
                        @if ($stok <= 0)
                            <span class="inline-block bg-slate-100 text-slate-600 font-semibold px-3 py-1 rounded-md">Stok habis</span>
                        @elseif ($stok <= 10)
                            <span class="inline-block bg-rose-50 text-rose-700 font-semibold px-3 py-1 rounded-md">Tersisa {{ $stok }} — segera habis!</span>
                        @else
                            <span class="inline-block bg-emerald-50 text-emerald-700 font-semibold px-3 py-1 rounded-md">Stok tersedia ({{ $stok }})</span>
                        @endif
                    </div>

                    <div class="mt-6">
                        <h2 class="text-sm font-bold text-slate-900 mb-1.5">Deskripsi Produk</h2>
                        @if (!empty($product['deskripsi']))
                            <p class="text-sm text-slate-600 leading-relaxed">{!! nl2br(e($product['deskripsi'])) !!}</p>
                        @else
                            <p class="text-sm text-slate-400 italic">Belum ada deskripsi untuk produk ini.</p>
                        @endif
                    </div>

                    <div class="mt-auto pt-8 flex flex-col sm:flex-row gap-3">
                        <button type="button" {{ $stok <= 0 ? 'disabled' : '' }}
                                class="flex-1 py-3 px-4 text-sm font-semibold text-white bg-blue-900 hover:bg-blue-800 disabled:bg-slate-300 disabled:cursor-not-allowed rounded-lg transition-colors flex items-center justify-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            Tambah ke Keranjang
                        </button>
                        <a href="{{ route('produk') }}" class="py-3 px-4 text-sm font-semibold text-blue-900 bg-blue-50 hover:bg-blue-100 rounded-lg transition text-center">
                            Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Produk Terkait -->
        @if (count($related) > 0)
            <div class="mt-10">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Produk Lain di {{ $product['kategori'] }}</h2>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach ($related as $item)
                        @php $itemKey = !empty($item['firebase_key']) ? $item['firebase_key'] : $item['id']; @endphp
                        <a href="{{ route('produk.detail', $itemKey) }}"
                           class="group bg-white rounded-xl border border-slate-200 overflow-hidden hover:shadow-lg transition-all duration-200 flex flex-col">
                            <div class="relative aspect-square bg-slate-50 flex items-center justify-center {{ !empty($item['gambar']) ? '' : 'p-6' }} border-b border-slate-100 overflow-hidden">
                                @include('partials.product-image', ['item' => $item])
                            </div>
                            <div class="p-3">
                                <h3 class="text-sm font-semibold text-slate-900 line-clamp-2 group-hover:text-blue-900">{{ $item['nama'] }}</h3>
                                <p class="text-sm font-bold text-slate-950 mt-1">Rp {{ number_format($item['harga'], 0, ',', '.') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
