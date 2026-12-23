<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesiKbm extends Model
{
    protected $table = 'sesi_kbm';

    protected $primaryKey = 'id_sesi';

    public $timestamps = false;

    protected $fillable = [
        'id_jadwal',
        'id_guru',
        'id_qr',
        'tanggal_kbm',
        'waktu_scan',
        'waktu_selesai',
        'status_kbm',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kbm' => 'date',
            'waktu_scan' => 'datetime',
            'waktu_selesai' => 'datetime',
        ];
    }

    public function jadwalPelajaran()
    {
        return $this->belongsTo(
            JadwalPelajaran::class,
            'id_jadwal',
            'id_jadwal'
        );
    }

    public function guru()
    {
        return $this->belongsTo(
            Guru::class,
            'id_guru',
            'id_guru'
        );
    }

    public function qrCode()
    {
        return $this->belongsTo(
            QrCodeKelas::class,
            'id_qr',
            'id_qr'
        );
    }

    public function presensiSiswa()
    {
        return $this->hasMany(
            PresensiSiswa::class,
            'id_sesi',
            'id_sesi'
        );
    }

    public function jurnalGuru()
    {
        return $this->hasOne(
            JurnalGuru::class,
            'id_sesi',
            'id_sesi'
        );
    }

    public function detailJurnalKelas()
    {
        return $this->hasOne(
            DetailJurnalKelas::class,
            'id_sesi',
            'id_sesi'
        );
    }
}