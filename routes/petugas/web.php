<?php

use App\Http\Controllers\Petugas\PetugasController;
use Illuminate\Support\Facades\Route;

Route::prefix('petugas')->group(function () {
    Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('petugas.dashboard')->middleware('role:petugas');
});
