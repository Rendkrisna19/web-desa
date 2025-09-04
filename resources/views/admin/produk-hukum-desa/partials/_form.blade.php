<div class="mb-3">
  <label class="form-label">Judul</label>
  <input type="text" name="judul" value="{{ old('judul', $item->judul ?? '') }}" class="form-control @error('judul') is-invalid @enderror" required>
  @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
  <div class="col-md-4 mb-3">
    <label class="form-label">Tahun</label>
    <input type="number" name="tahun" value="{{ old('tahun', $item->tahun ?? '') }}" class="form-control @error('tahun') is-invalid @enderror" placeholder="2024">
    @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>
  <div class="col-md-8 mb-3">
    <label class="form-label">Kategori</label>
    <input type="text" name="kategori" value="{{ old('kategori', $item->kategori ?? '') }}" class="form-control @error('kategori') is-invalid @enderror" placeholder="Informasi Setiap Saat">
    @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>
</div>

<div class="mb-3">
  <label class="form-label">File (PDF)</label>
  <input type="file" name="file" accept="application/pdf" class="form-control @error('file') is-invalid @enderror">
  @if(!empty($item->file_path))
    <small class="text-muted">File sekarang:
      <a href="{{ route('admin.produk-hukum-desa.download', $item->id) }}" target="_blank">Lihat</a>
    </small>
  @endif
  @error('file') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="d-flex gap-2">
  <a href="{{ route('admin.produk-hukum-desa.index') }}" class="btn btn-light">Batal</a>
  <button class="btn btn-primary">{{ $submit }}</button>
</div>
