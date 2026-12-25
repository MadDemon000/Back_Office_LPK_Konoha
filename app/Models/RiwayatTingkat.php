<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['riwayat_id', 'siswa_id', 'tingkat_id', 'tgl_mulai', 'tgl_lulus', 'status'])]
class RiwayatTingkat extends Model
{
    protected $table = 'riwayat_tingkats';
    protected $primaryKey = 'riwayat_id';

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'siswa_id');
    }

    public function tingkatBahasa()
    {
        return $this->belongsTo(TingkatBahasa::class, 'tingkat_id', 'tingkat_id');
    }
}
