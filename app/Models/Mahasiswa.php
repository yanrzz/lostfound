<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Pengguna dengan role mahasiswa: nim, nama, kontak. */
class Mahasiswa extends User
{
    protected static function booted(): void
    {
        // Query Mahasiswa hanya membaca baris ber-role mahasiswa; saat dibuat, role terisi otomatis.
        static::addGlobalScope('role', fn (Builder $q) => $q->where('users.role_id', Role::MAHASISWA));
        static::creating(fn (self $m) => $m->role_id = Role::MAHASISWA);
    }

    // 1 Mahasiswa membuat 0..* Laporan
    public function laporans(): HasMany
    {
        return $this->hasMany(Laporan::class, 'mahasiswa_id');
    }
}
