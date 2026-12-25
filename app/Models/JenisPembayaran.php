<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['jenis_pembayaran_id', 'nama_pembayaran', 'tipe_biaya', 'harga'])]
class JenisPembayaran extends Model
{
    public function payments()
    {
        return $this->hasMany(Payment::class, 'jenis_pembayaran_id', 'jenis_pembayaran_id');
    }
}
