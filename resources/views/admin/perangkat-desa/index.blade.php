@extends('admin.layouts.main')

@section('content')
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header bg-primary d-flex justify-content-between align-items-center">
        <h5 class="text-white mb-0">Perangkat Desa (Halaman Tunggal)</h5>
        @if($item)
          <a href="{{ route('admin.perangkat-desa.edit', $item->id) }}" class="btn btn-light">Edit</a>
        @else
          <a href="{{ route('admin.perangkat-desa.create') }}" class="btn btn-light">+ Buat</a>
        @endif
      </div>
      <div class="card-body">
        @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif

        @if(!$item)
          <p class="text-muted mb-0">Belum ada data. Klik tombol <b>Buat</b> untuk menambahkan.</p>
        @else
          <div class="row g-3">
            <div class="col-md-5">
              @if($item->image_path)
                <img src="{{ asset('storage/'.$item->image_path) }}" alt="Foto bersama" class="img-fluid rounded shadow-sm">
              @else
                <div class="p-4 text-center text-muted border rounded">Tidak ada gambar</div>
              @endif
            </div>
            <div class="col-md-7">
              <h4 class="mb-2">{{ $item->title }}</h4>
              @if($item->intro)
                <p class="text-muted">{!! nl2br(e($item->intro)) !!}</p>
              @endif>
              @if($item->penjelasan)
                <hr>
                <h6 class="mb-2">Penjelasan</h6>
                <div>{!! nl2br(e($item->penjelasan)) !!}</div>
              @endif
              <div class="mt-3">
                <span class="badge {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}">
                  {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
                <small class="text-muted ms-2">Diubah: {{ $item->updated_at->format('d M Y H:i') }}</small>
              </div>
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
