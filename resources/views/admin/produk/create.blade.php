@extends('admin.layout')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk Baru')

@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('admin.produk.index') }}">Daftar Produk</a></li>
  <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="card card-primary card-outline">
  <div class="card-header">
    <h3 class="card-title font-weight-bold">
      <i class="fas fa-plus-circle mr-1"></i> Form Produk Baru (Simpan ke Firebase)
    </h3>
  </div>

  <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="card-body">
      @include('admin.produk._form')
    </div>

    <div class="card-footer bg-white d-flex justify-content-between">
      <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
      </a>
      <button type="submit" class="btn btn-primary">
        <i class="fas fa-save mr-1"></i> Simpan Produk
      </button>
    </div>
  </form>
</div>
@endsection