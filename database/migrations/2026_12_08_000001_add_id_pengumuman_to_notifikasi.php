<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Nonaktifkan transaksi agar kompatibel dengan Neon pooler
     * (menghindari SQLSTATE[25P02] pada DDL).
     */
    public $withinTransaction = false;

    /**
     * Hubungkan notifikasi masyarakat dengan pengumuman wilayah,
     * sehingga pengumuman desa dapat tampil sebagai notifikasi dan
     * status "sudah dibaca" tersimpan per warga.
     */
    public function up(): void
    {
        DB::statement(
            'ALTER TABLE notifikasi ADD COLUMN IF NOT EXISTS id_pengumuman INTEGER NULL'
        );

        $hasConstraint = DB::selectOne(
            "SELECT 1 FROM pg_constraint WHERE conname = 'fk_notif_pengumuman'"
        );

        if (!$hasConstraint) {
            DB::statement(
                'ALTER TABLE notifikasi
                 ADD CONSTRAINT fk_notif_pengumuman FOREIGN KEY (id_pengumuman)
                 REFERENCES pengumuman_wilayah(id_pengumuman)
                 ON UPDATE CASCADE ON DELETE CASCADE'
            );
        }

        // Satu warga hanya boleh punya satu notifikasi untuk satu pengumuman.
        DB::statement(
            'CREATE UNIQUE INDEX IF NOT EXISTS notifikasi_masyarakat_pengumuman_unique
             ON notifikasi (id_masyarakat, id_pengumuman)'
        );
    }

    public function down(): void
    {
        DB::statement(
            'DROP INDEX IF EXISTS notifikasi_masyarakat_pengumuman_unique'
        );
        DB::statement(
            'ALTER TABLE notifikasi DROP CONSTRAINT IF EXISTS fk_notif_pengumuman'
        );
        DB::statement(
            'ALTER TABLE notifikasi DROP COLUMN IF EXISTS id_pengumuman'
        );
    }
};
