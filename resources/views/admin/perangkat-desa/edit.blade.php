@extends('admin.layouts.main')

@section('content')
<div class="row">
  <div class="col-lg-12 d-flex align-items-stretch">
    <div class="card w-100">
      <div class="card-header bg-primary"><h5 class="text-white mb-0">Edit Halaman Perangkat Desa</h5></div>
      <div class="card-body">
        @if ($errors->any())
          <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        <form action="{{ route('admin.perangkat-desa.update', $item->id) }}" method="POST" enctype="multipart/form-data">
          @csrf @method('PUT')

          <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                   value="{{ old('title', $item->title) }}" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Foto Bersama</label>
            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                   accept="image/*" onchange="pdPreview(this)">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror

            @if($item->image_path)
              <div class="mt-2">
                <small class="text-muted d-block mb-1">Saat ini:</small>
                <img src="{{ asset('storage/'.$item->image_path) }}" alt="" class="rounded" style="height:160px;object-fit:cover">
              </div>
            @endif

            <img id="pd-preview" class="mt-2 d-none rounded" style="height:160px;object-fit:cover">
          </div>

          <div class="mb-3">
            <label class="form-label">Ringkasan / Intro</label>
            <textarea name="intro" rows="3" class="form-control @error('intro') is-invalid @enderror">{{ old('intro', $item->intro) }}</textarea>
            @error('intro') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Penjelasan (gabungan tugas, wewenang, dan daftar nama)</label>
            <textarea name="penjelasan" rows="10" class="form-control @error('penjelasan') is-invalid @enderror">{{ old('penjelasan', $item->penjelasan) }}</textarea>
            @error('penjelasan') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="mb-3">
            <div class="form-check">
              <input type="hidden" name="is_active" value="0">
              <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                     {{ old('is_active', (int)$item->is_active) ? 'checked' : '' }}>
              <label class="form-check-label" for="is_active">Aktif</label>
            </div>
          </div>

          <div class="d-flex gap-2">
            <a href="{{ route('admin.perangkat-desa.index') }}" class="btn btn-light">Batal</a>
            <button class="btn btn-primary">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
function pdPreview(input){
  const f = input.files?.[0]; const img = document.getElementById('pd-preview');
  if(!f){ img.classList.add('d-none'); return; }
  img.src = URL.createObjectURL(f); img.classList.remove('d-none');
}
</script>
@endsection
