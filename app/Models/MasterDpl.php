<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterDpl extends Model
{
    protected $table = 'master_dpl';
    protected $primaryKey = 'id_dpl';
    public $timestamps = false;

    protected $fillable = [
        'nama_dpl',
    ];

    public function jurnalGuru()
    {
        return $this->belongsToMany(
            JurnalGuru::class,
            'jurnal_guru_dpl',
            'id_dpl',
            'id_jurnal_guru'
        );
    }
}
