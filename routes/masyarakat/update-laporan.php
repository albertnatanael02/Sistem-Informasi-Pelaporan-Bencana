<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Masyarakat\UpdateLaporanController;

Route::middleware(['auth:masyarakat'])->group(function () {
    // Tampilkan form update laporan
    Route::get('/laporan/update/{id_laporan}', [UpdateLaporanController::class, 'show'])->name('laporan.update.show');
    
    // Proses update laporan
    Route::put('/laporan/update/{id_laporan}', [UpdateLaporanController::class, 'update'])->name('laporan.update');
});
