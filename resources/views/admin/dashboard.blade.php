@extends('admin.layout')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Toko SI UMBY')

@section('breadcrumb')
  <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<!-- 1. Alert Informasi Sambutan -->
<div class="alert alert-info alert-dismissible">
  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
  <h5><i class="icon fas fa-info-circle"></i> Selamat Datang di Panel Pengelola Toko!</h5>
  Dashboard ini digunakan untuk memantau ketersediaan stok modul kuliah, merchandise angkatan, 
  dan status pemesanan mahasiswa di lingkungan Universitas Mercu Buana Yogyakarta.
</div>

<!-- 2. Small Boxes / Kartu Statistik Ringkasan -->
<div class="row">
  <!-- Box 1: Total Produk -->
  <div class="col-lg-3 col-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h3>{{ $totalProduk }}</h3>
        <p>Total Produk & Modul</p>
      </div>
      <div class="icon">
        <i class="fas fa-boxes"></i>
      </div>
      <a href="#" class="small-box-footer">
        Lihat Katalog <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

  <!-- Box 2: Total Kategori -->
  <div class="col-lg-3 col-6">
    <div class="small-box bg-success">
      <div class="inner">
        <h3>{{ $totalKategori }}</h3>
        <p>Kategori Aktif</p>
      </div>
      <div class="icon">
        <i class="fas fa-tags"></i>
      </div>
      <a href="#" class="small-box-footer">
        Kelola Kategori <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

  <!-- Box 3: Produk Promo -->
  <div class="col-lg-3 col-6">
    <div class="small-box bg-warning">
      <div class="inner">
        <h3>{{ $totalPromo }}</h3>
        <p>Sedang Promo / Diskon</p>
      </div>
      <div class="icon">
        <i class="fas fa-percent"></i>
      </div>
      <a href="#" class="small-box-footer">
        Cek Promo <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

  <!-- Box 4: Stok Menipis -->
  <div class="col-lg-3 col-6">
    <div class="small-box bg-danger">
      <div class="inner">
        <h3>{{ $stokMenipis }}</h3>
        <p>Stok Menipis (<= 10)</p>
      </div>
      <div class="icon">
        <i class="fas fa-exclamation-triangle"></i>
      </div>
      <a href="#" class="small-box-footer">
        Perbarui Stok <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>
</div>

<!-- 3. Tabel Ringkasan Produk Teratas -->
<div class="row">
  <div class="col-12">
    <div class="card card-primary card-outline">
      <div class="card-header">
        <h3 class="card-title font-weight-bold">
          <i class="fas fa-clipboard-list mr-1"></i> 5 Produk Teratas dari Katalog Kampus
        </h3>
        <div class="card-tools">
          <span class="badge badge-primary">Data Live Terhubung</span>
        </div>
      </div>
      
      <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped text-nowrap">
          <thead class="thead-light">
            <tr>
              <th style="width: 60px;">ID</th>
              <th>Nama Produk / Modul</th>
              <th>Kategori</th>
              <th>Harga</th>
              <th>Sisa Stok</th>
              <th>Status</th>
              <th>Rating</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentProducts as $prod)
            <tr>
              <td><span class="badge badge-secondary">#{{ $prod['id'] }}</span></td>
              <td class="font-weight-bold">{{ $prod['nama'] }}</td>
              <td>
                <span class="badge badge-light border">{{ $prod['kategori'] }}</span>
              </td>
              <td>Rp {{ number_format($prod['harga'], 0, ',', '.') }}</td>
              <td>
                @if($prod['sisa_stok'] <= 10)
                  <span class="badge badge-danger">
                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $prod['sisa_stok'] }} pcs
                  </span>
                @else
                  <span class="badge badge-success">
                    <i class="fas fa-check-circle mr-1"></i> {{ $prod['sisa_stok'] }} pcs
                  </span>
                @endif
              </td>
              <td>
                @if($prod['is_promo'])
                  <span class="badge badge-warning text-dark font-weight-bold">
                    Diskon {{ $prod['diskon'] }}
                  </span>
                @else
                  <span class="badge badge-secondary">Harga Reguler</span>
                @endif
              </td>
              <td>
                <span class="text-warning"><i class="fas fa-star"></i></span>
                <span class="font-weight-bold">{{ $prod['rating'] }}</span>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="7" class="text-center text-muted py-4">Belum ada data produk di katalog.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      
      <div class="card-footer clearfix bg-white">
        <a href="{{ url('/') }}" target="_blank" class="btn btn-sm btn-outline-primary float-right">
          <i class="fas fa-external-link-alt mr-1"></i> Lihat Semua di Etalase Toko
        </a>
      </div>
    </div>
  </div>
</div>
@endsection