<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\UnitPosyanduController;
use App\Http\Controllers\JadwalPosyanduController;
use App\Http\Controllers\LayananPosyanduController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\UmkmProductController;

// ── Website Pages ──
Route::get('/', function () {
    return view('website.home');
});

Route::get('/layanan-surat', function () {
    return view('website.layanansurat');
});

Route::get('/profil/perangkat', function () {
    $kepala = App\Models\PerangkatDesa::orderBy('urutan')->first();
    $staffs = App\Models\PerangkatDesa::orderBy('urutan')->skip(1)->take(100)->get();
    return view('website.detailstruktur', compact('kepala', 'staffs'));
});

Route::get('/statistik', [PendudukController::class, 'statistik']);

Route::get('/umkm', [UmkmProductController::class, 'publicIndex'])->name('website.umkm');
Route::get('/umkm/{id}/detail', [UmkmProductController::class, 'publicShow'])->name('website.umkm.detail');

Route::get('/berita', [BeritaController::class, 'publicIndex'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'publicShow'])->name('berita.show');

Route::get('/galeri', [GaleriController::class, 'publicIndex']);

Route::get('/layanan/pengaduan', [PengaduanController::class, 'publicIndex']);

Route::get('/layanan/posyandu', [LayananPosyanduController::class, 'index']);

// Chatbot API
Route::post('/api/chatbot/match', [App\Http\Controllers\ChatbotController::class, 'matchQuery'])->name('api.chatbot.match');

// ── Auth Routes (User) ──
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot.password.post');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// ── Dashboard User (auth required) ──
Route::prefix('user')->middleware('auth')->group(function () {
    Route::get('/dashboard', [PendudukController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/surat', [App\Http\Controllers\SuratController::class, 'userIndex'])->name('user.surat');
    Route::get('/surat/buat', [App\Http\Controllers\SuratController::class, 'userCreate'])->name('user.surat.buat');
    Route::post('/surat', [App\Http\Controllers\SuratController::class, 'userStore'])->name('user.surat.store');
    Route::get('/surat/detail/{id}', [App\Http\Controllers\SuratController::class, 'userShow'])->name('user.surat.detail');
    Route::get('/surat/download/{id}', [App\Http\Controllers\SuratController::class, 'userDownload'])->name('user.surat.download');
    Route::delete('/surat/{id}', [App\Http\Controllers\SuratController::class, 'userDestroy'])->name('user.surat.destroy');
    Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('user.pengaduan');
    Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('user.pengaduan.store');
    Route::get('/pengaduan/{pengaduan}/edit', [PengaduanController::class, 'edit'])->name('user.pengaduan.edit');
    Route::put('/pengaduan/{pengaduan}', [PengaduanController::class, 'update'])->name('user.pengaduan.update');
    Route::delete('/pengaduan/{pengaduan}', [PengaduanController::class, 'destroy'])->name('user.pengaduan.destroy');
    Route::get('/umkm', [UmkmProductController::class, 'userIndex'])->name('user.umkm');
    Route::get('/umkm/tambah', [UmkmProductController::class, 'create'])->name('user.umkm.tambah');
    Route::post('/umkm', [UmkmProductController::class, 'store'])->name('user.umkm.store');
    Route::get('/umkm/{id}/detail', [UmkmProductController::class, 'showDetail'])->name('user.umkm.detail');
    Route::get('/umkm/{id}/edit', [UmkmProductController::class, 'edit'])->name('user.umkm.edit');
    Route::put('/umkm/{id}', [UmkmProductController::class, 'update'])->name('user.umkm.update');
    Route::delete('/umkm/{id}', [UmkmProductController::class, 'destroy'])->name('user.umkm.destroy');
    Route::get('/profile', [PendudukController::class, 'profile']);
    Route::put('/profile', [PendudukController::class, 'updateProfile'])->name('user.profile.update');
    Route::get('/informasiakun', [PendudukController::class, 'informasiakun'])->name('user.informasiakun');
    Route::put('/informasiakun/password', [PendudukController::class, 'updatePassword'])->name('user.password.update');
});

// ── Dashboard Admin ──
Route::prefix('admin')->group(function () {

    // Halaman login admin (publik)
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Semua halaman admin dilindungi middleware admin.auth
    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\AdminDashboardController::class, 'index'])->name('admin.dashboard');

        // Manajemen Admin
        Route::get('/manajemen-admin/data', [App\Http\Controllers\AdminDashboardController::class, 'manajemenData'])->name('admin.manajemen.data');
        Route::get('/manajemen-admin/tambah', [App\Http\Controllers\AdminDashboardController::class, 'manajemenTambah'])->name('admin.manajemen.tambah');
        Route::post('/manajemen-admin/store', [App\Http\Controllers\AdminDashboardController::class, 'manajemenStore'])->name('admin.manajemen.store');
        Route::get('/manajemen-admin/{admin}/edit', [App\Http\Controllers\AdminDashboardController::class, 'manajemenEdit'])->name('admin.manajemen.edit');
        Route::put('/manajemen-admin/{admin}', [App\Http\Controllers\AdminDashboardController::class, 'manajemenUpdate'])->name('admin.manajemen.update');
        Route::put('/manajemen-admin/{admin}/reset', [App\Http\Controllers\AdminDashboardController::class, 'manajemenReset'])->name('admin.manajemen.reset');
        Route::delete('/manajemen-admin/{admin}', [App\Http\Controllers\AdminDashboardController::class, 'manajemenDestroy'])->name('admin.manajemen.destroy');

        Route::get('/profil', [App\Http\Controllers\AdminDashboardController::class, 'profil'])->name('admin.profil');
        Route::put('/profil/update', [App\Http\Controllers\AdminDashboardController::class, 'updateProfil'])->name('admin.profil.update');
        Route::put('/profil/password', [App\Http\Controllers\AdminDashboardController::class, 'updatePassword'])->name('admin.profil.password');
        // Manajemen Konten
        Route::get('/konten/beranda', [App\Http\Controllers\KontenController::class, 'beranda'])->name('admin.konten.beranda');
        Route::post('/konten/beranda/perangkat', [App\Http\Controllers\KontenController::class, 'storePerangkat'])->name('admin.konten.perangkat.store');
        Route::delete('/konten/beranda/perangkat/{id}', [App\Http\Controllers\KontenController::class, 'destroyPerangkat'])->name('admin.konten.perangkat.destroy');
        Route::post('/konten/beranda/perangkat/reorder', [App\Http\Controllers\KontenController::class, 'reorderPerangkat'])->name('admin.konten.perangkat.reorder');

        Route::put('/konten/beranda/visi', [App\Http\Controllers\KontenController::class, 'updateVisi'])->name('admin.konten.visi.update');
        Route::post('/konten/beranda/misi', [App\Http\Controllers\KontenController::class, 'storeMisi'])->name('admin.konten.misi.store');
        Route::put('/konten/beranda/misi/{id}', [App\Http\Controllers\KontenController::class, 'updateMisi'])->name('admin.konten.misi.update');
        Route::delete('/konten/beranda/misi/{id}', [App\Http\Controllers\KontenController::class, 'destroyMisi'])->name('admin.konten.misi.destroy');

        Route::get('/konten/kontak', [App\Http\Controllers\KontenController::class, 'kontak'])->name('admin.konten.kontak');
        Route::put('/konten/kontak', [App\Http\Controllers\KontenController::class, 'updateKontak'])->name('admin.konten.kontak.update');
        Route::get('/surat/data', [App\Http\Controllers\SuratController::class, 'adminDataIndex'])->name('admin.datasurat');
        Route::get('/surat/detail/{id}', [App\Http\Controllers\SuratController::class, 'adminDataShow'])->name('admin.surat.detail');
        Route::post('/surat/generate/{id}', [App\Http\Controllers\SuratController::class, 'adminDataGenerate'])->name('admin.surat.generate');
        Route::post('/surat/reject/{id}', [App\Http\Controllers\SuratController::class, 'adminDataReject'])->name('admin.surat.reject');
        Route::delete('/surat/data/{id}', [App\Http\Controllers\SuratController::class, 'adminDataDestroy'])->name('admin.surat.destroy');
        Route::get('/surat/download/{id}', [App\Http\Controllers\SuratController::class, 'adminDownload'])->name('admin.surat.download');
        Route::get('/surat/export', [App\Http\Controllers\SuratController::class, 'exportExcel'])->name('admin.surat.export');
        Route::get('/surat/export-pdf', [App\Http\Controllers\SuratController::class, 'exportPdf'])->name('admin.surat.export.pdf');


        Route::get('/surat/jenis', [App\Http\Controllers\SuratController::class, 'adminJenisIndex'])->name('admin.jenissurat');
        Route::get('/surat/tambah', [App\Http\Controllers\SuratController::class, 'adminJenisCreate'])->name('admin.surat.tambah');
        Route::post('/surat/jenis', [App\Http\Controllers\SuratController::class, 'adminJenisStore'])->name('admin.surat.jenis.store');
        Route::get('/surat/jenis/{id}/edit', [App\Http\Controllers\SuratController::class, 'adminJenisEdit'])->name('admin.surat.jenis.edit');
        Route::put('/surat/jenis/{id}', [App\Http\Controllers\SuratController::class, 'adminJenisUpdate'])->name('admin.surat.jenis.update');
        Route::put('/surat/jenis/{id}/status', [App\Http\Controllers\SuratController::class, 'adminJenisUpdateStatus'])->name('admin.surat.jenis.updateStatus');
        Route::delete('/surat/jenis/{id}', [App\Http\Controllers\SuratController::class, 'adminJenisDestroy'])->name('admin.surat.jenis.destroy');
        Route::get('/pengaduan/export', [App\Http\Controllers\PengaduanController::class, 'exportExcel'])->name('admin.pengaduan.export');
        Route::get('/pengaduan/export-pdf', [App\Http\Controllers\PengaduanController::class, 'exportPdf'])->name('admin.pengaduan.export.pdf');
        Route::get('/pengaduan', [PengaduanController::class, 'adminIndex'])->name('admin.pengaduan');
        Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'adminShow'])->name('admin.pengaduan.detail');
        Route::put('/pengaduan/{pengaduan}', [PengaduanController::class, 'adminUpdate'])->name('admin.pengaduan.update');
        Route::delete('/pengaduan/{pengaduan}', [PengaduanController::class, 'adminDestroy'])->name('admin.pengaduan.destroy');
        Route::post('/pengaduan/{pengaduan}/toggle-publik', [PengaduanController::class, 'togglePublik'])->name('admin.pengaduan.togglePublik');

        // Jadwal Posyandu Routes
        Route::get('/posyandu/jadwal/export', [JadwalPosyanduController::class, 'exportExcel'])->name('admin.jadwalposyandu.export');
        Route::get('/posyandu/jadwal', [JadwalPosyanduController::class, 'index'])->name('admin.jadwalposyandu');
        Route::get('/posyandu/jadwal/tambah', [JadwalPosyanduController::class, 'create'])->name('admin.jadwalposyandu.tambah');
        Route::post('/posyandu/jadwal', [JadwalPosyanduController::class, 'store'])->name('admin.jadwalposyandu.store');
        Route::get('/posyandu/jadwal/{id}/edit', [JadwalPosyanduController::class, 'edit'])->name('admin.jadwalposyandu.edit');
        Route::put('/posyandu/jadwal/{id}', [JadwalPosyanduController::class, 'update'])->name('admin.jadwalposyandu.update');
        Route::delete('/posyandu/jadwal/{id}', [JadwalPosyanduController::class, 'destroy'])->name('admin.jadwalposyandu.destroy');

        // Unit Posyandu Routes
        Route::get('/posyandu/unit', [UnitPosyanduController::class, 'index'])->name('admin.unitposyandu');
        Route::get('/posyandu/unit/tambah', [UnitPosyanduController::class, 'create'])->name('admin.unitposyandu.tambah');
        Route::post('/posyandu/unit', [UnitPosyanduController::class, 'store'])->name('admin.unitposyandu.store');
        Route::get('/posyandu/unit/{id}/edit', [UnitPosyanduController::class, 'edit'])->name('admin.unitposyandu.edit');
        Route::put('/posyandu/unit/{id}', [UnitPosyanduController::class, 'update'])->name('admin.unitposyandu.update');
        Route::delete('/posyandu/unit/{id}', [UnitPosyanduController::class, 'destroy'])->name('admin.unitposyandu.destroy');

        // Data Penduduk Routes - Full CRUD
        Route::get('/penduduk/export', [PendudukController::class, 'exportExcel'])->name('admin.penduduk.export');
        Route::get('/penduduk/export-pdf', [PendudukController::class, 'exportPdf'])->name('admin.penduduk.export.pdf');
        Route::get('/penduduk', [PendudukController::class, 'index'])->name('admin.penduduk');
        Route::get('/penduduk/tambah', [PendudukController::class, 'create'])->name('admin.penduduk.tambah');
        Route::post('/penduduk', [PendudukController::class, 'store'])->name('admin.penduduk.store');
        Route::get('/penduduk/{id}/edit', [PendudukController::class, 'edit'])->name('admin.penduduk.edit');
        Route::put('/penduduk/{id}', [PendudukController::class, 'update'])->name('admin.penduduk.update');
        Route::delete('/penduduk/{id}', [PendudukController::class, 'destroy'])->name('admin.penduduk.destroy');
        Route::get('/penduduk/{no_kk}/detail', [PendudukController::class, 'detailKK'])->name('admin.penduduk.detail');
        Route::get('/umkm/export', [UmkmProductController::class, 'exportExcel'])->name('admin.umkm.export');
        Route::get('/umkm/export-pdf', [UmkmProductController::class, 'exportPdf'])->name('admin.umkm.export.pdf');
        Route::get('/umkm', [UmkmProductController::class, 'adminIndex'])->name('admin.umkm');
        Route::get('/umkm/{id}/detail', [UmkmProductController::class, 'adminShow'])->name('admin.umkm.detail');
        Route::put('/umkm/{id}/status', [UmkmProductController::class, 'adminUpdateStatus'])->name('admin.umkm.updateStatus');
        Route::delete('/umkm/{id}', [UmkmProductController::class, 'adminDestroy'])->name('admin.umkm.destroy');
        // Master Kategori Routes (CRUD)
        Route::get('/kategori', [KategoriController::class, 'index'])->name('admin.kategori');
        Route::get('/kategori/tambah', [KategoriController::class, 'create'])->name('admin.kategori.tambah');
        Route::post('/kategori', [KategoriController::class, 'store'])->name('admin.kategori.store');
        Route::get('/kategori/{id}/edit', [KategoriController::class, 'edit'])->name('admin.kategori.edit');
        Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('admin.kategori.update');
        Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('admin.kategori.destroy');

        // Berita Routes - Full CRUD
        Route::get('/berita', [BeritaController::class, 'index'])->name('admin.berita');
        Route::get('/berita/tambah', [BeritaController::class, 'create'])->name('admin.berita.tambah');
        Route::post('/berita', [BeritaController::class, 'store'])->name('admin.berita.store');
        Route::get('/berita/{id}/edit', [BeritaController::class, 'edit'])->name('admin.berita.edit');
        Route::put('/berita/{id}', [BeritaController::class, 'update'])->name('admin.berita.update');
        Route::delete('/berita/{id}', [BeritaController::class, 'destroy'])->name('admin.berita.destroy');

        // Galeri Routes - Full CRUD
        Route::get('/galeri', [GaleriController::class, 'index'])->name('admin.galeri');
        Route::get('/galeri/tambah', [GaleriController::class, 'create'])->name('admin.galeri.tambah');
        Route::post('/galeri', [GaleriController::class, 'store'])->name('admin.galeri.store');
        Route::get('/galeri/{id}/edit', [GaleriController::class, 'edit'])->name('admin.galeri.edit');
        Route::put('/galeri/{id}', [GaleriController::class, 'update'])->name('admin.galeri.update');
        Route::delete('/galeri/{id}', [GaleriController::class, 'destroy'])->name('admin.galeri.destroy');

        // Chatbot Routes
        Route::get('/chatbot/data', [App\Http\Controllers\ChatbotController::class, 'dataIndex'])->name('admin.chatbot.data');
        Route::get('/chatbot/input', [App\Http\Controllers\ChatbotController::class, 'inputCreate'])->name('admin.chatbot.input');
        Route::post('/chatbot/input', [App\Http\Controllers\ChatbotController::class, 'inputStore'])->name('admin.chatbot.store');
        Route::get('/chatbot/edit/{id}', [App\Http\Controllers\ChatbotController::class, 'inputEdit'])->name('admin.chatbot.edit');
        Route::put('/chatbot/edit/{id}', [App\Http\Controllers\ChatbotController::class, 'inputUpdate'])->name('admin.chatbot.update');
        Route::delete('/chatbot/{id}', [App\Http\Controllers\ChatbotController::class, 'destroy'])->name('admin.chatbot.destroy');
        Route::get('/chatbot/setting', [App\Http\Controllers\ChatbotController::class, 'settingIndex'])->name('admin.chatbot.setting');
        Route::post('/chatbot/setting', [App\Http\Controllers\ChatbotController::class, 'settingUpdate'])->name('admin.chatbot.setting.update');
    });
});
