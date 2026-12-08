<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Petugas;
use App\Models\Masyarakat;
use App\Models\DesaWilayah;

class DashboardController extends Controller
{
    public function index()
    {
        $total_petugas = Petugas::count();
        $total_user    = Masyarakat::count();
        $total_wilayah = DesaWilayah::count();

        return view('admin.dashboard', compact('total_petugas', 'total_user', 'total_wilayah'));
    }
}