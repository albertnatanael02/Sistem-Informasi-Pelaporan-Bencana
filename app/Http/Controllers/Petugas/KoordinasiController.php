<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;

class KoordinasiController extends Controller
{
    public function index()
    {
        return view('petugas.koordinasi.koordinasi');
    }
}