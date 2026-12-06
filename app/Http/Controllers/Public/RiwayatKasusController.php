<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RiwayatKasusController extends Controller
{
    public function index()
    {
        return view('public.riwayat_kasus.riwayat-kasus');
    }
}
