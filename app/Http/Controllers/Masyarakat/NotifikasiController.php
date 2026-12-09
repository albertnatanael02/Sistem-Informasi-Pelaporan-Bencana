<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\Masyarakat;
use App\Models\Notifikasi;
use App\Models\PengumumanWilayah;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    /**
     * Menampilkan halaman notifikasi masyarakat.
     *
     * Notifikasi dibatasi hanya untuk:
     * - pembaruan status pada laporan milik warga yang sedang login, dan
     * - pengumuman aktif untuk desa domisili warga tersebut.
     */
    public function index()
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        // Pastikan pengumuman desa (termasuk yang sudah ada sebelumnya)
        // memiliki baris notifikasi untuk warga ini.
        $this->syncPengumumanDesa($masyarakat);

        $notifikasis = $this->queryUntukMasyarakat($masyarakat)
            ->orderByDesc('tanggal_notifikasi')
            ->orderByDesc('waktu_kirim')
            ->orderByDesc('id_notifikasi')
            ->get();

        $unreadCount = $notifikasis->where('status_dibaca', false)->count();

        return view(
            'masyarakat.notifikasi.notifikasi',
            compact('notifikasis', 'unreadCount', 'masyarakat')
        );
    }

    /**
     * Menandai satu notifikasi milik warga sebagai sudah dibaca.
     */
    public function markAsRead($id)
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        $notifikasi = $this->queryUntukMasyarakat($masyarakat)
            ->where('id_notifikasi', $id)
            ->first();

        if (!$notifikasi) {
            return response()->json([
                'message' => 'Notifikasi tidak ditemukan.',
            ], 404);
        }

        if (!$notifikasi->status_dibaca) {
            $notifikasi->status_dibaca = true;
            $notifikasi->save();
        }

        $unread = $this->queryUntukMasyarakat($masyarakat)
            ->where('status_dibaca', false)
            ->count();

        return response()->json([
            'ok' => true,
            'unread' => $unread,
        ]);
    }

    /**
     * Query dasar yang membatasi notifikasi sesuai kepemilikan laporan
     * dan desa domisili warga.
     */
    private function queryUntukMasyarakat(Masyarakat $masyarakat): Builder
    {
        return Notifikasi::query()
            ->where('id_masyarakat', $masyarakat->id_masyarakat)
            ->where(function (Builder $query) use ($masyarakat) {
                // Pembaruan status hanya untuk laporan milik warga ini.
                $query->where(function (Builder $sub) use ($masyarakat) {
                    $sub->whereNotNull('id_laporan')
                        ->whereHas('laporan', function (Builder $laporan) use ($masyarakat) {
                            $laporan->where('id_masyarakat', $masyarakat->id_masyarakat);
                        });
                });

                // Pengumuman hanya dari desa domisili warga dan masih aktif.
                if ($masyarakat->id_desa) {
                    $query->orWhere(function (Builder $sub) use ($masyarakat) {
                        $sub->whereNotNull('id_pengumuman')
                            ->whereHas('pengumumanWilayah', function (Builder $pengumuman) use ($masyarakat) {
                                $pengumuman->where('id_desa_wilayah', $masyarakat->id_desa)
                                    ->where('status_aktif', true);
                            });
                    });
                }
            });
    }

    /**
     * Buat notifikasi untuk pengumuman aktif di desa domisili warga.
     * firstOrCreate + unique index membuat proses ini idempoten.
     */
    private function syncPengumumanDesa(Masyarakat $masyarakat): void
    {
        if (!$masyarakat->id_desa) {
            return;
        }

        $pengumuman = PengumumanWilayah::query()
            ->where('id_desa_wilayah', $masyarakat->id_desa)
            ->where('status_aktif', true)
            ->get();

        foreach ($pengumuman as $item) {
            Notifikasi::firstOrCreate(
                [
                    'id_masyarakat' => $masyarakat->id_masyarakat,
                    'id_pengumuman' => $item->id_pengumuman,
                ],
                [
                    'id_laporan' => $item->id_laporan,
                    'id_petugas' => $item->id_petugas,
                    'judul_notifikasi' => $item->judul_pengumuman,
                    'isi_notifikasi' => $item->isi_pengumuman,
                    'jenis_notifikasi' => 'Pengumuman',
                    'status_dibaca' => false,
                    'tanggal_notifikasi' => $item->tanggal_terbit,
                    'waktu_kirim' => $item->waktu_terbit,
                ]
            );
        }
    }
}
