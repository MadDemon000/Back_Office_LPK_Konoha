<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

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

    // ID otomatis: GRU2026001, GRU2026002, dst.
    protected static function booted(): void
    {
        static::creating(function (Guru $guru) {
            if (! empty($guru->guru_id)) {
                return;
            }

            $prefix = 'GRU' . now()->year;

            $guru->guru_id = DB::transaction(function () use ($prefix) {
                $last = static::where('guru_id', 'like', $prefix . '%')
                    ->orderBy('guru_id', 'desc')
                    ->lockForUpdate()
                    ->first();

                $lastSequence = $last
                    ? (int) substr($last->guru_id, strlen($prefix))
                    : 0;

                return $prefix . str_pad((string) ($lastSequence + 1), 3, '0', STR_PAD_LEFT);
            });
        });
    }

    // Relasi siap pakai saat tabel kelas & jadwal sudah dibuat:
    // public function kelas() { return $this->hasMany(Kelas::class, 'guru_id', 'guru_id'); }
    // public function jadwals() { return $this->hasMany(Jadwal::class, 'guru_id', 'guru_id'); }
}