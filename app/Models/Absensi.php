<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['absensi_id', 'jadwal_d_id', 'siswa_id', 'tgl', 'kehadiran', 'keterangan'])]
class Absensi extends Model
{
    protected $primaryKey = 'absensi_id';

    public function jadwalDetail()
    {
        return $this->belongsTo(JadwalDetail::class, 'jadwal_d_id', 'jadwal_d_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'siswa_id');
    }
}
