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

<div class="row">
  <div class="col-md-8">
    <div class="form-group">
      <label for="nama">Nama Kategori <span class="text-danger">*</span></label>
      <input type="text" name="nama" id="nama"
             value="{{ old('nama', $category->nama ?? '') }}"
             class="form-control @error('nama') is-invalid @enderror"
             placeholder="Contoh: Merchandise & Apparel" required>
      @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
  </div>

  <div class="col-md-4">
    <div class="form-group">
      <label for="slug">Slug <span class="text-danger">*</span></label>
      <input type="text" name="slug" id="slug"
             value="{{ old('slug', $category->slug ?? '') }}"
             class="form-control @error('slug') is-invalid @enderror"
             placeholder="contoh: merchandise"
             {{ isset($category) ? 'readonly' : 'required' }}>
      @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
      <small class="text-muted">
        {{ isset($category) ? 'Slug dikunci karena dipakai produk di Firebase.' : 'Huruf kecil, angka, tanda - dan _ saja.' }}
      </small>
    </div>
  </div>
</div>

<div class="form-group">
  <label for="deskripsi">Deskripsi</label>
  <textarea name="deskripsi" id="deskripsi" rows="3"
            class="form-control @error('deskripsi') is-invalid @enderror"
            placeholder="Penjelasan singkat isi kategori">{{ old('deskripsi', $category->deskripsi ?? '') }}</textarea>
  @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
  <div class="col-md-9">
    <div class="form-group">
      <label for="icon_path">Ikon (SVG path <code>d</code>, opsional)</label>
      <textarea name="icon_path" id="icon_path" rows="2"
                class="form-control @error('icon_path') is-invalid @enderror"
                placeholder="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z">{{ old('icon_path', $category->icon_path ?? '') }}</textarea>
      @error('icon_path')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
  </div>

  <div class="col-md-3">
    <div class="form-group">
      <label for="urutan">Urutan Tampil</label>
      <input type="number" name="urutan" id="urutan" min="0"
             value="{{ old('urutan', $category->urutan ?? $nextOrder ?? 0) }}"
             class="form-control @error('urutan') is-invalid @enderror">
      @error('urutan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
  </div>
</div>
