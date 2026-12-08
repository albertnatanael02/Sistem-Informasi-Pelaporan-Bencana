<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sekolah extends Model
{
    protected $table = 'sekolah';
    protected $primaryKey = 'id_sekolah';
    public $timestamps = false;

    protected $fillable = [
        'id_desa',
        'nama_sekolah',
        'alamat_sekolah',
    ];

    public function desa(): BelongsTo
    {
        return $this->belongsTo(DesaWilayah::class, 'id_desa', 'id_desa');
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'id_sekolah', 'id_sekolah');
    }
}
