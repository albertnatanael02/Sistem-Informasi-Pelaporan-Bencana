<?php

use Illuminate\Support\Facades\Route;

Route::prefix('masyarakat')->group(function() {
    Route::get('/dashboard', function () {
        return view('masyarakat.dashboard');
    })->name('masyarakat.dashboard');
    Route::get('/laporan', function () {
        return view('masyarakat.laporan');
    })->name('masyarakat.laporan');
    Route::get('/buat-laporan', function () {
        return view('masyarakat.buat-laporan');
    })->name('masyarakat.buat-laporan');
    Route::get('/cek-status', function () {
        return view('masyarakat.cek-status');
    })->name('masyarakat.cek-status');
    Route::get('/detail-laporan', function () {
        return view('masyarakat.detail-laporan');
    })->name('masyarakat.detail-laporan');
    Route::get('/notifikasi', function () {
        return view('masyarakat.notifikasi');
    })->name('masyarakat.notifikasi');
    Route::get('/profil', function () {
        return view('masyarakat.profil');
    })->name('masyarakat.profil');
    Route::get('/registrasi', function () {
        return view('masyarakat.registrasi');
    })->name('masyarakat.registrasi');
    Route::get('/tambah-update', function () {
        return view('masyarakat.tambah-update');
    })->name('masyarakat.tambah-update');
});