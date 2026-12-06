<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;

class PenangananController extends Controller
{
    public function index()
    {
        return view('petugas.penanganan.penanganan');
    }
}