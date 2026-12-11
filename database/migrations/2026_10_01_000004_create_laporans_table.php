<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Satu tabel untuk kelas induk Laporan beserta turunannya (LaporanBarangHilang / LaporanBarangDitemukan)
// dibedakan oleh kolom `jenis` (single table inheritance).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('users')->cascadeOnDelete();   // pelapor/penemu (role mahasiswa)
            $table->foreignId('kategori_id')->constrained('kategoris')->restrictOnDelete();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete(); // admin yang memproses
            $table->string('jenis', 15);                       // hilang | ditemukan
            $table->string('nama_barang', 100);
            $table->text('deskripsi');
            $table->string('lokasi', 150);
            $table->dateTime('waktu');                          // waktu hilang / ditemukan
            $table->string('status', 15)->default('menunggu');  // menunggu | tervalidasi | ditolak
            $table->timestamps();

            $table->index(['jenis', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
