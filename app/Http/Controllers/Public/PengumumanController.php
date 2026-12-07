<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\PengumumanService;

class PengumumanController extends Controller
{
    /**
     * Menampilkan pengumuman publik.
     *
     * Sumber data: laporan yang sudah disetujui dan sedang ditangani.
     */
    public function index(PengumumanService $pengumumanService)
    {
        $pengumuman = $pengumumanService->latest();

        return view('public.pengumuman.pengumuman', compact('pengumuman'));
    }
}
