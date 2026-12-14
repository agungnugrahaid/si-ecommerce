@extends('admin.layout')

@section('title', 'Kategori Produk')
@section('page-title', 'Manajemen Kategori Produk')

@section('breadcrumb')
  <li class="breadcrumb-item active">Kategori Produk</li>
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

<div class="card card-success card-outline">
  <div class="card-header">
    <h3 class="card-title font-weight-bold">
      <i class="fas fa-tags mr-1"></i> Daftar Kategori Resmi (MySQL)
    </h3>
    <div class="card-tools">
      <a href="{{ route('admin.kategori.create') }}" class="btn btn-success btn-sm">
        <i class="fas fa-plus mr-1"></i> Tambah Kategori
      </a>
    </div>
  </div>

  <div class="card-body table-responsive p-0">
    <table class="table table-hover table-striped">
      <thead class="thead-light">
        <tr>
          <th style="width: 60px;">ID</th>
          <th style="width: 60px;" class="text-center">Ikon</th>
          <th>Nama Kategori</th>
          <th>Slug</th>
          <th>Deskripsi</th>
          <th class="text-center">Produk (Firebase)</th>
          <th style="width: 145px;" class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($categories as $cat)
          @php $jumlahProduk = $productCounts[$cat->slug] ?? 0; @endphp
          <tr>
            <td><span class="badge badge-secondary">#{{ $cat->id }}</span></td>
            <td class="text-center">
              <span class="d-inline-flex align-items-center justify-content-center bg-light border rounded p-1" style="width: 34px; height: 34px;">
                <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $cat->icon_path }}" />
                </svg>
              </span>
            </td>
            <td class="font-weight-bold">{{ $cat->nama }}</td>
            <td><code>{{ $cat->slug }}</code></td>
            <td class="text-muted" style="max-width: 320px;">{{ $cat->deskripsi ?: '-' }}</td>
            <td class="text-center">
              <span class="badge badge-info">{{ $jumlahProduk }} Produk</span>
            </td>
            <td class="text-center text-nowrap">
              <a href="{{ route('admin.kategori.edit', $cat) }}" class="btn btn-warning btn-xs">
                <i class="fas fa-edit"></i> Edit
              </a>
              <form action="{{ route('admin.kategori.destroy', $cat) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Yakin ingin menghapus kategori \'{{ addslashes($cat->nama) }}\' dari MySQL?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-xs">
                  <i class="fas fa-trash"></i> Hapus
                </button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center text-muted py-4">Belum ada kategori di tabel MySQL.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="card-footer bg-white clearfix">
    <small class="text-muted">Total: <strong>{{ $categories->count() }}</strong> kategori tersimpan di MySQL.</small>
    <a href="{{ url('/kategori') }}" target="_blank" class="btn btn-sm btn-outline-primary float-right">
      <i class="fas fa-external-link-alt mr-1"></i> Lihat Halaman Kategori
    </a>
  </div>
</div>
@endsection