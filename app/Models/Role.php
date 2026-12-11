<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    // Sama dengan ID yang dimasukkan pada migration create_roles_table.
    public const ADMIN = 1;
    public const MAHASISWA = 2;

    protected $fillable = ['nama', 'keterangan'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id');
    }
}
