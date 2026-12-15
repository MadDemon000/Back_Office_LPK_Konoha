<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Siswa;
use App\Models\DetailPembayaran;

#[Fillable([
    'pembayaran_id',
    'siswa_id',
    'jenis_pembayaran',
    'periode',
    'jumlah_tagihan',
    'jumlah_bayar',
    'tanggal_jatuh_tempo',
    'tanggal_bayar',
    'metode_pembayaran',
    'bukti_pembayaran',
    'status',
    'catatan'
])]

class Pembayaran extends Model
{
    // Jenis Pembayaran
    public const JENIS = [
        'pendaftaran' => 'Pendaftaran',
        'spp' => 'SPP',
        'buku' => 'Buku',
        'seragam' => 'Seragam',
        'lainnya' => 'Lainnya',
    ];

    // Metode Pembayaran
    public const METODE = [
        'tunai' => 'Tunai',
        'transfer' => 'Transfer',
        'qris' => 'QRIS',
    ];

    protected $table = 'pembayarans';
    protected $primaryKey = 'pembayaran_id';

    public $incrementing = false;
    protected $keyType = 'string';

    // Membuat ID Pembayaran Otomatis
    public static function generateId()
    {
        $prefix = 'PAY' . date('Y');

        $lastId = self::where('pembayaran_id', 'like', $prefix . '%')
            ->orderBy('pembayaran_id', 'desc')
            ->value('pembayaran_id');

        if ($lastId) {
            $number = (int) substr($lastId, strlen($prefix)) + 1;
        } else {
            $number = 1;
        }

        return $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    // Relasi dengan Siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'siswa_id');
    }

    // Relasi dengan Detail Pembayaran
    public function detailPembayarans(): HasMany
    {
        return $this->hasMany(
            DetailPembayaran::class,
            'pembayaran_id',
            'pembayaran_id'
        );
    }
}
