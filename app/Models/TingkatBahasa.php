<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['tingkat_id', 'nama_tingkat'])]
class TingkatBahasa extends Model
{
    protected $primaryKey = 'tingkat_id';

    public function gurus()
    {
        return $this->hasMany(Guru::class, 'tingkat_id', 'tingkat_id');
    }

    public function siswas()
    {
        return $this->hasMany(Siswa::class, 'tingkat_id', 'tingkat_id');
    }

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'tingkat_id', 'tingkat_id');
    }

    public function nilais()
    {
        return $this->hasMany(Nilai::class, 'tingkat_id', 'tingkat_id');
    }

    public function riwayatTingkats()
    {
        return $this->hasMany(RiwayatTingkat::class, 'tingkat_id', 'tingkat_id');
    }

    public function sertifikats()
    {
        return $this->hasMany(Sertifikat::class, 'tingkat_id', 'tingkat_id');
    }
}
