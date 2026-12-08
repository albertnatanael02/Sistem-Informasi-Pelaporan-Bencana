<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    /**
     * Menampilkan halaman notifikasi masyarakat.
     */
    public function index()
    {
        return view('masyarakat.notifikasi.notifikasi');
    }
}
