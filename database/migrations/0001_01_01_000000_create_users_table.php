<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Kelas induk Pengguna (class diagram): Mahasiswa dan Admin disimpan dalam satu tabel,
// dibedakan oleh role_id (single table inheritance).
//  - Admin     : nama, username, password (di-hash)
//  - Mahasiswa : nama, nim, kontak (tidak login, SRS hanya mewajibkan login untuk admin)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained('roles')->restrictOnDelete();
            $table->string('nama', 100);
            $table->string('nim', 20)->nullable()->unique();        // khusus mahasiswa
            $table->string('kontak', 100)->nullable();               // khusus mahasiswa
            $table->string('username', 50)->nullable()->unique();   // khusus admin
            $table->string('password')->nullable();                  // khusus admin
            $table->rememberToken();
            $table->timestamps();

            $table->index('role_id');
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('users');
    }
};
