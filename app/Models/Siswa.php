<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'siswa_id', 'tingkat_id', 'nama', 'email', 'no_hp', 'alamat',
    'tempat_lahir', 'tgl_lahir', 'gender', 'nama_wali', 'no_hp_wali',
])]
class Siswa extends Model
{
    protected $primaryKey = 'siswa_id';

    public function tingkatBahasa()
    {
        return $this->belongsTo(TingkatBahasa::class, 'tingkat_id', 'tingkat_id');
    }

    public function nilais()
    {
        return $this->hasMany(Nilai::class, 'siswa_id', 'siswa_id');
    }

    public function riwayatTingkats()
    {
        return $this->hasMany(RiwayatTingkat::class, 'siswa_id', 'siswa_id');
    }

    public function sertifikats()
    {
        return $this->hasMany(Sertifikat::class, 'siswa_id', 'siswa_id');
    }

    public function pendaftaranKelas()
    {
        return $this->hasMany(PendaftaranKelas::class, 'siswa_id', 'siswa_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'siswa_id', 'siswa_id');
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class, 'siswa_id', 'siswa_id');
    }

    public function kelas()
    {
        return $this->belongsToMany(Kelas::class, 'pendaftaran_kelas', 'siswa_id', 'kelas_id')
            ->withPivot(['tgl_daftar', 'tgl_keluar', 'status'])
            ->withTimestamps();
    }

    public function getTingkatAttribute(): ?string
    {
        return $this->tingkatBahasa?->nama_tingkat;
    }

    // Tidak ada kolom status: aktif = masih terdaftar di kelas, lulus = sudah punya sertifikat
    public function getStatusAttribute(): string
    {
        if ($this->pendaftaranKelas->whereNull('tgl_keluar')->isNotEmpty()) {
            return 'aktif';
        }

        return $this->sertifikats->isNotEmpty() ? 'lulus' : 'belum';
    }

    // Batch = periode dari kelas terakhir
    public function getBatchAttribute(): ?string
    {
        return $this->pendaftaranKelas->sortByDesc('tgl_daftar')->first()?->kelas?->periode?->periode;
    }
}
