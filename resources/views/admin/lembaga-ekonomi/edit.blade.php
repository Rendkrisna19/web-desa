@extends('admin.layouts.main')

@section('content')
<div class="row">
  <div class="col-lg-12 d-flex align-items-strech">
    <div class="card w-100">
      <div class="card-header bg-primary">
        <h5 class="card-title fw-semibold text-white mb-0">Edit {{ $page->judul ?? strtoupper($page->jenis) }}</h5>
      </div>
      <div class="card-body">
        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
          </div>
        @endif

        <form action="{{ route('admin.le.update', $page->jenis) }}" method="POST" enctype="multipart/form-data">
          @csrf @method('PUT')

          <div class="mb-3">
            <label class="form-label">Judul Halaman</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $page->judul) }}" required>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Visi</label>
              <textarea name="visi" rows="5" class="form-control" placeholder="Tulis setiap poin di baris baru...">{{ old('visi', $page->visi) }}</textarea>
              <small class="text-muted">Tips: pisahkan setiap poin visi dengan baris baru.</small>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Misi</label>
              <textarea name="misi" rows="5" class="form-control" placeholder="Tulis setiap poin di baris baru...">{{ old('misi', $page->misi) }}</textarea>
              <small class="text-muted">Tips: pisahkan setiap poin misi dengan baris baru.</small>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Penjelasan</label>
            <textarea name="deskripsi" rows="5" class="form-control">{{ old('deskripsi', $page->deskripsi) }}</textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Gambar (jpg/png/webp, maks 2MB)</label>
            <input type="file" name="image" accept="image/*" class="form-control">
            @if($page->imageUrl())
              <small class="text-muted d-block mt-1">Gambar sekarang:
                <a href="{{ $page->imageUrl() }}" target="_blank">Lihat</a>
              </small>
            @endif
          </div>

          <div class="d-flex gap-2">
            <a href="{{ route('admin.le.index') }}" class="btn btn-light">Batal</a>
            <button class="btn btn-primary">Simpan</button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>
@endsection
