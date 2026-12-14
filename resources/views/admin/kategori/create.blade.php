@extends('admin.layout')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori Baru')

@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('admin.kategori.index') }}">Kategori Produk</a></li>
  <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="card card-success card-outline">
  <div class="card-header">
    <h3 class="card-title font-weight-bold">
      <i class="fas fa-plus-circle mr-1"></i> Form Kategori Baru (Simpan ke MySQL)
    </h3>
  </div>

  <form action="{{ route('admin.kategori.store') }}" method="POST">
    @csrf
    <div class="card-body">
      @include('admin.kategori._form')
    </div>

    <div class="card-footer bg-white d-flex justify-content-between">
      <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
      </a>
      <button type="submit" class="btn btn-success">
        <i class="fas fa-save mr-1"></i> Simpan Kategori
      </button>
    </div>
  </form>
</div>
@endsection