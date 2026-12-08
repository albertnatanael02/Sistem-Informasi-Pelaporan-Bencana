<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Menyelaraskan sequence primary key PostgreSQL dengan nilai id terbesar
     * pada tabel. Data yang diimpor dengan id manual (mis. data uji) dapat
     * membuat sequence tertinggal sehingga insert berikutnya gagal dengan
     * "duplicate key value violates unique constraint ..._pkey".
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        $sequences = DB::select("
            SELECT DISTINCT
                c.relname AS table_name,
                a.attname AS column_name,
                pg_get_serial_sequence(c.relname, a.attname) AS sequence_name
            FROM pg_class c
            JOIN pg_namespace n ON n.oid = c.relnamespace
            JOIN pg_index i ON i.indrelid = c.oid AND i.indisprimary
            JOIN pg_attribute a ON a.attrelid = c.oid AND a.attnum = ANY (i.indkey)
            WHERE c.relkind = 'r'
              AND n.nspname = 'public'
              AND pg_get_serial_sequence(c.relname, a.attname) IS NOT NULL
        ");

        // Tabel referensi wilayah memakai id kode wilayah yang diisi manual
        // dan bisa melebihi kapasitas sequence SERIAL (integer 32-bit), jadi
        // tidak perlu (dan tidak bisa) diselaraskan.
        $referenceTables = ['provinsi', 'kabupaten_kota', 'kecamatan', 'desa_wilayah'];

        foreach ($sequences as $sequence) {
            if (in_array($sequence->table_name, $referenceTables, true)) {
                continue;
            }
            $maxId = (int) DB::table($sequence->table_name)->max($sequence->column_name);

            if ($maxId < 1) {
                continue;
            }

            $lastValue = (int) (DB::selectOne(
                'SELECT last_value FROM ' . $sequence->sequence_name
            )->last_value ?? 0);

            // Hanya naikkan sequence; jangan pernah menurunkannya agar id
            // yang sudah terpakai tidak dipakai ulang.
            if ($lastValue >= $maxId) {
                continue;
            }

            DB::select(
                "SELECT setval('" . $sequence->sequence_name . "', ?, true)",
                [$maxId]
            );
        }
    }

    public function down(): void
    {
        // Tidak ada perubahan skema; penyelarasan sequence tidak dibatalkan.
    }
};
