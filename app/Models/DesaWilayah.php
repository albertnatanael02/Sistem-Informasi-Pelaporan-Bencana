<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DesaWilayah extends Model
{
    protected $table = 'desa_wilayah';
    protected $primaryKey = 'id_desa';
    public $timestamps = false;

    protected $fillable = [
        'id_kecamatan',
        'nama_desa',
    ];

    public function kecamatan(): BelongsTo
    {
        return $this->belongsTo(Kecamatan::class, 'id_kecamatan', 'id_kecamatan');
    }
    
    public function petugas(): HasMany
    {
        return $this->hasMany(Petugas::class, 'id_desa', 'id_desa');
    }

    public function masyarakat(): HasMany
    {
        return $this->hasMany(Masyarakat::class, 'id_desa', 'id_desa');
    }

    public function sekolah(): HasMany
    {
        return $this->hasMany(Sekolah::class, 'id_desa', 'id_desa');
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'id_desa', 'id_desa');
    }

    public function pengumumanWilayah(): HasMany
    {
        return $this->hasMany(PengumumanWilayah::class, 'id_desa_wilayah', 'id_desa');
    }
}
