<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Tabel role (SRS 2.3 Kelas Pengguna & 5.3 Keamanan: hak akses admin dan mahasiswa dibedakan).
// ID dibuat tetap (1 = admin, 2 = mahasiswa) supaya sama dengan konstanta App\Models\Role.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 20)->unique();     // admin | mahasiswa
            $table->string('keterangan', 150)->nullable();
            $table->timestamps();
        });

        $now = now();
        DB::table('roles')->insert([
            ['id' => 1, 'nama' => 'admin', 'keterangan' => 'Pengelola sistem: login, melihat laporan masuk, memverifikasi/menolak/menghapus laporan', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'nama' => 'mahasiswa', 'keterangan' => 'Pengguna umum: membuat laporan, melihat daftar/detail, mencari barang, menghubungi pembuat laporan', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
