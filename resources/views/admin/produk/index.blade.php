@extends('admin.layout')

@section('title', 'Daftar Produk & Modul')
@section('page-title', 'Manajemen Produk & Modul')

@section('breadcrumb')
  <li class="breadcrumb-item active">Daftar Produk</li>
@endsection

@section('content')
@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <i class="icon fas fa-check-circle mr-1"></i> {{ session('success') }}
  </div>
@endif

@if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <i class="icon fas fa-exclamation-triangle mr-1"></i> {{ session('error') }}
  </div>
@endif

<div class="card card-primary card-outline">
  <div class="card-header">
    <h3 class="card-title font-weight-bold">
      <i class="fas fa-box-open mr-1"></i> Katalog Produk (Live Firebase)
    </h3>
    <div class="card-tools">
      <a href="{{ route('admin.produk.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus mr-1"></i> Tambah Produk
      </a>
    </div>
  </div>

  <div class="card-body table-responsive p-0">
    <table class="table table-hover table-striped text-nowrap">
      <thead class="thead-light">
        <tr>
          <th style="width: 90px;">Key</th>
          <th style="width: 60px;" class="text-center">Foto</th>
          <th>Nama Produk / Modul</th>
          <th>Kategori</th>
          <th>Harga Jual</th>
          <th>Stok</th>
          <th>Status</th>
          <th style="width: 140px;" class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($products as $prod)
          @php
            $key = $prod['firebase_key'] ?? '';
            $imgUrl = App\Services\ProductCatalog::imageUrl($prod['gambar'] ?? null);
          @endphp
          <tr>
            <td class="align-middle">
              <span class="badge badge-secondary">{{ $key !== '' ? $key : '#' . $prod['id'] }}</span>
            </td>
            <td class="text-center align-middle">
              @if($imgUrl)
                <img src="{{ $imgUrl }}" alt="{{ $prod['nama'] }}" class="rounded border" style="width: 42px; height: 42px; object-fit: cover;">
              @else
                <span class="d-inline-flex align-items-center justify-content-center bg-light border rounded text-muted" style="width: 42px; height: 42px;">
                  <i class="far fa-image"></i>
                </span>
              @endif
            </td>
            <td class="align-middle">
              <div class="font-weight-bold">{{ $prod['nama'] }}</div>
              @if(!empty($prod['tag']))
                <small class="text-muted">Tag: {{ $prod['tag'] }}</small>
              @endif
            </td>
            <td class="align-middle">
              <span class="badge badge-light border">{{ $prod['kategori'] }}</span>
            </td>
            <td class="align-middle">
              <div class="font-weight-bold">Rp {{ number_format($prod['harga'], 0, ',', '.') }}</div>
              @if(!empty($prod['harga_asli']) && $prod['harga_asli'] > $prod['harga'])
                <small class="text-muted"><del>Rp {{ number_format($prod['harga_asli'], 0, ',', '.') }}</del></small>
              @endif
            </td>
            <td class="align-middle">
              @if($prod['sisa_stok'] <= 10)
                <span class="badge badge-danger">
                  <i class="fas fa-exclamation-circle mr-1"></i> {{ $prod['sisa_stok'] }} pcs
                </span>
              @else
                <span class="badge badge-success">{{ $prod['sisa_stok'] }} pcs</span>
              @endif
            </td>
            <td class="align-middle">
              @if($prod['is_promo'] && !empty($prod['diskon']))
                <span class="badge badge-warning text-dark">Promo -{{ $prod['diskon'] }}</span>
              @endif
              @if($prod['is_new'])
                <span class="badge badge-info">Baru</span>
              @endif
              @if(!$prod['is_promo'] && !$prod['is_new'])
                <span class="badge badge-secondary">Reguler</span>
              @endif
            </td>
            <td class="text-center align-middle">
              @if($key !== '')
                <a href="{{ route('admin.produk.edit', $key) }}" class="btn btn-warning btn-xs" title="Edit Produk">
                  <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('admin.produk.destroy', $key) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin ingin menghapus produk \'{{ addslashes($prod['nama']) }}\' dari Firebase?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-xs" title="Hapus Produk">
                    <i class="fas fa-trash"></i> Hapus
                  </button>
                </form>
              @else
                <span class="badge badge-secondary">Mode Offline</span>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="text-center text-muted py-4">Belum ada data produk di Firebase.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="card-footer bg-white clearfix">
    <small class="text-muted">Total: <strong>{{ count($products) }}</strong> produk tercatat.</small>
    <a href="{{ url('/produk') }}" target="_blank" class="btn btn-sm btn-outline-primary float-right">
      <i class="fas fa-external-link-alt mr-1"></i> Lihat Katalog Pengunjung
    </a>
  </div>
</div>
@endsection