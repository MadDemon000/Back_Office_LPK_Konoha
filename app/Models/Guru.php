<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['guru_id', 'employee_id', 'tingkat_id', 'catatan'])]
class Guru extends Model
{
    protected $primaryKey = 'guru_id';

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'employee_id');
    }

    public function tingkatBahasa()
    {
        return $this->belongsTo(TingkatBahasa::class, 'tingkat_id', 'tingkat_id');
    }

    public function jadwalDetails()
    {
        return $this->hasMany(JadwalDetail::class, 'guru_id', 'guru_id');
    }

    public function getNamaAttribute()
    {
        return $this->employee?->nama;
    }
}
