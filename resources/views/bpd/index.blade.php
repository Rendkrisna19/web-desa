@extends('layouts.main')

@section('content')
<style>
  /* ===================== BPD Page (image center + text below) ===================== */
  :root{
    --ink:#22313f; --muted:#6b7b88; --accent:#1e88e5; --accent-2:#0ea5e9;
    --card:#ffffff; --soft:#f5f9ff; --ring:#e6eef6; --shadow:0 10px 30px rgba(16,24,40,.10);
    --radius:18px;
  }

  .bpd-wrap{ background:linear-gradient(180deg,#f8fbff 0%,#f3f7fc 40%,#ffffff 100%); padding:48px 0 64px; }
  .bpd-heading{ color:var(--ink); font-weight:800; letter-spacing:.2px; margin-bottom:8px; }
  .bpd-sub{ color:var(--muted); font-size:15px; margin-bottom:28px; }

  /* Kartu profil tunggal: gambar di tengah, teks di bawah */
  .bpd-profile{
    border:1px solid var(--ring); background:var(--card); border-radius:var(--radius);
    box-shadow:var(--shadow); padding:22px; transition:box-shadow .18s ease, transform .18s ease;
  }
  .bpd-profile:hover{ transform:translateY(-4px); box-shadow:0 16px 42px rgba(16,24,40,.16); border-color:#dce8f4; }

  .bpd-figure{ display:flex; flex-direction:column; align-items:center; gap:14px; }
  .bpd-photo{
    display:block; width:100%; max-width:720px; height:360px;
    object-fit:cover; border-radius:16px; background:#e9f1fa; box-shadow:0 8px 26px rgba(0,0,0,.08);
  }
  @media (max-width:768px){ .bpd-photo{ height:240px; } }

  .bpd-chip{
    align-self:flex-end; margin-top:-6px;
    background:rgba(30,136,229,.12); color:#0b6ec9; border:1px solid rgba(30,136,229,.25);
    padding:6px 12px; border-radius:999px; font-size:12px; font-weight:700; backdrop-filter:blur(4px);
  }

  .bpd-name{ margin:10px 0 4px; color:var(--ink); font-weight:800; font-size:22px; text-align:center; }
  .bpd-role{ margin:0 0 10px; font-size:14px; color:var(--muted); text-align:center; }

  .bpd-divider{
    height:3px; width:96px; border-radius:99px; margin:14px auto;
    background:linear-gradient(90deg,var(--accent),var(--accent-2)); opacity:.9;
  } 

  .bpd-desc{
    color:var(--ink); font-size:15.5px; line-height:1.72; margin:0 auto; max-width:860px;
  }
  .bpd-desc.collapsed{
    display:-webkit-box; -webkit-line-clamp:5; -webkit-box-orient:vertical; overflow:hidden;
  }

  .bpd-more{
    display:inline-block; margin:12px auto 0; font-size:13px; font-weight:700; color:#0b6ec9;
    border:1px dashed rgba(14,165,233,.35); background:rgba(14,165,233,.08);
    padding:6px 12px; border-radius:10px;
  }
  .bpd-more:hover{ text-decoration:none; background:rgba(14,165,233,.12); }

  /* Spasi antar item jika datanya lebih dari satu */
  .bpd-stack{ display:flex; flex-direction:column; gap:22px; }
</style>

<section class="bpd-wrap">
  <div class="container">
    <div class="text-center">
      <h2 class="bpd-heading">Badan Permusyawaratan Desa (BPD)</h2>
      <div class="bpd-sub">Struktur & profil singkat anggota BPD—bersama membangun tata kelola desa.</div>
    </div>

    @if($items->isEmpty())
      <div class="text-center text-muted">Belum ada data.</div>
    @else
      <div class="bpd-stack">
        @foreach($items as $it)
          <article class="bpd-profile">

            <div class="bpd-figure">
              {{-- Status chip (kanan atas kartu) --}}
              <span class="bpd-chip">{{ $it->is_active ? 'AKTIF' : 'NONAKTIF' }}</span>

              {{-- Hanya 1 gambar di tengah --}}
              @if($it->imageUrl())
                <img src="{{ $it->imageUrl() }}" alt="{{ $it->title }}" class="bpd-photo">
              @else
                <div class="bpd-photo" style="display:flex;align-items:center;justify-content:center;">
                  <span style="color:#8aa6bf;font-size:14px;">Tidak ada gambar</span>
                </div>
              @endif
            </div>

            {{-- Judul / Nama --}}
            <h3 class="bpd-name">{{ $it->title }}</h3>

            {{-- Baris ringkas (ambil 1–2 kalimat pertama dari deskripsi jika ada) --}}
            @if($it->description)
              <p class="bpd-role">
                {{ \Illuminate\Support\Str::of(strip_tags($it->description))->limit(140,'…') }}
              </p>
            @else
              <p class="bpd-role">&nbsp;</p>
            @endif

            <div class="bpd-divider"></div>

            {{-- Penjelasan lengkap di bawah gambar --}}
            @if($it->description)
              @php
                // Ubah newline jadi <br>, lalu rapikan paragraf
                $htmlDesc = nl2br(e($it->description));
              @endphp

              <div id="desc-{{ $it->id }}" class="bpd-desc collapsed">{!! $htmlDesc !!}</div>
              <div class="text-center">
                <button class="btn bpd-more" type="button" data-target="#desc-{{ $it->id }}" aria-expanded="false">
                  Selengkapnya
                </button>
              </div>
            @endif

          </article>
        @endforeach
      </div>
    @endif
  </div>
</section>

<script>
  // toggle expand/collapse deskripsi (per item)
  document.addEventListener('click', function(e){
    const btn = e.target.closest('.bpd-more');
    if(!btn) return;
    const sel = btn.getAttribute('data-target');
    const el  = document.querySelector(sel);
    if(!el) return;

    const collapsed = el.classList.toggle('collapsed'); // toggle kelas
    const expanded  = !collapsed;
    btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    btn.textContent = expanded ? 'Tutup' : 'Selengkapnya';
  }, false);
</script>
@endsection
