<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriBencana extends Model
{
    protected $table = 'kategori_bencana';
    protected $primaryKey = 'id_kategori';
    public $timestamps = false;

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    public function jenisBencana(): HasMany
    {
        return $this->hasMany(JenisBencana::class, 'id_kategori', 'id_kategori');
    }
}
