<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JenisBencana;
use App\Models\KategoriBencana;

class JenisBencanaSeeder extends Seeder
{
    /**
     * Seed master kategori & jenis bencana.
     * Idempotent: aman dijalankan berulang.
     */
    public function run(): void
    {
        $kategoriAlam = KategoriBencana::updateOrCreate(
            ['nama_kategori' => 'Bencana Alam'],
            ['deskripsi' => 'Bencana alam seperti banjir, longsor, gempa']
        );

        $kategoriKesehatan = KategoriBencana::updateOrCreate(
            ['nama_kategori' => 'Kesehatan'],
            ['deskripsi' => 'Kasus kesehatan seperti keracunan MBG, wabah penyakit']
        );

        $kategoriSosial = KategoriBencana::updateOrCreate(
            ['nama_kategori' => 'Sosial & Lainnya'],
            ['deskripsi' => 'Kejadian sosial dan darurat lainnya']
        );

        $data = [
            ['id_kategori' => $kategoriAlam->id_kategori,      'nama_bencana' => 'Banjir',                 'jika_mbg' => false],
            ['id_kategori' => $kategoriAlam->id_kategori,      'nama_bencana' => 'Tanah Longsor',          'jika_mbg' => false],
            ['id_kategori' => $kategoriAlam->id_kategori,      'nama_bencana' => 'Gempa Bumi',             'jika_mbg' => false],
            ['id_kategori' => $kategoriAlam->id_kategori,      'nama_bencana' => 'Angin Puting Beliung',   'jika_mbg' => false],
            ['id_kategori' => $kategoriKesehatan->id_kategori, 'nama_bencana' => 'Keracunan MBG',          'jika_mbg' => true],
            ['id_kategori' => $kategoriKesehatan->id_kategori, 'nama_bencana' => 'Kebakaran',              'jika_mbg' => false],
            ['id_kategori' => $kategoriKesehatan->id_kategori, 'nama_bencana' => 'Wabah Penyakit',         'jika_mbg' => false],
            ['id_kategori' => $kategoriSosial->id_kategori,    'nama_bencana' => 'Konflik Sosial',         'jika_mbg' => false],
        ];

        foreach ($data as $item) {
            JenisBencana::updateOrCreate(
                ['nama_bencana' => $item['nama_bencana']],
                ['id_kategori' => $item['id_kategori'], 'jika_mbg' => $item['jika_mbg']]
            );
        }
    }
}
