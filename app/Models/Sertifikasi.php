<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Sertifikasi extends Model
{
    protected $table = 'sertifikasis';

    protected $primaryKey = 'id_sertifikat';

    protected $fillable = [
        'id_siswa',
        'nomor_sertifikat',
        'tanggal_terbit',
        'nama',
        'tingkat',
    ];

    public function siswa()
{
    return $this->belongsTo(Siswa::class, 'id_siswa', 'siswa_id');
}
}