<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Masyarakat\LaporanController;
use App\Http\Controllers\WilayahController;

// Data wilayah untuk dropdown bertingkat (registrasi, profil, dan buat laporan).
// Dibuat publik karena halaman registrasi dapat diakses sebelum login.
Route::get('/wilayah/kabupaten/{provinsi}', [WilayahController::class, 'kabupaten'])->name('wilayah.kabupaten');
Route::get('/wilayah/kecamatan/{kabupaten}', [WilayahController::class, 'kecamatan'])->name('wilayah.kecamatan');
Route::get('/wilayah/desa/{kecamatan}', [WilayahController::class, 'desa'])->name('wilayah.desa');

Route::middleware(['auth:masyarakat'])->group(function () {
    // Rute untuk menampilkan form laporan
    Route::get('/laporan/buat', [LaporanController::class, 'buatLaporan'])->name('laporan.buat');

    // Rute untuk submit laporan (POST)
    Route::post('/laporan/submit', [LaporanController::class, 'submitLaporan'])->name('laporan.submit');

    // Rute UI Laporan Saya
    Route::get('/laporan/saya', [LaporanController::class, 'laporanSaya'])->name('laporan.saya');

    // Detail laporan milik akun yang sedang login
    Route::get('/laporan/saya/{id_laporan}', [LaporanController::class, 'detailLaporanSaya'])->name('laporan.saya.detail');
});
