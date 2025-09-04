@extends('admin.layouts.main')

@section('content')
<div class="row">
  <div class="col-lg-12 d-flex align-items-strech">
    <div class="card w-100">
      <div class="card-header bg-primary">
        <h5 class="card-title fw-semibold text-white mb-0">Edit Produk Hukum Desa</h5>
      </div>
      <div class="card-body">
        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('admin.produk-hukum-desa.update', $item->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label class="form-label">Judul Informasi</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $item->judul) }}" required>
          </div>

          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Tahun</label>
              <input type="number" name="tahun" class="form-control" value="{{ old('tahun', $item->tahun) }}">
            </div>
            <div class="col-md-8 mb-3">
              <label class="form-label">Kategori</label>
              <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $item->kategori) }}">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">File (PDF)</label>
            <input type="file" name="file" accept="application/pdf" class="form-control">
            @if($item->file_path)
              <small class="text-muted d-block mt-1">
                File sekarang:
                <a href="{{ asset('storage/'.$item->file_path) }}" target="_blank">Lihat</a>
              </small>
            @endif
          </div>

          <div class="d-flex gap-2">
            <a href="{{ route('admin.produk-hukum-desa.index') }}" class="btn btn-light">Batal</a>
            <button class="btn btn-primary">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
