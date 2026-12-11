<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Pengguna dengan role admin: nama, username, password (hash). */
class Admin extends User
{
    protected static function booted(): void
    {
        static::addGlobalScope('role', fn (Builder $q) => $q->where('users.role_id', Role::ADMIN));
        static::creating(fn (self $m) => $m->role_id = Role::ADMIN);
    }

    public function laporanDiverifikasi(): HasMany
    {
        return $this->hasMany(Laporan::class, 'diverifikasi_oleh');
    }
}
