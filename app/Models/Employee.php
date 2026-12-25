<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['employee_id', 'nama', 'email', 'no_hp', 'gender', 'tgl_masuk'])]
class Employee extends Model
{
    protected $primaryKey = 'employee_id';

    public function user()
    {
        return $this->hasOne(User::class, 'employee_id', 'employee_id');
    }

    public function guru()
    {
        return $this->hasOne(Guru::class, 'employee_id', 'employee_id');
    }
}
