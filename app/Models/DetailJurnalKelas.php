<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailJurnalKelas extends Model
{
    protected $table = 'detail_jurnal_kelas';
    protected $primaryKey = 'id_detail_jurnal';
    public $timestamps = false;

    protected $fillable = [
        'id_jurnal_kelas',
        'id_sesi',
        'id_jurnal_guru',
    ];

    public function jurnalKelas()
    {
        return $this->belongsTo(
            JurnalKelas::class,
            'id_jurnal_kelas',
            'id_jurnal_kelas'
        );
    }

    public function sesiKbm()
    {
        return $this->belongsTo(
            SesiKbm::class,
            'id_sesi',
            'id_sesi'
        );
    }

    public function jurnalGuru()
    {
        return $this->belongsTo(
            JurnalGuru::class,
            'id_jurnal_guru',
            'id_jurnal_guru'
        );
    }
}