<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notifikasi;

class NotifikasiController extends Controller
{
    /**
     * Menampilkan halaman notifikasi masyarakat.
     */
    public function index()
    {
        $masyarakat = Auth::guard('masyarakat')->user();
        
        $notifikasis = Notifikasi::where('id_masyarakat', $masyarakat->id_masyarakat)
            ->orderBy('tanggal_notifikasi', 'desc')
            ->orderBy('waktu_kirim', 'desc')
            ->get();

        $unreadCount = $notifikasis->where('status_dibaca', false)->count();

        return view('masyarakat.notifikasi.notifikasi', compact('notifikasis', 'unreadCount'));
    }
}
