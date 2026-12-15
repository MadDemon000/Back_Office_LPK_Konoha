<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    public const STATUS = ['aktif', 'libur', 'selesai'];

    protected $table = 'jadwals';
    protected $primaryKey = 'jadwal_id';

    protected $fillable = [
        'kelas_id', 'guru_id', 'hari', 'jam_mulai', 'jam_selesai',
        'ruangan', 'materi_fokus', 'status',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'kelas_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id', 'guru_id');
    }

    // "08:00:00" -> "08:00 - 10:00"
    public function getRentangJamAttribute(): string
    {
        return substr($this->jam_mulai, 0, 5) . ' - ' . substr($this->jam_selesai, 0, 5);
    }

    // Data untuk mengisi form edit
    public function toForm(): array
    {
        return [
            'kelas_id' => $this->kelas_id,
            'guru_id' => $this->guru_id,
            'hari' => $this->hari,
            'jam_mulai' => substr($this->jam_mulai, 0, 5),
            'jam_selesai' => substr($this->jam_selesai, 0, 5),
            'ruangan' => $this->ruangan,
            'materi_fokus' => $this->materi_fokus,
            'status' => $this->status,
        ];
    }
}