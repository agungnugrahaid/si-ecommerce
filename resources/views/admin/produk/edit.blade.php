@extends('admin.layout')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk: ' . $product['nama'])

@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('admin.produk.index') }}">Daftar Produk</a></li>
  <li class="breadcrumb-item active">Edit ({{ $product['firebase_key'] }})</li>
@endsection

@section('content')
<div class="card card-warning card-outline">
  <div class="card-header">
    <h3 class="card-title font-weight-bold">
      <i class="fas fa-edit mr-1"></i> Ubah Data Produk ({{ $product['firebase_key'] }})
    </h3>
  </div>

  <form action="{{ route('admin.produk.update', $product['firebase_key']) }}" 
  method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="card-body">
      @include('admin.produk._form')
    </div>

    <div class="card-footer bg-white d-flex justify-content-between">
      <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
      </a>
      <button type="submit" class="btn btn-warning">
        <i class="fas fa-save mr-1"></i> Perbarui Produk
      </button>
    </div>
  </form>
</div>
@endsection