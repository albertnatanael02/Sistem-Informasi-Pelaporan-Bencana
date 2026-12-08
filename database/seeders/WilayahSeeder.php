<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Provinsi;
use App\Models\KabupatenKota;
use App\Models\Kecamatan;
use App\Models\DesaWilayah;
use App\Models\Sekolah;

class WilayahSeeder extends Seeder
{
    /**
     * Seed master wilayah (provinsi -> kabupaten/kota -> kecamatan -> desa)
     * dan sekolah. Idempotent: aman dijalankan berulang.
     */
    public function run(): void
    {
        $provinsi = Provinsi::updateOrCreate(
            ['nama_provinsi' => 'Jawa Barat'],
            []
        );

        $kabupaten = KabupatenKota::updateOrCreate(
            [
                'id_provinsi' => $provinsi->id_provinsi,
                'nama_kabupaten_kota' => 'Bandung',
            ],
            ['jenis_wilayah' => 'Kabupaten']
        );

        $kecamatan = Kecamatan::updateOrCreate(
            [
                'id_kabupaten_kota' => $kabupaten->id_kabupaten_kota,
                'nama_kecamatan' => 'Bojongsoang',
            ],
            []
        );

        $desa = DesaWilayah::updateOrCreate(
            [
                'id_kecamatan' => $kecamatan->id_kecamatan,
                'nama_desa' => 'Citeureup',
            ],
            []
        );

        $sekolahList = [
            'SDN Lengkong 01',
            'SMPN 1 Dayeuhkolot',
            'SDN Cisalak 01',
            'SMPN 5 Kota Bandung',
        ];

        foreach ($sekolahList as $nama) {
            Sekolah::updateOrCreate(
                [
                    'id_desa' => $desa->id_desa,
                    'nama_sekolah' => $nama,
                ],
                ['alamat_sekolah' => 'Jl. Contoh No. 1, ' . $nama]
            );
        }
    }
}
