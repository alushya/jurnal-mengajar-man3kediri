<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';

    protected $primaryKey = 'id_guru';

    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'nip',
        'nama_guru',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }


    public function kelasWali()
    {
        return $this->hasMany(
            Kelas::class,
            'id_wali_kelas',
            'id_guru'
        );
    }

    public function jadwalPelajaran()
    {
        return $this->hasMany(
            JadwalPelajaran::class,
            'id_guru',
            'id_guru'
        );
    }

    public function sesiKbm()
    {
        return $this->hasMany(
            SesiKbm::class,
            'id_guru',
            'id_guru'
        );
    }

    public function pengajuanIzin()
    {
        return $this->hasMany(
            PengajuanIzin::class,
            'id_guru',
            'id_guru'
        );
    }
}
