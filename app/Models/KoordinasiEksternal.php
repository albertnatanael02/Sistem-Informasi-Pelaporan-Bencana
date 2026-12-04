<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KoordinasiEksternal extends Model
{
    protected $table = 'koordinasi_eksternal';
    protected $primaryKey = 'id_koordinasi';
    public $timestamps = false;

    protected $fillable = [
        'id_penanganan',
        'nama_instansi',
        'peran_bantuan',
        'tanggal_koordinasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_koordinasi' => 'date',
        ];
    }

    public function penanganan(): BelongsTo
    {
        return $this->belongsTo(Penanganan::class, 'id_penanganan', 'id_penanganan');
    }
}
