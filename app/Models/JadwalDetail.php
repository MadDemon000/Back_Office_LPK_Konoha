<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'jadwal_d_id', 'jadwal_h_id', 'kelas_id', 'guru_id',
    'hari', 'jam_mulai', 'jam_selesai',
])]
class JadwalDetail extends Model
{
    protected $table = 'jadwal_details';
    protected $primaryKey = 'jadwal_d_id';

    public function jadwalHeader()
    {
        return $this->belongsTo(JadwalHeader::class, 'jadwal_h_id', 'jadwal_h_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'kelas_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id', 'guru_id');
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class, 'jadwal_d_id', 'jadwal_d_id');
    }

    public function getRentangJamAttribute(): string
    {
        return substr($this->jam_mulai, 0, 5) . ' - ' . substr($this->jam_selesai, 0, 5);
    }

    public function getRuanganAttribute(): ?string
    {
        return $this->kelas?->ruangan;
    }

    public function getStatusAttribute(): string
    {
        return 'aktif';
    }
}
