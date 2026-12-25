<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['role_id', 'nama_role'])]
class Role extends Model
{
    protected $primaryKey = 'role_id';

    public function users()
    {
        return $this->hasMany(User::class, 'role_id', 'role_id');
    }
}
