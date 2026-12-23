<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterAsesmen extends Model
{
    protected $table = 'master_asesmen';

    protected $primaryKey = 'id_asesmen';

    public $timestamps = false;

    protected $fillable = [
        'nama_asesmen',
    ];

    public function jurnalGuru()
    {
        return $this->hasMany(
            JurnalGuru::class,
            'id_asesmen',
            'id_asesmen'
        );
    }
}