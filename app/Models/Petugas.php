<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Petugas extends Model
{
    protected $table = 'petugas';
    protected $primaryKey = 'id_petugas';
    public $timestamps = false;

    protected $fillable = [
        'id_desa',
        'nama_petugas',
        'username',
        'password_hash',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
        ];
    }

    public function desa(): BelongsTo
    {
        return $this->belongsTo(DesaWilayah::class, 'id_desa', 'id_desa');
    }

    public function verifikasiLaporan(): HasMany
    {
        return $this->hasMany(VerifikasiLaporan::class, 'id_petugas', 'id_petugas');
    }

    public function penanganan(): HasMany
    {
        return $this->hasMany(Penanganan::class, 'id_petugas', 'id_petugas');
    }

    public function riwayatStatusLaporan(): HasMany
    {
        return $this->hasMany(RiwayatStatusLaporan::class, 'id_petugas', 'id_petugas');
    }

    public function pengumumanWilayah(): HasMany
    {
        return $this->hasMany(PengumumanWilayah::class, 'id_petugas', 'id_petugas');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'id_petugas', 'id_petugas');
    }
}
