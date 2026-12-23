<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterCp extends Model
{
    protected $table = 'master_cp';
    protected $primaryKey = 'id_cp';
    public $timestamps = false;

    protected $fillable = [
        'id_mapel',
        'nama_cp',
        'deskripsi',
    ];

    public function mataPelajaran()
    {
        return $this->belongsTo(
            MataPelajaran::class,
            'id_mapel',
            'id_mapel'
        );
    }

    public function jurnalGuru()
    {
        return $this->belongsToMany(
            JurnalGuru::class,
            'jurnal_guru_cp',
            'id_cp',
            'id_jurnal_guru'
        );
    }

    public function tp()
    {
        return $this->hasMany(
            MasterTp::class,
            'id_cp',
            'id_cp'
        );
    }
}