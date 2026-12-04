<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penanganan extends Model
{
    protected $table = 'penanganan';
    protected $primaryKey = 'id_penanganan';
    public $timestamps = false;

    protected $fillable = [
        'id_laporan',
        'id_petugas',
        'tindakan_penanganan',
        'tanggal_mulai',
        'waktu_mulai',
        'tanggal_selesai',
        'waktu_selesai',
        'status_penanganan',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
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

    public function koordinasiEksternal(): HasMany
    {
        return $this->hasMany(KoordinasiEksternal::class, 'id_penanganan', 'id_penanganan');
    }
}
