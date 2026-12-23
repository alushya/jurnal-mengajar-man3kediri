<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanIzin extends Model
{
    protected $table = 'pengajuan_izin';
    protected $primaryKey = 'id_izin';
    public $timestamps = false;

    protected $fillable = [
        'id_guru',
        'id_jadwal',
        'id_admin',
        'tanggal_pelaksanaan',
        'alasan',
        'dokumen_pendukung',
        'informasi_tugas',
        'status_izin',
        'waktu_pengajuan',
        'waktu_keputusan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pelaksanaan' => 'date',
            'waktu_pengajuan' => 'datetime',
            'waktu_keputusan' => 'datetime',
        ];
    }

    public function guru()
    {
        return $this->belongsTo(
            Guru::class,
            'id_guru',
            'id_guru'
        );
    }

    public function jadwalPelajaran()
    {
        return $this->belongsTo(
            JadwalPelajaran::class,
            'id_jadwal',
            'id_jadwal'
        );
    }

    public function admin()
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_admin',
            'id_pengguna'
        );
    }
}