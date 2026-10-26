@extends('layouts.storefront')

@section('title', 'Beranda - Official Store Prodi SI UMBY')

@section('content')
    <!-- 1. Banner Slider Interaktif Kampus -->
    @include('partials.slider')

    <!-- 2. Kategori Produk -->
    @include('partials.categories')

    <!-- 4. Produk Promo / Penawaran Khusus Mahasiswa -->
    @include('partials.promo-products')

    <!-- 5. Produk Terbaru -->
    @include('partials.latest-products')
@endsection