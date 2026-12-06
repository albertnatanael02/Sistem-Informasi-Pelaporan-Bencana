<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;

class PengumumanController extends Controller
{
    public function index()
    {
        return view('petugas.pengumuman.pengumuman');
    }
}