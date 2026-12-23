<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanEvaluasi extends Model
{
    protected $table = 'catatan_evaluasi';
    protected $primaryKey = 'id_catatan';
    public $timestamps = false;

    protected $fillable = [
        'id_jurnal_guru',
        'id_admin',
        'isi_catatan',
        'waktu_catatan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_catatan' => 'datetime',
        ];
    }

    public function jurnalGuru()
    {
        return $this->belongsTo(
            JurnalGuru::class,
            'id_jurnal_guru',
            'id_jurnal_guru'
        );
    }

    public function admin()
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_admin',
            'id_pengguna'
        );
    }
}