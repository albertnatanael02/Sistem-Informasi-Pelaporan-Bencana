<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Masyarakat\NotifikasiController;

// Rute untuk menampilkan halaman notifikasi masyarakat
Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');