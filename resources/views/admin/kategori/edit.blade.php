@extends('admin.layout')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori: ' . $category->nama)

@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('admin.kategori.index') }}">Kategori Produk</a></li>
  <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card card-warning card-outline">
  <div class="card-header">
    <h3 class="card-title font-weight-bold">
      <i class="fas fa-edit mr-1"></i> Ubah Data Kategori (#{{ $category->id }})
    </h3>
  </div>

  <form action="{{ route('admin.kategori.update', $category) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="card-body">
      @include('admin.kategori._form')
    </div>

    <div class="card-footer bg-white d-flex justify-content-between">
      <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
      </a>
      <button type="submit" class="btn btn-warning">
        <i class="fas fa-save mr-1"></i> Perbarui Kategori
      </button>
    </div>
  </form>
</div>
@endsection