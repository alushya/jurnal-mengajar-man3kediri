<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $primaryKey = 'id_siswa';

    public $timestamps = false;

    protected $fillable = [
        'id_kelas',
        'NIS',
        'nomor_absen',
        'nama_siswa',
        'jenis_kelamin',
        'status_siswa',
    ];

    public function kelas()
    {
        return $this->belongsTo(
            Kelas::class,
            'id_kelas',
            'id_kelas'
        );
    }

    public function presensiSiswa()
    {
        return $this->hasMany(
            PresensiSiswa::class,
            'id_siswa',
            'id_siswa'
        );
    }
}