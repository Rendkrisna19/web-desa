@extends('layouts.main')

@section('content')
<style>
  :root{ --ink:#0f172a; --muted:#64748b; --ring:#e2e8f0; --soft:#f8fafc; }
  section.pd-wrap{ padding:64px 0 88px; background:linear-gradient(180deg,#f9fbff 0%,#fff 100%); }
  .pd-card{ max-width:980px; margin:0 auto; padding:28px 28px 34px; background:#fff; border:1px solid var(--ring);
    border-radius:22px; box-shadow:0 14px 40px rgba(2,6,23,.08); }
  .pd-title{ text-align:center; font-weight:900; color:var(--ink); margin-bottom:6px; }
  .pd-sub{ text-align:center; color:var(--muted); margin-bottom:12px; }
  .pd-badge{ display:inline-block; padding:6px 12px; border-radius:999px; background:#e6f0ff; color:#1d4ed8; font-size:.8rem; font-weight:700; }
  .pd-photo{ display:block; width:100%; max-width:640px; margin:20px auto 18px; aspect-ratio:16/9; object-fit:cover;
    background:#eef2f7; border-radius:18px; box-shadow:0 16px 44px rgba(2,6,23,.10); }
  .pd-intro{ max-width:860px; margin:0 auto; text-align:center; color:var(--muted); }
  .pd-section{ margin-top:26px; padding:18px 20px; background:linear-gradient(#fff,#fbfdff); border:1px solid var(--ring); border-radius:16px; }
  .pd-section h5{ margin:0 0 10px; font-weight:800; color:var(--ink); }
  .pd-body{ white-space:pre-line; color:#334155; line-height:1.75; }
</style>

<section class="pd-wrap">
  <div class="container">
    @if(!$item)
      {{-- Fallback demo (supaya kamu lihat tampilan meski DB kosong) --}}
      <div class="pd-card">
        <div class="text-center">
          <h2 class="pd-title">Perangkat Desa Kwangsen</h2>
          <p class="pd-sub">Struktur perangkat desa beserta jabatan masing-masing.</p>
          <span class="pd-badge">DEMO</span>
        </div>
        <div class="pd-photo d-flex align-items-center justify-content-center text-muted" style="height:320px;">No Image</div>
        <p class="pd-intro">Contoh intro singkat. Silakan isi data dari halaman admin untuk mengganti contoh ini.</p>
        <div class="pd-section">
          <h5>Penjelasan</h5>
          <div class="pd-body">
TUGAS
- Menyusun program pembangunan desa.
- Melaksanakan pelayanan administrasi masyarakat.

WEWENANG
- Mengelola keuangan desa secara akuntabel.
- Mengawasi pelaksanaan program pembangunan.

DAFTAR NAMA
Kepala Desa: Budi Santoso
Sekretaris Desa: Ani Lestari
Kaur Keuangan: Joko Pranoto
Kasi Pemerintahan: Dedi Firmansyah
Kasi Kesejahteraan: Siti Aisyah
          </div>
        </div>
      </div>
    @else
      <div class="pd-card">
        <div class="text-center">
          <h2 class="pd-title">Perangkat Desa Kwangsen</h2>
          <p class="pd-sub">Struktur perangkat desa beserta jabatan masing-masing.</p>
          <span class="pd-badge">{{ $item->is_active ? 'AKTIF' : 'NONAKTIF' }}</span>
        </div>

        {{-- Foto bersama --}}
        @if($item->image_path)
          <img src="{{ asset('storage/'.$item->image_path) }}" alt="Foto bersama perangkat desa" class="pd-photo" loading="lazy">
        @else
          <div class="pd-photo d-flex align-items-center justify-content-center text-muted" style="height:320px;">No Image</div>
        @endif

        {{-- Intro --}}
        @if($item->intro)
          <p class="pd-intro">{!! nl2br(e($item->intro)) !!}</p>
        @endif

        {{-- Penjelasan --}}
        @if($item->penjelasan)
          <div class="pd-section">
            <h5>Penjelasan</h5>
            <div class="pd-body">{!! nl2br(e($item->penjelasan)) !!}</div>
          </div>
        @endif
      </div>
    @endif
  </div>
</section>
@endsection
