<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PengumumanController;
use App\Http\Controllers\Public\RiwayatKasusController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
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

    Route::get('/penanganan', [PenangananController::class, 'index'])
        ->name('penanganan');

    Route::get('/koordinasi', [KoordinasiController::class, 'index'])
        ->name('koordinasi');

    Route::get('/pengumuman', [PetugasPengumumanController::class, 'index'])
        ->name('pengumuman');

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])
        ->name('notifikasi');

    Route::get('/verifikasi/{id}', [VerifikasiController::class, 'show'])
        ->name('verifikasi.detail');
    
    Route::post('/verifikasi/{id}/setujui', [VerifikasiController::class, 'setujui'])
    ->name('verifikasi.setujui');

    Route::post('/verifikasi/{id}/tolak', [VerifikasiController::class, 'tolak'])
        ->name('verifikasi.tolak');
    Route::post('/penanganan/{id}/update',[PenangananController::class, 'update'])
    ->name('penanganan.update');

    Route::get('/pengumuman', [PetugasPengumumanController::class, 'index'])
    ->name('pengumuman');

    Route::post('/pengumuman', [PetugasPengumumanController::class, 'store'])
        ->name('pengumuman.store');

    Route::post('/pengumuman/{id}/toggle', [PetugasPengumumanController::class, 'toggle'])
        ->name('pengumuman.toggle');

    Route::post('/koordinasi', [KoordinasiController::class, 'store'])
        ->name('koordinasi.store');
});