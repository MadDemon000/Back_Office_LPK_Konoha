<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nilai extends Model
{
    protected $table = 'nilais';

    protected $fillable = [
        'siswa_id',
        'bulan',
        'nilai_tata_bahasa',
        'nilai_kanji',
        'nilai_pendengaran',
        'nilai_percakapan',
        'rata_rata',
        'status',
        'catatan',
    ];

    protected $casts = [
        'rata_rata' => 'decimal:2',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'siswa_id');
    }
}
