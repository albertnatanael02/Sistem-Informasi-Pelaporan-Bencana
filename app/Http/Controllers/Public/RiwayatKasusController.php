<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\RiwayatKasusService;

class RiwayatKasusController extends Controller
{
    public function index(RiwayatKasusService $riwayatKasusService)
    {
        $riwayat = $riwayatKasusService->latest();

        return view('public.riwayat_kasus.riwayat-kasus', compact('riwayat'));
    }
}
