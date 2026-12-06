<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;

class VerifikasiController extends Controller
{
    public function index()
    {
        return view('petugas.verifikasi.verifikasi');
    }
}