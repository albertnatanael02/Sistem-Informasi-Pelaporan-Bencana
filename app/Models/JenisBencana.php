<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisBencana extends Model
{
    protected $table = 'jenis_bencana';

    protected $primaryKey = 'id_jenis_bencana';

    public $timestamps = false;

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'id_jenis_bencana', 'id_jenis_bencana');
    }
}
