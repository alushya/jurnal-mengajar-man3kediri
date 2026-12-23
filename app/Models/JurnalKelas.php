<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JurnalKelas extends Model
{
    protected $table = 'jurnal_kelas';
    protected $primaryKey = 'id_jurnal_kelas';
    public $timestamps = false;

    protected $fillable = [
        'id_kelas',
        'id_periode',
        'tanggal',
        'waktu_pembentukan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'waktu_pembentukan' => 'datetime',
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

    public function periodeAkademik()
    {
        return $this->belongsTo(
            PeriodeAkademik::class,
            'id_periode',
            'id_periode'
        );
    }

    public function detailJurnal()
    {
        return $this->hasMany(
            DetailJurnalKelas::class,
            'id_jurnal_kelas',
            'id_jurnal_kelas'
        );
    }
}