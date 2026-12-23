<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $primaryKey = 'kunci';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['kunci', 'nilai'];

    /** Nilai awal bila belum pernah disimpan. */
    public const BAWAAN = [
        'nama_sekolah' => 'MAN 3 Kediri',
        'npsn' => '',
        'alamat' => '',
        'telepon_sekolah' => '',
        'email_sekolah' => '',
        'kepala_madrasah' => '',
        'toleransi_scan' => '15',
        'batas_isi_jurnal' => '24',
        'notif_izin' => '1',
        'notif_jurnal' => '1',
    ];

    public static function semua(): array
    {
        return array_merge(self::BAWAAN, static::pluck('nilai', 'kunci')->all());
    }

    public static function simpan(array $data): void
    {
        foreach ($data as $kunci => $nilai) {
            static::updateOrCreate(['kunci' => $kunci], ['nilai' => (string) $nilai]);
        }
    }
}
