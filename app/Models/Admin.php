<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admin';

    protected $primaryKey = 'id_admin';

    public $timestamps = false;

    protected $fillable = [
        'nama_admin',
        'username',
        'password_hash',
    ];

    protected $hidden = [
        'password_hash',
    ];

    /**
     * Memberitahu Laravel bahwa password disimpan
     * pada kolom password_hash.
     */
    public function getAuthPassword(): string
    {
        return (string) $this->password_hash;
    }
}