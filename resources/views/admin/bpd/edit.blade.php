@extends('admin.layouts.main')

@section('content')
<div class="row">
  <div class="col-lg-12 d-flex align-items-stretch">
    <div class="card w-100">
      <div class="card-header bg-primary"><h5 class="text-white mb-0">Edit BPD</h5></div>
      <div class="card-body">

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('admin.bpd.update', $item->id) }}" method="POST" enctype="multipart/form-data">
          @csrf @method('PUT')

          <div class="mb-3">
            <label class="form-label">Judul / Nama</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                   value="{{ old('title', $item->title) }}" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Foto</label>
            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            @if($item->image_path)
              <small class="text-muted d-block mt-1">Saat ini: <a href="{{ Storage::url($item->image_path) }}" target="_blank">Lihat</a></small>
            @endif
          </div>

          <div class="mb-3">
            <label class="form-label">Penjelasan</label>
            <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $item->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Urutan</label>
              <input type="number" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
                     value="{{ old('sort_order', $item->sort_order) }}">
              @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3 d-flex align-items-end">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                       {{ old('is_active', $item->is_active) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Aktif</label>
              </div>
            </div>
          </div>

          <div class="d-flex gap-2">
            <a href="{{ route('admin.bpd.index') }}" class="btn btn-light">Batal</a>
            <button class="btn btn-primary">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
