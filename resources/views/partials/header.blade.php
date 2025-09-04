<!-- ===== Header: full fixed & responsive ===== -->
<style>
  :root{
    --header-h:56px;
    --gap:14px;          /* jarak antar menu desktop */
    --fz:14px;           /* font size menu */
    --brand-w:150px;     /* lebar slot kiri untuk logo (agar presisi kiri) */
    --pad:16px;          /* padding kiri/kanan container */
    --primary:#3d485f;
    --muted:#0f172a;
    --hover:#eff6ff;
  }

  /* reset kecil */
  #site-header, #site-header * { box-sizing:border-box; }
  #site-header a{ text-decoration:none; color:inherit; }

  /* header fixed top */
  #site-header{
    position:sticky; top:0; z-index:1000;
    background:#fff; border-bottom:1px solid rgba(15,23,42,.06);
  }

  /* gunakan container-fluid agar logo benar2 kiri viewport */
  #site-header .wrap{
    max-width:100%;
    padding:0;             /* nolkan padding container */
  }

  /* baris utama */
  .nav-row{
    min-height:var(--header-h);
    display:flex; align-items:center;
    gap:12px;
  }

  /* SLOT KIRI: brand strip full-bleed (presisi kiri) */
  .brand-strip{
    width:var(--brand-w);
    padding-left:var(--pad);
    display:flex; align-items:center;
    flex:0 0 auto;
  }
  .brand-strip .logo img{
    height:34px; width:auto; display:block;
  }
  .brand-strip h1{ margin:0; font-size:0; line-height:0; }

  /* SLOT KANAN: nav */
  nav#navbar{
    padding-right:var(--pad);
    flex:1 1 auto; display:flex; justify-content:flex-end;
    position:relative;
  }
  nav#navbar > ul{
    margin:0; padding:0; list-style:none;
    display:flex; align-items:center; gap:var(--gap);
    font-size:var(--fz); color:var(--muted);
    white-space:nowrap;
  }
  nav#navbar > ul > li{ position:relative; }

  /* level-1 */
  nav#navbar > ul > li > a,
  .nav-link{
    display:flex; align-items:center; gap:6px;
    padding:6px 8px; border-radius:8px;
    height:var(--header-h);
  }
  nav#navbar > ul > li > a:hover,
  nav#navbar a.active{
    background:var(--hover); color:var(--primary);
  }

  /* caret */
  .bi{ font-size:12px; }

  /* dropdown desktop */
  .dropdown > ul{
    position:absolute; left:0; top:calc(100% - 6px);
    min-width:240px; background:#fff;
    border:1px solid rgba(15,23,42,.08);
    border-radius:12px; padding:8px; margin:0; list-style:none;
    box-shadow:0 12px 30px rgba(15,23,42,.08);
    opacity:0; visibility:hidden; transform:translateY(6px);
    transition:.18s ease; z-index:20;
  }
  .dropdown:hover > ul{ opacity:1; visibility:visible; transform:translateY(0); }
  .dropdown ul li a{
    display:block; padding:10px 12px; border-radius:8px; color:#0f172a;
  }
  .dropdown ul li a:hover{ background:var(--hover); color:var(--primary); }

  /* toggle mobile (hamburger) */
  .mobile-nav-toggle{
    display:none; font-size:24px; line-height:1; cursor:pointer;
  }

  /* ======= MOBILE ======= */
  @media (max-width: 992px){
    :root{ --header-h:54px; --fz:13px; --gap:10px; --brand-w:auto; }
    .mobile-nav-toggle{ display:block; margin-right:var(--pad); }

    /* nav = offcanvas */
    nav#navbar{
      position:fixed; inset:var(--header-h) 0 0 0;
      background:rgba(0,0,0,.25); padding:0; display:none;
    }
    nav#navbar.active{ display:block; }

    nav#navbar > ul{
      position:absolute; right:0; top:0; bottom:0;
      width:min(86vw, 360px);
      background:#fff; padding:12px;
      flex-direction:column; align-items:stretch; gap:6px;
      overflow:auto; border-top-left-radius:14px; border-bottom-left-radius:14px;
    }
    nav#navbar > ul > li > a{ height:auto; padding:12px 10px; }

    /* dropdown = accordion */
    .dropdown > ul{
      position:static; transform:none; opacity:1; visibility:visible;
      border:0; box-shadow:none; padding:4px 6px; display:none; background:transparent;
    }
    .dropdown.open > ul{ display:block; }
    .dropdown > a{ justify-content:space-between; }
  }

  /* cegah scroll horizontal */
  html, body{ overflow-x:hidden; }
</style>

<header id="site-header">
  <div class="wrap container-fluid">
    <div class="nav-row">
      <!-- kiri: logo benar-benar presisi kiri -->
      <div class="brand-strip">
        <div class="logo">
          <h1>
            <a href="/">
              <img src="{{ asset('storage/' . $logo->logo) }}" alt="Logo">
            </a>
          </h1>
        </div>
      </div>

      <!-- kanan: menu -->
      <nav id="navbar" class="navbar" aria-label="Site">
        <ul>
          <li><a class="nav-link active" href="/">Beranda</a></li>

          <li class="dropdown">
            <a href="#"><span>Profil Desa</span> <i class="bi bi-chevron-down" aria-hidden="true"></i></a>
            <ul>
              <li><a href="/wilayah">Wilayah</a></li>
              <li><a href="/sejarah">Sejarah</a></li>
              <li><a href="/visi-misi">Visi &amp; Misi</a></li>
              <li><a href="/peta-desa">Peta Desa</a></li>
            </ul>
          </li>

          <li class="dropdown">
            <a href="#"><span>Pemerintahan</span> <i class="bi bi-chevron-down" aria-hidden="true"></i></a>
            <ul>
              <li><a href="/perangkat-desa">Pemerintah Desa</a></li>
              <li><a href="/bpd">Badan Permusyawaratan Desa</a></li>
            </ul>
          </li>

          <li><a class="nav-link" href="/data-desa">Data Desa</a></li>

          <li class="dropdown">
            <a href="#"><span>Informasi</span> <i class="bi bi-chevron-down" aria-hidden="true"></i></a>
            <ul>
              <li><a href="/pengumuman">Pengumuman</a></li>
              <li><a href="/berita">Berita</a></li>
              <li><a href="/gallery">Gallery</a></li>
              <li><a href="/apbdesa">APBDesa</a></li>
            </ul>
          </li>

          <li class="dropdown">
            <a href="#"><span>Lembaga Ekonomi Desa</span> <i class="bi bi-chevron-down" aria-hidden="true"></i></a>
            <ul>
              <li><a href="/bumdes">BUMDes</a></li>
              <li><a href="/kopdes">KopDes</a></li>
            </ul>
          </li>

          <li class="dropdown">
            <a href="#"><span>Produk Hukum</span> <i class="bi bi-chevron-down" aria-hidden="true"></i></a>
            <ul>
              <li><a href="/undang-undang">Undang-Undang</a></li>
              <li><a href="/perpu">PERPU</a></li>
              <li><a href="/peraturan-pemerintah">Peraturan Pemerintah</a></li>
              <li><a href="/peraturan-presiden">Peraturan Presiden</a></li>
              <li><a href="/peraturan-menteri-lembaga">Peraturan Menteri - Lembaga</a></li>
              <li><a href="/peraturan-daerah-provinsi">Peraturan Daerah Provinsi</a></li>
              <li><a href="/peraturan-gubernur">Peraturan Gubernur</a></li>
              <li><a href="/peraturan-daerah-kabupaten">Peraturan Daerah Kabupaten</a></li>
              <li><a href="/peraturan-bupati">Peraturan Bupati</a></li>
              <li><a href="/produk-hukum-desa">Produk Hukum Desa</a></li>
            </ul>
          </li>

          <li><a class="nav-link" href="/layanan">Pelayanan</a></li>
          <li><a class="nav-link" href="/kontak">Kontak kami</a></li>
          <li><a class="nav-link" href="/login">Masuk</a></li>
        </ul>
      </nav>

      <i class="bi bi-list mobile-nav-toggle" aria-label="Buka menu" role="button" tabindex="0"></i>
    </div>
  </div>
</header>

<script>
  // toggle mobile
  const toggleBtn = document.querySelector('.mobile-nav-toggle');
  const navbar = document.getElementById('navbar');
  toggleBtn?.addEventListener('click', ()=> navbar.classList.toggle('active'));
  navbar?.addEventListener('click', (e)=> { if (e.target === navbar) navbar.classList.remove('active'); });

  // dropdown accordion (mobile)
  document.querySelectorAll('#navbar .dropdown > a').forEach(a=>{
    a.addEventListener('click', (e)=>{
      if (window.matchMedia('(max-width: 992px)').matches){
        e.preventDefault();
        a.parentElement.classList.toggle('open');
      }
    });
  });

  // rapatin otomatis kalau kepanjangan: kecilkan gap dan font stepwise
  function fitMenu(){
    const ul = document.querySelector('#navbar > ul');
    if (!ul) return;
    let gap = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--gap'));
    let fz  = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--fz'));
    const max = ul.parentElement.clientWidth - 10;

    // reset dulu
    document.documentElement.style.setProperty('--gap', '14px');
    document.documentElement.style.setProperty('--fz',  '14px');

    // turunkan bertahap sampai muat
    for (let i=0;i<6;i++){
      if (ul.scrollWidth <= max) break;
      gap = Math.max(6, gap-2);
      fz  = Math.max(12, fz-1);
      document.documentElement.style.setProperty('--gap', gap+'px');
      document.documentElement.style.setProperty('--fz',  fz+'px');
    }
  }
  window.addEventListener('load', fitMenu);
  window.addEventListener('resize', fitMenu);
</script>
