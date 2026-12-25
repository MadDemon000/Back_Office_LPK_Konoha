<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nilai_id', 'siswa_id', 'tingkat_id', 'kosakata', 'kanji',
    'tata_bahasa', 'membaca', 'mendengar', 'catatan',
])]
class Nilai extends Model
{
    protected $primaryKey = 'nilai_id';

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'siswa_id');
    }

    public function tingkatBahasa()
    {
        return $this->belongsTo(TingkatBahasa::class, 'tingkat_id', 'tingkat_id');
    }
}
