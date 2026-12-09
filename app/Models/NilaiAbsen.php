<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiAbsen extends Model
{
    use HasFactory;

    protected $table = 'nilai_absens';

    protected $fillable = [
        'nis', 'nama', 'bunpou', 'kanji_goi', 'choukai', 'kaiwa',
        'status_hari_ini', 'total_hadir', 'total_pertemuan', 'catatan_sensei'
    ];

    // Accessor: Rata-rata nilai keseluruhan
    public function getRataRataNilaiAttribute(): float
    {
        $total = $this->nilai_bunpou + $this->nilai_choukai + $this->nilai_kaiwa + $this->nilai_etos_5s;
        return round($total / 4, 1);
    }

    // Accessor: Persentase kehadiran
    public function getPersentaseKehadiranAttribute(): float
    {
        $totalHari = $this->hadir + $this->sakit + $this->izin + $this->alpa;
        if ($totalHari === 0) {
            return 0;
        }
        return round(($this->hadir / $totalHari) * 100, 1);
    }

    // Accessor: Status kelayakan Mensetsu (KKM 75 & Kehadiran >= 90%)
    public function getStatusMensetsuAttribute(): string
    {
        if ($this->rata_rata_nilai >= 75 && $this->persentase_kehadiran >= 90 && $this->alpa === 0) {
            return 'Siap Mensetsu';
        }
        if ($this->rata_rata_nilai >= 65 && $this->persentase_kehadiran >= 80) {
            return 'Pembinaan';
        }
        return 'Remedial';
    }
}