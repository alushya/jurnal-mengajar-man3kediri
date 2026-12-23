<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterPancaCinta extends Model
{
    protected $table = 'master_panca_cinta';
    protected $primaryKey = 'id_panca_cinta';
    public $timestamps = false;

    protected $fillable = [
        'nama_panca_cinta',
    ];

    public function jurnalGuru()
    {
        return $this->belongsToMany(
            JurnalGuru::class,
            'jurnal_guru_panca_cinta',
            'id_panca_cinta',
            'id_jurnal_guru'
        );
    }
}