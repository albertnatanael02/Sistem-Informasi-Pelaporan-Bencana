<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengumumanWilayah extends Model
{
    protected $table = 'pengumuman_wilayah';
    protected $primaryKey = 'id_pengumuman';
    public $timestamps = false;

    protected $fillable = [
        'id_desa_wilayah',
        'id_laporan',
        'id_petugas',
        'judul_pengumuman',
        'isi_pengumuman',
        'tanggal_terbit',
        'waktu_terbit',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'date',
            'status_aktif' => 'boolean',
        ];
    }

    public function desaWilayah(): BelongsTo
    {
        return $this->belongsTo(DesaWilayah::class, 'id_desa_wilayah', 'id_desa');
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
