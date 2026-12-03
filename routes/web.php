<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

// Auth routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    // Handle login logic here
    return redirect()->route('masyarakat.dashboard');
})->name('login.post');

Route::get('/logout', function () {
    session()->flush();
    return redirect('/');
})->name('logout');

require __DIR__ . '/masyarakat/web.php';
require __DIR__ . '/admin/web.php';
require __DIR__ . '/petugas/web.php';
