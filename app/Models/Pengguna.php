<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';

    protected $primaryKey = 'id_pengguna';

    public $timestamps = false;

    protected $fillable = [
        'username',
        'password',
        'nama_pengguna',
        'role',
        'status_akun',
    ];

    protected $hidden = [
        'password',
    ];

    public function guru()
    {
        return $this->hasOne(Guru::class, 'id_pengguna', 'id_pengguna');
    }

    public function keputusanIzin()
    {
        return $this->hasMany(
            PengajuanIzin::class,
            'id_admin',
            'id_pengguna'
        );
    }

    public function catatanEvaluasi()
    {
        return $this->hasMany(
            CatatanEvaluasi::class,
            'id_admin',
            'id_pengguna'
        );
    }

    public function getAuthPassword()
    {
        return $this->password;
    }
}