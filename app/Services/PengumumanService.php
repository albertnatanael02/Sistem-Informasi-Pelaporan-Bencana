<?php

namespace App\Services;

use App\Models\Laporan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class PengumumanService
{
    /**
     * Ambil pengumuman publik dari laporan yang sudah disetujui
     * dan sedang ditangani, diurutkan dari yang terbaru.
     */
    public function latest(?int $limit = null): Collection
    {
        $query = Laporan::with(['jenisBencana', 'desa', 'sekolah'])
            ->where('status_verifikasi', 'Disetujui')
            ->where('status_penanganan', 'Sedang Ditangani')
            ->orderByDesc('tanggal_laporan')
            ->orderByDesc('waktu_laporan');

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get()
            ->map(fn (Laporan $item) => $this->present($item))
            ->values();
    }

    /**
     * Ubah satu laporan menjadi bentuk data pengumuman untuk tampilan.
     */
    public function present(Laporan $item): array
    {
        $jenis = $item->jenisBencana?->nama_bencana ?? 'Lainnya';

        return [
            'id' => $item->id_laporan,
            'tag' => $this->tagClass($jenis),
            'tagText' => $jenis,
            'waktu' => $this->formatWaktu($item),
            'judul' => $item->judul_laporan,
            'deskripsi' => $item->deskripsi,
            'lokasi' => $this->formatLokasi($item),
        ];
    }

    /**
     * Warna tag pengumuman berdasarkan jenis bencana.
     */
    public function tagClass(string $jenis): string
    {
        return match (strtolower($jenis)) {
            'banjir' => 'tag--blue',
            'tanah longsor', 'angin puting beliung', 'wabah penyakit', 'konflik sosial' => 'tag--amber',
            'gempa bumi', 'keracunan mbg', 'kebakaran' => 'tag--red',
            default => 'tag--blue',
        };
    }

    /**
     * Format waktu laporan menjadi teks siap tampil.
     */
    public function formatWaktu(Laporan $item): string
    {
        $tanggal = $item->tanggal_laporan ?? $item->tanggal_kejadian;
        $waktu = $item->waktu_laporan ?? $item->waktu_kejadian;

        try {
            $date = Carbon::parse($tanggal);
        } catch (\Throwable) {
            return '';
        }

        $jam = $waktu ? substr((string) $waktu, 0, 5) : '00:00';

        return $date->locale('id')->translatedFormat('d M Y') . ' • ' . $jam . ' WIB';
    }

    /**
     * Gabungkan alamat lokasi dengan nama sekolah (bila belum tercantum).
     */
    public function formatLokasi(Laporan $item): string
    {
        $lokasi = (string) $item->alamat_lokasi;
        $namaSekolah = $item->sekolah?->nama_sekolah;

        if ($namaSekolah && !str_contains($lokasi, $namaSekolah)) {
            $lokasi .= ' (' . $namaSekolah . ')';
        }

        return $lokasi;
    }
}
