@extends('layouts.main')

@section('content')
<section class="counts section-bg">
  <div class="container">
    <div class="section-title">
      <h2>{{ $page->judul ?? 'KopDes' }}</h2>
    </div>

    <div class="row align-items-center">
      <!-- Bagian teks -->
      <div class="col-lg-6">
        <h5 class="mb-2">Visi</h5>
        @if($page?->visi)
          <ul class="mb-4">
            @foreach(preg_split('/\r\n|\r|\n/', $page->visi) as $v)
              @if(trim($v) !== '') <li>{{ $v }}</li> @endif
            @endforeach
          </ul>
        @else
          <p class="text-muted">Belum ada visi.</p>
        @endif

        <h5 class="mb-2">Misi</h5>
        @if($page?->misi)
          <ul class="mb-4">
            @foreach(preg_split('/\r\n|\r|\n/', $page->misi) as $m)
              @if(trim($m) !== '') <li>{{ $m }}</li> @endif
            @endforeach
          </ul>
        @else
          <p class="text-muted">Belum ada misi.</p>
        @endif

        @if($page?->deskripsi)
          <p class="mb-0">{!! nl2br(e($page->deskripsi)) !!}</p>
        @else
          <p class="text-muted">Belum ada deskripsi.</p>
        @endif
      </div>

      <!-- Bagian gambar -->
      <div class="col-lg-6 text-center">
        @if($page?->imageUrl())
          <img src="{{ $page->imageUrl() }}" alt="Gambar {{ $page->judul }}" class="img-fluid rounded shadow">
        @else
          <div class="text-muted">Belum ada gambar.</div>
        @endif
      </div>
    </div>
  </div>
</section>
@endsection
