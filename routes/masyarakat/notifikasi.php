<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Masyarakat\NotifikasiController;

Route::middleware(['auth:masyarakat'])->group(function () {
    // Rute untuk menampilkan halaman notifikasi masyarakat
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');

    // Tandai satu notifikasi sebagai sudah dibaca
    Route::post('/notifikasi/{id}/baca', [NotifikasiController::class, 'markAsRead'])->name('notifikasi.baca');
});
