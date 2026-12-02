<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawans';

    protected $fillable = [
        'employee_id',
        'nama',
        'jabatan',
        'no_hp',
        'alamat',
    ];
}