@if($errors->any())
  <div class="alert alert-danger">
    <strong>Periksa kembali isian form:</strong>
    <ul class="mb-0 mt-1 pl-3">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

@if(session('error'))
  <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row">
  <div class="col-md-8">
    <div class="form-group">
      <label for="nama">Nama Produk / Modul <span class="text-danger">*</span></label>
      <input type="text" name="nama" id="nama"
             value="{{ old('nama', $product['nama'] ?? '') }}"
             class="form-control @error('nama') is-invalid @enderror"
             placeholder="Contoh: Jaket Angkatan SI UMBY 2026" required>
      @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
  </div>

  <div class="col-md-4">
    <div class="form-group">
      <label for="kategori_slug">Kategori <span class="text-danger">*</span></label>
      <select name="kategori_slug" id="kategori_slug"
              class="form-control @error('kategori_slug') is-invalid @enderror" required>
        @foreach($categories as $cat)
          <option value="{{ $cat['slug'] }}"
            {{ old('kategori_slug', $product['kategori_slug'] ?? '') === $cat['slug'] ? 'selected' : '' }}>
            {{ $cat['nama'] }}
          </option>
        @endforeach
      </select>
      @error('kategori_slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-4">
    <div class="form-group">
      <label for="harga">Harga Jual (Rp) <span class="text-danger">*</span></label>
      <input type="number" name="harga" id="harga" min="0"
             value="{{ old('harga', $product['harga'] ?? '') }}"
             class="form-control @error('harga') is-invalid @enderror"
             placeholder="Contoh: 185000" required>
      @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
  </div>

  <div class="col-md-4">
    <div class="form-group">
      <label for="harga_asli">Harga Asli / Coret (Opsional)</label>
      <input type="number" name="harga_asli" id="harga_asli" min="0"
             value="{{ old('harga_asli', $product['harga_asli'] ?? '') }}"
             class="form-control @error('harga_asli') is-invalid @enderror"
             placeholder="Isi lebih tinggi jika promo">
      <small class="form-text text-muted">Kosongkan jika tidak ada harga coret.</small>
    </div>
  </div>

  <div class="col-md-4">
    <div class="form-group">
      <label for="sisa_stok">Sisa Stok (pcs) <span class="text-danger">*</span></label>
      <input type="number" name="sisa_stok" id="sisa_stok" min="0"
             value="{{ old('sisa_stok', $product['sisa_stok'] ?? 10) }}"
             class="form-control @error('sisa_stok') is-invalid @enderror" required>
      @error('sisa_stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
  </div>
</div>

<div class="row align-items-center">
  <div class="col-md-4">
    <div class="form-group">
      <label for="tag">Label / Tag Singkat (Opsional)</label>
      <input type="text" name="tag" id="tag"
             value="{{ old('tag', $product['tag'] ?? '') }}"
             class="form-control @error('tag') is-invalid @enderror"
             placeholder="Contoh: Baru, Promo Diskon, Edisi 2026">
    </div>
  </div>

  <div class="col-md-4 pt-md-3">
    <div class="custom-control custom-switch">
      <input type="checkbox" class="custom-control-input" id="is_promo" name="is_promo" value="1"
             {{ old('is_promo', $product['is_promo'] ?? false) ? 'checked' : '' }}>
      <label class="custom-control-label font-weight-semibold" for="is_promo">
        Tampilkan di Bagian Promo
      </label>
    </div>
    <small class="text-muted d-block">Diskon % dihitung otomatis jika Harga Asli &gt; Harga Jual.</small>
  </div>

  <div class="col-md-4 pt-md-3">
    <div class="custom-control custom-switch">
      <input type="checkbox" class="custom-control-input" id="is_new" name="is_new" value="1"
             {{ old('is_new', $product['is_new'] ?? false) ? 'checked' : '' }}>
      <label class="custom-control-label font-weight-semibold" for="is_new">
        Tampilkan di Produk Terbaru
      </label>
    </div>
  </div>
</div>