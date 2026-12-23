<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalPelajaran extends Model
{
    protected $table = 'jadwal_pelajaran';

    protected $primaryKey = 'id_jadwal';

    public $timestamps = false;

    protected $fillable = [
        'id_guru',
        'id_kelas',
        'id_mapel',
        'id_periode',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'jam_ke',
    ];

    public function guru()
    {
        return $this->belongsTo(
            Guru::class,
            'id_guru',
            'id_guru'
        );
    }

    public function kelas()
    {
        return $this->belongsTo(
            Kelas::class,
            'id_kelas',
            'id_kelas'
        );
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(
            MataPelajaran::class,
            'id_mapel',
            'id_mapel'
        );
    }

    public function periodeAkademik()
    {
        return $this->belongsTo(
            PeriodeAkademik::class,
            'id_periode',
            'id_periode'
        );
    }

    public function sesiKbm()
    {
        return $this->hasMany(
            SesiKbm::class,
            'id_jadwal',
            'id_jadwal'
        );
    }

    public function pengajuanIzin()
    {
        return $this->hasMany(
            PengajuanIzin::class,
            'id_jadwal',
            'id_jadwal'
        );
    }
}