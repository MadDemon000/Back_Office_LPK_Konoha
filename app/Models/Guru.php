<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'gurus';
    protected $primaryKey = 'guru_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'guru_id',
        'employee_id',
        'nama',
        'email',
        'no_hp',
        'alamat',
        'kelas_keahlian',
        'jenis_kelamin',
        'tanggal_masuk',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
    ];

    // Relasi siap pakai saat tabel kelas & jadwal sudah dibuat:
    // public function kelas() { return $this->hasMany(Kelas::class, 'guru_id', 'guru_id'); }
    // public function jadwals() { return $this->hasMany(Jadwal::class, 'guru_id', 'guru_id'); }
}