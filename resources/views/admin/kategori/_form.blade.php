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
  <div class="col-md-6">
    <div class="form-group">
      <label for="nama">Nama Kategori <span class="text-danger">*</span></label>
      <input type="text" name="nama" id="nama"
             value="{{ old('nama', $category->nama ?? '') }}"
             class="form-control @error('nama') is-invalid @enderror"
             placeholder="Contoh: Alat Tulis & Kertas" required>
      @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
  </div>

  <div class="col-md-6">
    <div class="form-group">
      <label for="slug">Slug URL (Opsional — otomatis jika kosong)</label>
      <input type="text" name="slug" id="slug"
             value="{{ old('slug', $category->slug ?? '') }}"
             class="form-control @error('slug') is-invalid @enderror"
             placeholder="Contoh: alat-tulis">
      <small class="form-text text-muted">Huruf kecil & tanda hubung, digunakan sebagai penghubung ke Firebase.</small>
      @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
  </div>
</div>

<div class="form-group">
  <label for="deskripsi">Deskripsi Singkat</label>
  <textarea name="deskripsi" id="deskripsi" rows="2"
            class="form-control @error('deskripsi') is-invalid @enderror"
            placeholder="Penjelasan singkat produk di kategori ini...">{{ old('deskripsi', $category->deskripsi ?? '') }}</textarea>
  @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

@php
  $currentIcon = old('icon_path', $category->icon_path ?? 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z');
@endphp

<div class="row">
  <div class="col-md-4">
    <div class="form-group">
      <label for="icon_preset">Pilih Preset Ikon</label>
      <select id="icon_preset" class="form-control">
        <option value="">-- Pilih preset ikon --</option>
        @foreach($iconPresets as $label => $path)
          <option value="{{ $path }}" {{ $currentIcon === $path ? 'selected' : '' }}>
            {{ $label }}
          </option>
        @endforeach
      </select>
    </div>
  </div>

  <div class="col-md-8">
    <div class="form-group">
      <label for="icon_path">SVG Path Ikon <span class="text-danger">*</span></label>
      <div class="input-group">
        <div class="input-group-prepend">
          <span class="input-group-text bg-light">
            <svg id="icon_preview" style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path id="icon_preview_path" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $currentIcon }}" />
            </svg>
          </span>
        </div>
        <input type="text" name="icon_path" id="icon_path"
               value="{{ $currentIcon }}"
               class="form-control @error('icon_path') is-invalid @enderror" required>
        @error('icon_path')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
  document.getElementById('icon_preset').addEventListener('change', function () {
    if (this.value) {
      document.getElementById('icon_path').value = this.value;
      document.getElementById('icon_preview_path').setAttribute('d', this.value);
    }
  });
  document.getElementById('icon_path').addEventListener('input', function () {
    document.getElementById('icon_preview_path').setAttribute('d', this.value);
  });
</script>
@endpush