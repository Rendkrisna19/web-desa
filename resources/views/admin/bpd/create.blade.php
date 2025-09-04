@extends('admin.layouts.main')

@section('content')
<div class="row">
  <div class="col-lg-12 d-flex align-items-stretch">
    <div class="card w-100">
      <div class="card-header bg-primary">
        <h5 class="text-white mb-0">Tambah BPD</h5>
      </div>

      <div class="card-body">
        {{-- Error global --}}
        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('admin.bpd.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <div class="mb-3">
            <label class="form-label">Judul / Nama</label>
            <input type="text" name="title"
                   class="form-control @error('title') is-invalid @enderror"
                   value="{{ old('title') }}" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Foto (jpg/png/webp, maks 2MB)</label>
            <input type="file" name="image"
                   class="form-control @error('image') is-invalid @enderror"
                   accept="image/*" onchange="previewImage(this)">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <img id="preview" src="#" alt="" class="mt-2 d-none rounded" style="height:140px;object-fit:cover;">
          </div>

          <div class="mb-3">
            <label class="form-label">Penjelasan</label>
            <textarea name="description" rows="4"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Urutan</label>
              <input type="number" name="sort_order"
                     class="form-control @error('sort_order') is-invalid @enderror"
                     value="{{ old('sort_order', 0) }}">
              @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3 d-flex align-items-end">
              <div class="form-check">
                {{-- penting: hidden 0 agar field selalu terkirim --}}
                <input type="hidden" name="is_active" value="0">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                       {{ old('is_active', 1) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Aktif</label>
              </div>
            </div>
          </div>

          <div class="d-flex gap-2">
            <a href="{{ route('admin.bpd.index') }}" class="btn btn-light">Batal</a>
            <button class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

{{-- Preview image --}}
<script>
  function previewImage(input){
    const file = input.files && input.files[0];
    const img = document.getElementById('preview');
    if(!file){ img.classList.add('d-none'); return; }
    img.src = URL.createObjectURL(file);
    img.classList.remove('d-none');
  }
</script>
@endsection
