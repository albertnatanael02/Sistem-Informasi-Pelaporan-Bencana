<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PengumumanController;
use App\Http\Controllers\Public\RiwayatKasusController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;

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

// Halaman Notifikasi Masyarakat
require __DIR__ . '/masyarakat/notifikasi.php';

// Halaman Profil Masyarakat
require __DIR__ . '/masyarakat/profil.php';

// Halaman Update Laporan Masyarakat
require __DIR__ . '/masyarakat/update-laporan.php';

    