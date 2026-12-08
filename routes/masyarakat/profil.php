<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Masyarakat\ProfilController;

Route::middleware(['auth:masyarakat'])->group(function () {
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil/update', [ProfilController::class, 'update'])->name('profil.update');
});
