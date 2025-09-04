<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UmkmController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\SejarahController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\AnggaranController;
use App\Http\Controllers\DataDesaController;
use App\Http\Controllers\kategoriController;
use App\Http\Controllers\PetaDesaController;
use App\Http\Controllers\VisiMisiController;
use App\Http\Controllers\AdminPetaController;
use App\Http\Controllers\AdminUmkmController;
use App\Http\Controllers\AdminAgamaController;
use App\Http\Controllers\AdminBeritaController;
use App\Http\Controllers\AdminKontakController;
use App\Http\Controllers\AdminProfilController;
use App\Http\Controllers\AdminSliderController;
use App\Http\Controllers\AdminCommentController;
use App\Http\Controllers\AdminGalleryController;
use App\Http\Controllers\AdminLayananController;
use App\Http\Controllers\AdminSejarahController;
use App\Http\Controllers\AdminWilayahController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AdminAnggaranController;
use App\Http\Controllers\AdminKategoriController;
use App\Http\Controllers\AdminVisiMisiController;
use App\Http\Controllers\PerangkatDesaController;
use App\Http\Controllers\AdminPekerjaanController;
use App\Http\Controllers\AdminAnnouncementController;
use App\Http\Controllers\AdminJenisKelaminController;
use App\Http\Controllers\AdminVideoProfileController;
use App\Http\Controllers\AdminPerangkatDesaController;
use App\Http\Controllers\AdminIdentitasSitusController;
use App\Http\Controllers\Admin\ProdukHukumDesaController as AdminProdukHukumDesa;
use App\Http\Controllers\LembagaEkonomi\BumdesController;
use App\Http\Controllers\LembagaEkonomi\KopdesController;
use App\Http\Controllers\Admin\LembagaEkonomiController;
use App\Http\Controllers\Admin\BpdController as AdminBpdController;

// Produk Hukum
use App\Http\Controllers\ProdukHukum\UndangUndangController;
use App\Http\Controllers\ProdukHukum\PerpuController;
use App\Http\Controllers\ProdukHukum\PeraturanPemerintahController;
use App\Http\Controllers\ProdukHukum\PeraturanPresidenController;
use App\Http\Controllers\ProdukHukum\PeraturanMenteriLembagaController;
use App\Http\Controllers\ProdukHukum\PeraturanDaerahProvinsiController;
use App\Http\Controllers\ProdukHukum\PeraturanGubernurController;
use App\Http\Controllers\ProdukHukum\PeraturanDaerahKabupatenController;
use App\Http\Controllers\ProdukHukum\PeraturanBupatiController;
use App\Http\Controllers\ProdukHukum\ProdukHukumController;
use App\Http\Controllers\ProdukHukum\ProdukHukumDesaPublicController as PublicProdukHukum;

use App\Http\Controllers\BpdPublicController;

// =================== PUBLIC ===================
Route::get('/', [BerandaController::class, 'index']);
Route::get('/berita', [BeritaController::class, 'index']);
Route::get('/berita/{beritas:slug}', [BeritaController::class, 'berita']);
Route::post('/berita/{slug}', [CommentController::class, 'comment']);
Route::post('/berita/{slug}/reply', [CommentController::class, 'commentReply']);
Route::get('/kategori/{kategori:slug}', [kategoriController::class, 'index']);
Route::get('/wilayah', [WilayahController::class, 'index']);
Route::get('/sejarah', [SejarahController::class, 'index']);
Route::get('/visi-misi', [VisiMisiController::class, 'index']);
Route::get('/perangkat-desa', [PerangkatDesaController::class, 'index']);
Route::get('/data-desa', [DataDesaController::class, 'index']);
Route::get('/peta-desa', [PetaDesaController::class, 'index']);
Route::get('/gallery', [GalleryController::class, 'index']);
Route::get('/pengumuman', [AnnouncementController::class, 'index']);
Route::get('/pengumuman/{pengumuman:slug}', [AnnouncementController::class, 'detail']);
Route::get('/apbdesa', [AnggaranController::class, 'index']);
Route::get('/apbdesa/{anggaran:slug}', [AnggaranController::class, 'detail']);

Route::get('/bumdes', [BumdesController::class, 'index'])->name('bumdes.index');
Route::get('/kopdes', [KopdesController::class, 'index'])->name('kopdes.index');

// BPD (Frontend)
Route::get('/bpd', [BpdPublicController::class, 'index'])->name('bpd.index');

Route::get('/umkm/{umkm:slug}', [UmkmController::class, 'detail']);
Route::get('/kontak', [KontakController::class, 'index']);
Route::get('/layanan', [LayananController::class, 'index']);

// Produk hukum (Frontend)
Route::get('/undang-undang',              [UndangUndangController::class, 'index'])->name('undang-undang.index');
Route::get('/perpu',                       [PerpuController::class, 'index'])->name('perpu.index');
Route::get('/peraturan-pemerintah',        [PeraturanPemerintahController::class, 'index'])->name('peraturan-pemerintah.index');
Route::get('/peraturan-presiden',          [PeraturanPresidenController::class, 'index'])->name('peraturan-presiden.index');
Route::get('/peraturan-menteri-lembaga',   [PeraturanMenteriLembagaController::class, 'index'])->name('peraturan-menteri-lembaga.index');
Route::get('/peraturan-daerah-provinsi',   [PeraturanDaerahProvinsiController::class, 'index'])->name('peraturan-daerah-provinsi.index');
Route::get('/peraturan-gubernur',          [PeraturanGubernurController::class, 'index'])->name('peraturan-gubernur.index');
Route::get('/peraturan-daerah-kabupaten',  [PeraturanDaerahKabupatenController::class, 'index'])->name('peraturan-daerah-kabupaten.index');
Route::get('/peraturan-bupati',            [PeraturanBupatiController::class, 'index'])->name('peraturan-bupati.index');
Route::get('/produk-hukum-desa',           [ProdukHukumController::class, 'index'])->name('produk-hukum.index');
Route::get('/produk-hukum-desa/{id}/file', [PublicProdukHukum::class, 'file'])->name('produk-hukum-desa.file');

// =================== AUTH + ADMIN ===================
Auth::routes();

Route::middleware(['auth', 'is.admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    Route::resource('/slider', AdminSliderController::class);
    Route::get('/video-profile', [AdminVideoProfileController::class, 'index'])->name('video.index');
    Route::put('/video-profile/{id}', [AdminVideoProfileController::class, 'update'])->name('video.update');

    Route::get('/wilayah', [AdminWilayahController::class, 'index'])->name('wilayah.index');
    Route::get('/wilayah/{id}/edit', [AdminWilayahController::class, 'edit'])->name('wilayah.edit');
    Route::put('/wilayah/{id}', [AdminWilayahController::class, 'update'])->name('wilayah.update');

    Route::get('/sejarah', [AdminSejarahController::class, 'index'])->name('sejarah.index');
    Route::get('/sejarah/{id}/edit', [AdminSejarahController::class, 'edit'])->name('sejarah.edit');
    Route::put('/sejarah/{id}', [AdminSejarahController::class, 'update'])->name('sejarah.update');

    Route::get('/visi-misi', [AdminVisiMisiController::class, 'index'])->name('visimisi.index');
    Route::get('/visi-misi/{id}/edit', [AdminVisiMisiController::class, 'edit'])->name('visimisi.edit');
    Route::put('/visi-misi/{id}', [AdminVisiMisiController::class, 'update'])->name('visimisi.update');

    Route::resource('/perangkat-desa', AdminPerangkatDesaController::class);

    Route::get('/peta-desa', [AdminPetaController::class, 'index'])->name('peta.index');
    Route::put('/peta-desa/{id}', [AdminPetaController::class, 'update'])->name('peta.update');

    Route::get('/berita/slug', [AdminBeritaController::class, 'slug'])->name('berita.slug');
    Route::resource('/berita', AdminBeritaController::class);

    Route::get('/komentar', [AdminCommentController::class, 'index'])->name('komentar.index');
    Route::delete('/komentar/{id}', [AdminCommentController::class, 'destroy'])->name('komentar.destroy');

    Route::get('/kategori/slug', [AdminKategoriController::class, 'slug'])->name('kategori.slug');
    Route::resource('/kategori', AdminKategoriController::class);

    Route::resource('/agama', AdminAgamaController::class);
    Route::resource('/jenis-kelamin', AdminJenisKelaminController::class);
    Route::resource('/pekerjaan', AdminPekerjaanController::class);

    Route::get('/umkm/slug', [AdminUmkmController::class, 'slug'])->name('umkm.slug');
    Route::resource('/umkm', AdminUmkmController::class);

    Route::resource('/layanan', AdminLayananController::class);
    Route::resource('/gallery', AdminGalleryController::class);

    Route::get('/pengumuman/slug', [AdminAnnouncementController::class, 'slug'])->name('pengumuman.slug');
    Route::resource('/pengumuman', AdminAnnouncementController::class);

    Route::get('/apbdesa/slug', [AdminAnggaranController::class, 'slug'])->name('apbdesa.slug');
    Route::resource('/apbdesa', AdminAnggaranController::class);

    Route::get('/kontak', [AdminKontakController::class, 'index'])->name('kontak.index');
    Route::put('/kontak/{id}', [AdminKontakController::class, 'update'])->name('kontak.update');

    Route::get('/identitas-situs', [AdminIdentitasSitusController::class, 'index'])->name('identitas.index');
    Route::put('/identitas-situs/{id}', [AdminIdentitasSitusController::class, 'update'])->name('identitas.update');

    Route::get('/profil', [AdminProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil/{id}', [AdminProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil-password', [AdminProfilController::class, 'changePassword'])->name('profil.password');

    Route::resource('produk-hukum-desa', AdminProdukHukumDesa::class)->except(['show']);
    Route::get('produk-hukum-desa/{id}/unduh', [AdminProdukHukumDesa::class, 'download'])
        ->name('produk-hukum-desa.download');

    Route::get('lembaga-ekonomi', [LembagaEkonomiController::class, 'index'])->name('le.index');
    Route::get('lembaga-ekonomi/{jenis}/edit', [LembagaEkonomiController::class, 'edit'])->name('le.edit');
    Route::put('lembaga-ekonomi/{jenis}', [LembagaEkonomiController::class, 'update'])->name('le.update');
    Route::get('/media/lembaga-ekonomi/{jenis}', [LembagaEkonomiController::class, 'image'])->name('le.image');

    // ===== BPD CRUD (dipindahkan ke group ini) =====
    Route::resource('bpd', AdminBpdController::class)->except(['show']);
});
