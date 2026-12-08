<?php

namespace Database\Seeders;

use App\Models\DesaWilayah;
use App\Models\Sekolah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        DB::disableQueryLog();

        // 1. PROVINSI
        $this->command->info('Mengimpor Provinsi...');
        $provRows = [];
        if (($h = fopen(database_path('seeders/provinces.csv'), 'r')) !== false) {
            while (($row = fgetcsv($h)) !== false) {
                if (count($row) < 2 || !is_numeric(trim($row[0]))) continue;
                $provRows[] = [
                    'id_provinsi'   => (int) trim($row[0]),
                    'nama_provinsi' => trim($row[1]),
                ];
            }
            fclose($h);
        }
        foreach (array_chunk($provRows, 500) as $chunk) {
            DB::table('provinsi')->upsert($chunk, ['id_provinsi'], ['nama_provinsi']);
        }

        // 2. KABUPATEN / KOTA
        $this->command->info('Mengimpor Kabupaten/Kota...');
        $kabRows = [];
        if (($h = fopen(database_path('seeders/regencies.csv'), 'r')) !== false) {
            while (($row = fgetcsv($h)) !== false) {
                if (count($row) < 3 || !is_numeric(trim($row[0]))) continue;
                $nama = trim($row[2]);
                $jenis = str_starts_with(strtoupper($nama), 'KOTA') ? 'Kota' : 'Kabupaten';
                $kabRows[] = [
                    'id_kabupaten_kota'   => (int) trim($row[0]),
                    'id_provinsi'         => (int) trim($row[1]),
                    'nama_kabupaten_kota' => $nama,
                    'jenis_wilayah'       => $jenis,
                ];
            }
            fclose($h);
        }
        foreach (array_chunk($kabRows, 500) as $chunk) {
            DB::table('kabupaten_kota')->upsert($chunk, ['id_kabupaten_kota'], ['id_provinsi', 'nama_kabupaten_kota', 'jenis_wilayah']);
        }

        // 3. KECAMATAN
        $this->command->info('Mengimpor Kecamatan...');
        $kecRows = [];
        if (($h = fopen(database_path('seeders/districts.csv'), 'r')) !== false) {
            while (($row = fgetcsv($h)) !== false) {
                if (count($row) < 3 || !is_numeric(trim($row[0]))) continue;
                $kecRows[] = [
                    'id_kecamatan'      => (int) trim($row[0]),
                    'id_kabupaten_kota' => (int) trim($row[1]),
                    'nama_kecamatan'    => trim($row[2]),
                ];
            }
            fclose($h);
        }
        foreach (array_chunk($kecRows, 1000) as $chunk) {
            DB::table('kecamatan')->upsert($chunk, ['id_kecamatan'], ['id_kabupaten_kota', 'nama_kecamatan']);
        }

        // 4. DESA / KELURAHAN (Streaming per 1000 baris agar hemat memori)
        $this->command->info('Mengimpor Desa/Kelurahan (mohon tunggu sebentar)...');
        $desaChunk = [];
        if (($h = fopen(database_path('seeders/villages.csv'), 'r')) !== false) {
            while (($row = fgetcsv($h)) !== false) {
                if (count($row) < 3 || !is_numeric(trim($row[0]))) continue;
                $desaChunk[] = [
                    'id_desa'      => (int) trim($row[0]),
                    'id_kecamatan' => (int) trim($row[1]),
                    'nama_desa'    => trim($row[2]),
                ];
                if (count($desaChunk) >= 1000) {
                    DB::table('desa_wilayah')->upsert($desaChunk, ['id_desa'], ['id_kecamatan', 'nama_desa']);
                    $desaChunk = [];
                }
            }
            if (!empty($desaChunk)) {
                DB::table('desa_wilayah')->upsert($desaChunk, ['id_desa'], ['id_kecamatan', 'nama_desa']);
            }
            fclose($h);
        }

        // 5. SEKOLAH (Diambil dari branch Testing, dicocokkan dengan desa hasil impor CSV)
        $desaSample = DesaWilayah::where('nama_desa', 'ILIKE', '%Citeureup%')->first()
            ?? DesaWilayah::first();

        if ($desaSample) {
            $sekolahList = [
                'SDN Lengkong 01',
                'SMPN 1 Dayeuhkolot',
                'SDN Cisalak 01',
                'SMPN 5 Kota Bandung',
            ];

            foreach ($sekolahList as $nama) {
                Sekolah::updateOrCreate(
                    [
                        'id_desa'      => $desaSample->id_desa,
                        'nama_sekolah' => $nama,
                    ],
                    ['alamat_sekolah' => 'Jl. Contoh No. 1, ' . $nama]
                );
            }
        }

        // 6. Sinkronkan auto-increment sequence PostgreSQL agar tambah manual tetap aman
        $tables = [
            ['provinsi', 'id_provinsi'],
            ['kabupaten_kota', 'id_kabupaten_kota'],
            ['kecamatan', 'id_kecamatan'],
            ['desa_wilayah', 'id_desa'],
            ['sekolah', 'id_sekolah'],
        ];
        foreach ($tables as [$table, $pk]) {
            DB::statement("SELECT setval(pg_get_serial_sequence('{$table}', '{$pk}'), COALESCE((SELECT MAX({$pk}) FROM {$table}), 1))");
        }

        $this->command->info('Selesai! Seluruh data wilayah dan sekolah berhasil masuk ke database.');
    }
}