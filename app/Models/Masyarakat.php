<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Masyarakat extends Model
{
    protected $table = 'masyarakat';
    protected $primaryKey = 'id_masyarakat';
    public $timestamps = false;

    protected $fillable = [
        'id_desa',
        'nik',
        'nama_masyarakat',
        'no_hp',
        'username',
        'password_hash',
    ];

    public function desa(): BelongsTo
    {
        return $this->belongsTo(DesaWilayah::class, 'id_desa', 'id_desa');
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'id_masyarakat', 'id_masyarakat');
    }

    public function updateLaporan(): HasMany
    {
        return $this->hasMany(UpdateLaporan::class, 'id_masyarakat', 'id_masyarakat');
    }

    public function riwayatStatusLaporan(): HasMany
    {
        return $this->hasMany(RiwayatStatusLaporan::class, 'id_masyarakat', 'id_masyarakat');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'id_masyarakat', 'id_masyarakat');
    }
}
