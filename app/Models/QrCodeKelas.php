<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrCodeKelas extends Model
{
    protected $table = 'qr_code_kelas';

    protected $primaryKey = 'id_qr';

    public $timestamps = false;

    protected $fillable = [
        'id_kelas',
        'kode_qr',
        'tanggal_dibuat',
        'status_qr',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_dibuat' => 'datetime',
        ];
    }

    public function kelas()
    {
        return $this->belongsTo(
            Kelas::class,
            'id_kelas',
            'id_kelas'
        );
    }

    public function sesiKbm()
    {
        return $this->hasMany(
            SesiKbm::class,
            'id_qr',
            'id_qr'
        );
    }
}