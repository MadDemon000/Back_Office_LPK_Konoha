<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    public const TINGKAT = ['N5', 'N4', 'N3'];
    public const STATUS = ['aktif', 'selesai', 'nonaktif'];

    protected $table = 'kelas';
    protected $primaryKey = 'kelas_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kelas_id', 'nama_kelas', 'tingkat', 'batch', 'guru_id', 'kapasitas',
        'tanggal_mulai', 'tanggal_selesai', 'status', 'catatan',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'kapasitas' => 'integer',
    ];

    // kelas_id otomatis: KLS2026001, KLS2026002, dst.
    protected static function booted(): void
    {
        static::creating(function (Kelas $kelas) {
            if (! empty($kelas->kelas_id)) {
                return;
            }

            $prefix = 'KLS' . now()->year;

            $last = static::where('kelas_id', 'like', $prefix . '%')->max('kelas_id');
            $next = $last ? (int) substr($last, strlen($prefix)) + 1 : 1;

            $kelas->kelas_id = $prefix . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
        });
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id', 'guru_id');
    }

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class, 'kelas_id', 'kelas_id');
    }

    public function siswas()
    {
        return $this->belongsToMany(Siswa::class, 'kelas_siswa', 'kelas_id', 'siswa_id', 'kelas_id', 'siswa_id')
            ->withPivot('id', 'tanggal_gabung', 'status')
            ->withTimestamps();
    }

    public function siswaAktif()
    {
        return $this->siswas()->wherePivot('status', 'aktif');
    }
}