<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $primaryKey = 'id_kelas';

    public $timestamps = false;

    protected $fillable = [
        'id_wali_kelas',
        'nama_kelas',
        'tingkat',
        'ruang_kelas',
        'status_kelas',
    ];

    public function waliKelas()
    {
        return $this->belongsTo(
            Guru::class,
            'id_wali_kelas',
            'id_guru'
        );
    }

    public function siswa()
    {
        return $this->hasMany(
            Siswa::class,
            'id_kelas',
            'id_kelas'
        );
    }

    public function jadwalPelajaran()
    {
        return $this->hasMany(
            JadwalPelajaran::class,
            'id_kelas',
            'id_kelas'
        );
    }

    public function qrCode()
    {
        return $this->hasMany(
            QrCodeKelas::class,
            'id_kelas',
            'id_kelas'
        );
    }

    public function jurnalKelas()
    {
        return $this->hasMany(
            JurnalKelas::class,
            'id_kelas',
            'id_kelas'
        );
    }
}