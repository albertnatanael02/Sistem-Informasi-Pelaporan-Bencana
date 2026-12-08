<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UpdateLaporan extends Model
{
    protected $table = 'update_laporan';
    protected $primaryKey = 'id_update';
    public $timestamps = false;

    protected $fillable = [
        'id_laporan',
        'id_masyarakat',
        'deskripsi_update',
        'foto_update',
        'tanggal_update',
        'waktu_update',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_update' => 'date',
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
}
