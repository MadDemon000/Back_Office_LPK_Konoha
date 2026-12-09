<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPembayaran extends Model
{
    protected $table = 'detail_pembayarans';

    protected $primaryKey = 'detail_pembayaran_id';

    protected $fillable = [
        'pembayaran_id',
        'jumlah_bayar',
        'tanggal_bayar',
        'metode_pembayaran',
        'bukti_pembayaran',
        'catatan',
    ];

    public function pembayaran(): BelongsTo
    {
        return $this->belongsTo(
            Pembayaran::class,
            'pembayaran_id',
            'pembayaran_id'
        );
    }
}
