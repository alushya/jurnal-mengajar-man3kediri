<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JurnalGuru extends Model
{
    protected $table = 'jurnal_guru';

    protected $primaryKey = 'id_jurnal_guru';

    public $timestamps = false;

    protected $fillable = [
        'id_sesi',
        'materi_pokok',
        'kegiatan_pembelajaran',
        'id_asesmen',
        'refleksi_guru',
        'waktu_pengisian',
    ];

    protected function casts(): array
    {
        return [
            'waktu_pengisian' => 'datetime',
        ];
    }

    public function sesiKbm()
    {
        return $this->belongsTo(
            SesiKbm::class,
            'id_sesi',
            'id_sesi'
        );
    }

    public function asesmen()
    {
        return $this->belongsTo(
            MasterAsesmen::class,
            'id_asesmen',
            'id_asesmen'
        );
    }

    public function dpl()
    {
        return $this->belongsToMany(
            MasterDpl::class,
            'jurnal_guru_dpl',
            'id_jurnal_guru',
            'id_dpl'
        );
    }

    public function pancaCinta()
    {
        return $this->belongsToMany(
            MasterPancaCinta::class,
            'jurnal_guru_panca_cinta',
            'id_jurnal_guru',
            'id_panca_cinta'
        );
    }

    public function cp()
    {
        return $this->belongsToMany(
            MasterCp::class,
            'jurnal_guru_cp',
            'id_jurnal_guru',
            'id_cp'
        );
    }

    public function tp()
    {
        return $this->belongsToMany(
            MasterTp::class,
            'jurnal_guru_tp',
            'id_jurnal_guru',
            'id_tp'
        );
    }

    public function modelPembelajaran()
    {
        return $this->belongsToMany(
            MasterModelPembelajaran::class,
            'jurnal_guru_model_pembelajaran',
            'id_jurnal_guru',
            'id_model'
        );
    }

    public function detailJurnalKelas()
    {
        return $this->hasOne(
            DetailJurnalKelas::class,
            'id_jurnal_guru',
            'id_jurnal_guru'
        );
    }

    public function catatanEvaluasi()
    {
        return $this->hasMany(
            CatatanEvaluasi::class,
            'id_jurnal_guru',
            'id_jurnal_guru'
        );
    }
}