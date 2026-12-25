<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'kelas_id', 'periode_id', 'tingkat_id', 'nama_kelas',
    'kapasitas', 'ruangan', 'status',
])]
class Kelas extends Model
{
    protected $primaryKey = 'kelas_id';

    protected $table = 'kelas';

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'periode_id', 'id');
    }

    public function tingkatBahasa()
    {
        return $this->belongsTo(TingkatBahasa::class, 'tingkat_id', 'tingkat_id');
    }

    public function jadwalDetails()
    {
        return $this->hasMany(JadwalDetail::class, 'kelas_id', 'kelas_id');
    }

    public function pendaftaranKelas()
    {
        return $this->hasMany(PendaftaranKelas::class, 'kelas_id', 'kelas_id');
    }

    public function siswas()
    {
        return $this->belongsToMany(Siswa::class, 'pendaftaran_kelas', 'kelas_id', 'siswa_id')
            ->withPivot(['tgl_daftar', 'tgl_keluar', 'status'])
            ->withTimestamps();
    }
}
