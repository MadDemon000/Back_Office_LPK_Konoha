<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['siswa_id', 'kelas_id', 'tgl_daftar', 'tgl_keluar', 'status'])]
class PendaftaranKelas extends Model
{
    protected $table = 'pendaftaran_kelas';

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'siswa_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'kelas_id');
    }
}
