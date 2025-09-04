@extends('admin.layouts.main')

@section('content')
<div class="row">
  <div class="col-lg-12 d-flex align-items-strech">
    <div class="card w-100">
      <div class="card-header bg-primary">
        <div class="d-flex justify-content-between align-items-center">
          <h5 class="card-title fw-semibold text-white mb-0">Lembaga Ekonomi Desa</h5>
        </div>
      </div>
      <div class="card-body">
        @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif

        <div class="row g-3">
          <div class="col-md-6">
            <div class="card h-100">
              <div class="card-body">
                <h5 class="mb-2">BUMDes</h5>
                <p class="text-muted mb-3">Kelola Visi, Misi, Gambar, dan Penjelasan.</p>
                @if($bumdes?->imageUrl())
                  <img src="{{ $bumdes->imageUrl() }}" class="img-fluid rounded mb-3" alt="BUMDes">
                @endif
                <a href="{{ route('admin.le.edit','bumdes') }}" class="btn btn-primary">Edit BUMDes</a>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card h-100">
              <div class="card-body">
                <h5 class="mb-2">KopDes</h5>
                <p class="text-muted mb-3">Kelola Visi, Misi, Gambar, dan Penjelasan.</p>
                @if($kopdes?->imageUrl())
                  <img src="{{ $kopdes->imageUrl() }}" class="img-fluid rounded mb-3" alt="KopDes">
                @endif
                <a href="{{ route('admin.le.edit','kopdes') }}" class="btn btn-primary">Edit KopDes</a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
@endsection
