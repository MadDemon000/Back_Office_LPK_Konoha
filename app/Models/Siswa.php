<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Siswa extends Model
{
    protected $table = 'siswas';

    protected $primaryKey = 'siswa_id';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'siswa_id',
        'nama',
        'email',
        'no_hp',
        'alamat',
        'tanggal_lahir',
        'jenis_kelamin',
        'nama_wali',
        'no_hp_wali',
        'tingkat',
        'batch',
        'tanggal_daftar',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_daftar' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (Siswa $siswa) {
            if (! empty($siswa->siswa_id)) {
                return;
            }

            $prefix = (string) now()->year; // "2026"

            $siswa->siswa_id = DB::transaction(function () use ($prefix) {
                $last = static::where('siswa_id', 'like', $prefix.'%')
                    ->orderBy('siswa_id', 'desc')
                    ->lockForUpdate()
                    ->first();

                $lastSequence = $last
                    ? (int) substr((string) $last->siswa_id, strlen($prefix))
                    : 0;

                $nextNumber = $lastSequence + 1;

                // 2026 + 001 -> 2026001, lalu 2026002, dst.
                return (int) ($prefix.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT));
            });
        });
    }

    public function sertifikasis()
    {
        return $this->hasMany(Sertifikasi::class, 'id_siswa', 'siswa_id');
    }


    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'siswa_id', 'siswa_id');
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class, 'siswa_id', 'siswa_id');
    }

}

