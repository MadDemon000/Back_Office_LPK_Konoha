<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['periode', 'tgl_mulai', 'tgl_selesai', 'status'])]
class Periode extends Model
{
    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'periode_id', 'id');
    }

    public function jadwalHeaders()
    {
        return $this->hasMany(JadwalHeader::class, 'periode_id', 'id');
    }
}
