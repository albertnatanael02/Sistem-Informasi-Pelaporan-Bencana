<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Masyarakat\LaporanController;

// Rute untuk menampilkan form laporan
Route::get('/laporan/buat', [LaporanController::class, 'buatLaporan'])->name('laporan.buat');

// Rute untuk submit laporan (POST)
Route::post('/laporan/submit', [LaporanController::class, 'submitLaporan'])->name('laporan.submit');