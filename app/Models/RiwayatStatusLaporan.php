<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStatusLaporan extends Model
{
    protected $table = 'riwayat_status_laporan';
    protected $primaryKey = 'id_riwayat';
    public $timestamps = false;

    protected $fillable = [
        'id_laporan',
        'id_masyarakat',
        'id_petugas',
        'status_lama',
        'status_baru',
        'keterangan',
        'tanggal_perubahan',
        'waktu_perubahan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_perubahan' => 'date',
        ];
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class, 'id_laporan', 'id_laporan');
    }

    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(Masyarakat::class, 'id_masyarakat', 'id_masyarakat');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Petugas::class, 'id_petugas', 'id_petugas');
    }
}
