<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Kelas induk Pengguna. Turunannya: Mahasiswa dan Admin (dibedakan oleh role_id).
 * Model inilah yang dipakai Auth (config/auth.php) untuk login admin.
 */
class User extends Authenticatable
{
    protected $table = 'users';

    protected $fillable = ['role_id', 'nama', 'nim', 'kontak', 'username', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function isAdmin(): bool
    {
        return (int) $this->role_id === Role::ADMIN;
    }

    public function isMahasiswa(): bool
    {
        return (int) $this->role_id === Role::MAHASISWA;
    }

    /** Cek role berdasarkan nama, misalnya hasRole('admin'). */
    public function hasRole(string ...$nama): bool
    {
        return in_array($this->role?->nama, $nama, true);
    }
}
