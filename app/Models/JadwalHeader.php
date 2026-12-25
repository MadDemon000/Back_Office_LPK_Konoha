<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['jadwal_h_id', 'periode_id', 'catatan'])]
class JadwalHeader extends Model
{
    protected $table = 'jadwal_headers';
    protected $primaryKey = 'jadwal_h_id';

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'periode_id', 'id');
    }

    public function jadwalDetails()
    {
        return $this->hasMany(JadwalDetail::class, 'jadwal_h_id', 'jadwal_h_id');
    }
}
