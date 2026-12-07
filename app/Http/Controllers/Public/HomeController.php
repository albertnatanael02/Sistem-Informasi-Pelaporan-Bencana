<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\PengumumanService;

class HomeController extends Controller
{
    public function index(PengumumanService $pengumumanService)
    {
        // Tampilkan 2 pengumuman terbaru di sidebar beranda.
        $pengumuman = $pengumumanService->latest(2);

        return view('public.homepage', compact('pengumuman'));
    }
}
