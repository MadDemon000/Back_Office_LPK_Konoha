<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'siswa_id', 'user_id', 'jenis_pembayaran_id', 'kode_transaksi',
    'periode', 'nominal', 'metode_pembayaran', 'status', 'tgl_pembayaran',
])]
class Payment extends Model
{
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'siswa_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function jenisPembayaran()
    {
        return $this->belongsTo(JenisPembayaran::class, 'jenis_pembayaran_id', 'jenis_pembayaran_id');
    }
}
