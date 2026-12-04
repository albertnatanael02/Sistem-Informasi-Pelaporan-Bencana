<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerifikasiLaporan extends Model
{
    protected $table = 'verifikasi_laporan';
    protected $primaryKey = 'id_verifikasi';
    public $timestamps = false;

    protected $fillable = [
        'id_laporan',
        'id_petugas',
        'keputusan',
        'alasan_penolakan',
        'tanggal_verifikasi',
        'waktu_verifikasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_verifikasi' => 'date',
        ];
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class, 'id_laporan', 'id_laporan');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Petugas::class, 'id_petugas', 'id_petugas');
    }
}
