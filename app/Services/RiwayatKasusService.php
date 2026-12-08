<?php

namespace App\Services;

use App\Models\Laporan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class RiwayatKasusService
{
    /**
     * Ambil laporan warga yang sedang ditangani atau sudah selesai,
     * diurutkan dari yang terbaru.
     */
    public function latest(): Collection
    {
        return Laporan::with(['jenisBencana', 'desa', 'sekolah'])
            ->where('status_verifikasi', 'Disetujui')
            ->whereIn('status_penanganan', ['Sedang Ditangani', 'Selesai'])
            ->orderByDesc('tanggal_laporan')
            ->orderByDesc('waktu_laporan')
            ->get()
            ->map(fn (Laporan $item) => $this->present($item))
            ->values();
    }

    /**
     * Ubah satu laporan menjadi baris tabel riwayat kasus.
     */
    public function present(Laporan $item): array
    {
        return [
            'id' => $item->id_laporan,
            'waktu' => $this->formatWaktu($item),
            'jenis' => $item->jenisBencana?->nama_bencana ?? 'Lainnya',
            'lokasi' => $this->formatLokasi($item),
            'status' => $item->status_penanganan,
            'detailUrl' => route('riwayat.detail', $item->id_laporan),
        ];
    }

    /**
     * Format waktu laporan: "01 Des 2026<br>07:15 WIB".
     */
    private function formatWaktu(Laporan $item): string
    {
        $tanggal = $item->tanggal_laporan ?? $item->tanggal_kejadian;
        $waktu = $item->waktu_laporan ?? $item->waktu_kejadian;

        try {
            $date = Carbon::parse($tanggal);
        } catch (\Throwable) {
            return '';
        }

        $jam = $waktu ? substr((string) $waktu, 0, 5) : '00:00';

        return $date->locale('id')->translatedFormat('d M Y') . '<br>' . $jam . ' WIB';
    }

    /**
     * Gabungkan alamat lokasi dengan nama desa bila alamat kosong.
     */
    private function formatLokasi(Laporan $item): string
    {
        $lokasi = trim((string) $item->alamat_lokasi);

        if ($lokasi === '') {
            $lokasi = $item->desa?->nama_desa ?? '-';
        }

        return $lokasi;
    }
}
