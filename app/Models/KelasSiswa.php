<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KelasSiswa extends Model
{
    protected $table = 'kelas_siswa';

    protected $fillable = [
        'kelas_id', 'siswa_id', 'tanggal_gabung', 'status'
    ];
}
