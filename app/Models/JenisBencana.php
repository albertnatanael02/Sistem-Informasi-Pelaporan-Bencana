<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisBencana extends Model
{
    protected $table = 'jenis_bencana';
    protected $primaryKey = 'id_jenis_bencana';
    public $timestamps = false;

    protected $fillable = [
        'id_kategori',
        'nama_bencana',
        'jika_mbg',
    ];

    protected function casts(): array
    {
        return [
            'jika_mbg' => 'boolean',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriBencana::class, 'id_kategori', 'id_kategori');
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'id_jenis_bencana', 'id_jenis_bencana');
    }
}
