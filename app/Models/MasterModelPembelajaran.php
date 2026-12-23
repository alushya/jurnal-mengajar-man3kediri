<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterModelPembelajaran extends Model
{
    protected $table = 'master_model_pembelajaran';
    protected $primaryKey = 'id_model';
    public $timestamps = false;

    protected $fillable = [
        'nama_model',
    ];

    public function jurnalGuru()
    {
        return $this->belongsToMany(
            JurnalGuru::class,
            'jurnal_guru_model_pembelajaran',
            'id_model',
            'id_jurnal_guru'
        );
    }
}