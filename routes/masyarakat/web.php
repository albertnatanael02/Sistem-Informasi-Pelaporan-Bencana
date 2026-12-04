<?php

use App\Http\Controllers\Masyarakat\MasyarakatController;
use Illuminate\Support\Facades\Route;

Route::prefix('masyarakat')->group(function () {
    Route::get('/registrasi', [MasyarakatController::class, 'registrasi'])->name('masyarakat.registrasi');

    Route::middleware('role:masyarakat')->group(function () {
        Route::get('/dashboard', [MasyarakatController::class, 'dashboard'])->name('masyarakat.dashboard');
        Route::get('/laporan', [MasyarakatController::class, 'laporan'])->name('masyarakat.laporan');
        Route::match(['get', 'post'], '/buat-laporan', [MasyarakatController::class, 'buatLaporan'])->name('masyarakat.buat-laporan');
        Route::match(['get', 'post'], '/cek-status', [MasyarakatController::class, 'cekStatus'])->name('masyarakat.cek-status');
        Route::get('/detail-laporan', [MasyarakatController::class, 'detailLaporan'])->name('masyarakat.detail-laporan');
        Route::match(['get', 'post'], '/tambah-update', [MasyarakatController::class, 'tambahUpdate'])->name('masyarakat.tambah-update');
        Route::match(['get', 'post'], '/profil', [MasyarakatController::class, 'profil'])->name('masyarakat.profil');
        Route::post('/profil/update', [MasyarakatController::class, 'updateProfil'])->name('masyarakat.profil.update');
        Route::get('/notifikasi', [MasyarakatController::class, 'notifikasi'])->name('masyarakat.notifikasi');
    });
});
