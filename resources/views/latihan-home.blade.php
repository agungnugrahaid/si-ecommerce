@extends('layouts.master')

@section('title', 'Halaman Beranda')

@section('konten_utama')
    <h3>Selamat Datang di Halaman Beranda!</h3>
    <p>Ini adalah teks konten yang dimasukan ke dalam master 
        layout menggunakan <code>@yield('konten_utama')</code>.</p>
    
    <button style="background: #4f46e5; color: white; border: 
    none; padding: 8px 16px; border-radius: 4px; cursor: pointer;">
        Klik Saya
    </button>
@endsection