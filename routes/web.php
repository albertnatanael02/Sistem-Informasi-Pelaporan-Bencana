<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PengumumanController;
use App\Http\Controllers\Public\RiwayatKasusController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\WilayahController;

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

// Halaman Laporan Masyarakat
require __DIR__ . '/masyarakat/laporan.php';

// Kelola Data Petugas & AJAX Wilayah
Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/petugas', [PetugasController::class, 'index'])->name('petugas.index');
    Route::post('/petugas', [PetugasController::class, 'store'])->name('petugas.store');
    Route::put('/petugas/{id}', [PetugasController::class, 'update'])->name('petugas.update');
    Route::patch('/petugas/{id}/status', [PetugasController::class, 'toggleStatus'])->name('petugas.status');
    Route::patch('/petugas/{id}/reset-password', [PetugasController::class, 'resetPassword'])->name('petugas.reset');
    Route::get('/ajax-wilayah', [PetugasController::class, 'ajaxWilayah'])->name('ajax.wilayah');
});

// Kelola Data Masyarakat (NIK)
Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('masyarakat.index');
    Route::post('/pengguna', [PenggunaController::class, 'store'])->name('masyarakat.store');
    Route::put('/pengguna/{id}', [PenggunaController::class, 'update'])->name('masyarakat.update');
    Route::patch('/pengguna/{id}/reset-password', [PenggunaController::class, 'resetPassword'])->name('masyarakat.reset');
});
    


// Kelola Data Wilayah Administratif
Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/wilayah', [WilayahController::class, 'index'])->name('wilayah.index');
    Route::post('/wilayah/provinsi', [WilayahController::class, 'storeProvinsi'])->name('wilayah.provinsi.store');
    Route::post('/wilayah/kabupaten', [WilayahController::class, 'storeKabupaten'])->name('wilayah.kabupaten.store');
    Route::post('/wilayah/kecamatan', [WilayahController::class, 'storeKecamatan'])->name('wilayah.kecamatan.store');
    Route::post('/wilayah/desa', [WilayahController::class, 'storeDesa'])->name('wilayah.desa.store');
});

use App\Http\Controllers\Admin\ProfileController;

Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});