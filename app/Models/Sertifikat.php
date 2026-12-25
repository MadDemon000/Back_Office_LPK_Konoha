<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['siswa_id', 'tingkat_id', 'no_sertifikat', 'tgl_terbit', 'status'])]
class Sertifikat extends Model
{
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'siswa_id');
    }

    public function tingkatBahasa()
    {
        return $this->belongsTo(TingkatBahasa::class, 'tingkat_id', 'tingkat_id');
    }
}
