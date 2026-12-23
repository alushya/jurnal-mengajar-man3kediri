<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodeAkademik extends Model
{
    protected $table = 'periode_akademik';

    protected $primaryKey = 'id_periode';

    public $timestamps = false;

    protected $fillable = [
        'tahun_ajaran',
        'semester',
        'tanggal_mulai',
        'tanggal_selesai',
        'status_periode',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function jurnalKelas()
    {
        return $this->hasMany(
            JurnalKelas::class,
            'id_periode',
            'id_periode'
        );
    }
}