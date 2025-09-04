<!-- ======= Footer ======= -->
<footer id="footer">
    <div class="footer-top">
      <div class="container">
        <div class="row">

          <div class="col-lg-6 col-md-6 footer-info">
            <img src="{{ asset('storage/' . $logo->logo) }}" class="mb-2" alt="Logo" width="250">
            <h3>{{ $nm_desa }}</h3>
            <p>
              Kecamatan {{ $kecamatan }}, Kabupaten {{ $kabupaten }}, <br> Provinsi {{ $provinsi }}, Kode Pos {{ $kode_pos }}<br><br>
              <strong>Nomor HP :</strong> {{ $no_hp }}<br>
              <strong>Email :</strong> {{ $email }}<br>
            </p>
          </div>

          <div class="col-lg-3 col-md-6 footer-links">
            <h4>Menu</h4>
            <ul>
              <li><i class="bx bx-chevron-right"></i> <a href="/">Beranda</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="/berita">Berita</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="/bumdes">Lembaga Ekonomi Desa</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="/data-desa">Data Desa</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="/kontak">Kontak Kami</a></li>
            </ul>
          </div>

          <div class="col-lg-3 col-md-6 footer-links">
            <h4>Profil Desa</h4>
            <ul>
              <li><i class="bx bx-chevron-right"></i> <a href="/wilayah">Wilayah</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="/sejarah">Sejarah</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="/visi-misi">Visi & Misi</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="/perangkat-desa">Perangkat Desa</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="/peta-desa">Peta Desa</a></li>
            </ul>
          </div>


        </div>
      </div>
    </div>

    <div class="container">
      <div class="copyright">
        <strong><span>Copyright &copy; 2025/2026</span>. || by Pemerintah Desa Kwangsen. All Rights
          Reserved.</strong>
          <p class="mb-2 mt-0">Jalan masjid, Dusun I, Kwangsen, Kec. Jiwan, Kab. Madiun, Jawa Timur 63161 | 
            <i class="fa fa-phone"></i> Telp: 0895-3644-19987</p>
      </div>
    </div>
  </footer><!-- End Footer -->