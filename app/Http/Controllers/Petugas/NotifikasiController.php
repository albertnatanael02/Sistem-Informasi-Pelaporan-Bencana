<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;

class NotifikasiController extends Controller
{
    public function index()
    {
        return view('petugas.notifikasi.notifikasi');
    }
}