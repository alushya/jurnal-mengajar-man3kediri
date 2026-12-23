<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterTp extends Model
{
    protected $table = 'master_tp';
    protected $primaryKey = 'id_tp';
    public $timestamps = false;

    protected $fillable = [
        'id_cp',
        'nama_tp',
        'deskripsi',
    ];

    public function cp()
    {
        return $this->belongsTo(
            MasterCp::class,
            'id_cp',
            'id_cp'
        );
    }

    public function jurnalGuru()
    {
        return $this->belongsToMany(
            JurnalGuru::class,
            'jurnal_guru_tp',
            'id_tp',
            'id_jurnal_guru'
        );
    }
}