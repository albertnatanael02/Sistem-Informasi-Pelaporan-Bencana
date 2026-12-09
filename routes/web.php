<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PengumumanController;
use App\Http\Controllers\Public\RiwayatKasusController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\WilayahController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\JenisBencanaController;
use App\Http\Controllers\Admin\SekolahController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\VerifikasiController;
use App\Http\Controllers\Petugas\PenangananController;
use App\Http\Controllers\Petugas\KoordinasiController;
use App\Http\Controllers\Petugas\PengumumanController as PetugasPengumumanController;
use App\Http\Controllers\Petugas\LaporanController;
use App\Http\Controllers\Petugas\NotifikasiController;

// Homepage publik.
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Halaman publik.
Route::get('/pengumuman', [PengumumanController::class, 'index'])
    ->name('pengumuman.index');

Route::get('/riwayat-kasus', [RiwayatKasusController::class, 'index'])
    ->name('riwayat.index');

Route::get('/riwayat-kasus/{id_laporan}', [RiwayatKasusController::class, 'show'])
    ->name('riwayat.detail');

// Login hanya untuk pengguna yang belum login.
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->middleware('guest.role')
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->middleware('guest.role')
    ->name('login.process');

// Registrasi hanya untuk pengguna yang belum login.
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
    ->middleware('guest.role')
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->middleware('guest.role')
    ->name('register.process');

// Logout.
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// Dashboard Admin
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->middleware('role:admin')
    ->name('admin.dashboard');

// Dashboard Petugas
Route::get('/petugas/dashboard', [PetugasDashboardController::class, 'index'])
    ->middleware('role:petugas')
    ->name('petugas.dashboard');

// Menu Petugas
Route::middleware('role:petugas')->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/verifikasi', [VerifikasiController::class, 'index'])
        ->name('verifikasi');
    Route::get('/verifikasi/{id}', [VerifikasiController::class, 'show'])
        ->name('verifikasi.detail');
    Route::post('/verifikasi/{id}/setujui', [VerifikasiController::class, 'setujui'])
        ->name('verifikasi.setujui');
    Route::post('/verifikasi/{id}/tolak', [VerifikasiController::class, 'tolak'])
        ->name('verifikasi.tolak');

    Route::get('/penanganan', [PenangananController::class, 'index'])
        ->name('penanganan');
    Route::post('/penanganan/{id}/update', [PenangananController::class, 'update'])
        ->name('penanganan.update');

    Route::get('/koordinasi', [KoordinasiController::class, 'index'])
        ->name('koordinasi');
    Route::post('/koordinasi', [KoordinasiController::class, 'store'])
        ->name('koordinasi.store');

    Route::get('/pengumuman', [PetugasPengumumanController::class, 'index'])
        ->name('pengumuman');
    Route::post('/pengumuman', [PetugasPengumumanController::class, 'store'])
        ->name('pengumuman.store');
    Route::post('/pengumuman/{id}/toggle', [PetugasPengumumanController::class, 'toggle'])
        ->name('pengumuman.toggle');

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])
        ->name('notifikasi');
});

// Halaman Masyarakat
require __DIR__ . '/masyarakat/laporan.php';
require __DIR__ . '/masyarakat/notifikasi.php';
require __DIR__ . '/masyarakat/profil.php';
require __DIR__ . '/masyarakat/update-laporan.php';

// Kelola Data Petugas & AJAX Wilayah
Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/petugas', [PetugasController::class, 'index'])->name('petugas.index');
    Route::post('/petugas', [PetugasController::class, 'store'])->name('petugas.store');
    Route::put('/petugas/{id}', [PetugasController::class, 'update'])->name('petugas.update');
    Route::patch('/petugas/{id}/status', [PetugasController::class, 'toggleStatus'])->name('petugas.status');
    Route::patch('/petugas/{id}/reset-password', [PetugasController::class, 'resetPassword'])->name('petugas.reset');
    Route::delete('/petugas/{id}', [PetugasController::class, 'destroy'])->name('petugas.destroy');
    Route::get('/ajax-wilayah', [PetugasController::class, 'ajaxWilayah'])->name('ajax.wilayah');
});

// Kelola Data Masyarakat (NIK)
Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('masyarakat.index');
    Route::post('/pengguna', [PenggunaController::class, 'store'])->name('masyarakat.store');
    Route::put('/pengguna/{id}', [PenggunaController::class, 'update'])->name('masyarakat.update');
    Route::patch('/pengguna/{id}/reset-password', [PenggunaController::class, 'resetPassword'])->name('masyarakat.reset');
    Route::delete('/pengguna/{id}', [PenggunaController::class, 'destroy'])->name('masyarakat.destroy');
});

// Kelola Data Wilayah Administratif
Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/wilayah', [WilayahController::class, 'index'])->name('wilayah.index');
    Route::post('/wilayah/provinsi', [WilayahController::class, 'storeProvinsi'])->name('wilayah.provinsi.store');
    Route::post('/wilayah/kabupaten', [WilayahController::class, 'storeKabupaten'])->name('wilayah.kabupaten.store');
    Route::post('/wilayah/kecamatan', [WilayahController::class, 'storeKecamatan'])->name('wilayah.kecamatan.store');
    Route::post('/wilayah/desa', [WilayahController::class, 'storeDesa'])->name('wilayah.desa.store');
});

// Update Profil Admin
Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Kelola Master Jenis Bencana
Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/jenis-bencana', [JenisBencanaController::class, 'index'])->name('jenis-bencana.index');
    Route::post('/jenis-bencana', [JenisBencanaController::class, 'store'])->name('jenis-bencana.store');
    Route::put('/jenis-bencana/{id}', [JenisBencanaController::class, 'update'])->name('jenis-bencana.update');
    Route::delete('/jenis-bencana/{id}', [JenisBencanaController::class, 'destroy'])->name('jenis-bencana.destroy');
});

// Kelola Master Data Sekolah & Import CSV
Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/sekolah', [SekolahController::class, 'index'])->name('sekolah.index');
    Route::post('/sekolah', [SekolahController::class, 'store'])->name('sekolah.store');
    Route::put('/sekolah/{id}', [SekolahController::class, 'update'])->name('sekolah.update');
    Route::delete('/sekolah/{id}', [SekolahController::class, 'destroy'])->name('sekolah.destroy');
    Route::get('/sekolah/template-csv', [SekolahController::class, 'downloadTemplate'])->name('sekolah.template');
    Route::post('/sekolah/import-csv', [SekolahController::class, 'importCsv'])->name('sekolah.import');
});