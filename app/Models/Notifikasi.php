<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';
    protected $primaryKey = 'id_notifikasi';
    public $timestamps = false;

    protected $fillable = [
        'id_laporan',
        'id_pengumuman',
        'id_masyarakat',
        'id_petugas',
        'judul_notifikasi',
        'isi_notifikasi',
        'jenis_notifikasi',
        'status_dibaca',
        'tanggal_notifikasi',
        'waktu_kirim',
    ];

    protected function casts(): array
    {
        return [
            'status_dibaca' => 'boolean',
            'tanggal_notifikasi' => 'date',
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

    public function pengumumanWilayah(): BelongsTo
    {
        return $this->belongsTo(PengumumanWilayah::class, 'id_pengumuman', 'id_pengumuman');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Petugas::class, 'id_petugas', 'id_petugas');
    }
}
