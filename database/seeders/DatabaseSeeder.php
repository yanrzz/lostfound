<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Mahasiswa;
use App\Models\Role;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Role (sudah dimasukkan oleh migration; firstOrCreate agar aman dijalankan ulang).
        Role::firstOrCreate(['id' => Role::ADMIN], ['nama' => 'admin']);
        Role::firstOrCreate(['id' => Role::MAHASISWA], ['nama' => 'mahasiswa']);

        foreach (['Elektronik', 'Dokumen', 'Aksesoris', 'Pakaian', 'Tas', 'Kunci', 'Alat Tulis', 'Lainnya'] as $nama) {
            Kategori::firstOrCreate(['nama_kategori' => $nama]);
        }

        // Akun admin awal (SRS 2.7: admin sudah terdaftar). GANTI password ini sebelum dipakai sungguhan.
        Admin::firstOrCreate(['username' => 'admin'], ['nama' => 'Admin Kampus', 'password' => 'admin123']);

        if (Laporan::exists()) {
            return;
        }


        $budi = Mahasiswa::firstOrCreate(['nim' => 'D0224001'], ['nama' => 'Budi Santoso', 'kontak' => '0812-0000-0001']);
        $rina = Mahasiswa::firstOrCreate(['nim' => 'D0224002'], ['nama' => 'Rina Wulandari', 'kontak' => 'rina@mhs.unsulbar.ac.id']);
        $k = fn(string $n) => Kategori::where('nama_kategori', $n)->value('id');

        $contoh = [
            [$budi, 'hilang', 'Dompet kulit hitam', 'Aksesoris', 'Dompet kulit hitam berisi KTM dan beberapa kartu.', 'Kantin Fakultas Teknik', now()->subDays(2), 'tervalidasi'],
            [$rina, 'ditemukan', 'Flashdisk 32GB biru', 'Elektronik', 'Flashdisk merek Sandisk dengan gantungan kunci.', 'Lab Komputer 2', now()->subDay(), 'tervalidasi'],
            [$budi, 'hilang', 'Kunci motor Honda', 'Kunci', 'Kunci motor dengan gantungan karakter kucing.', 'Parkiran Gedung A', now()->subHours(20), 'menunggu'],
            [$rina, 'ditemukan', 'Jaket denim', 'Pakaian', 'Jaket denim ukuran M tertinggal di kursi.', 'Perpustakaan', now()->subHours(5), 'menunggu'],
        ];

        foreach ($contoh as [$mhs, $jenis, $nama, $kat, $desk, $lokasi, $waktu, $status]) {
            Laporan::create([
                'mahasiswa_id' => $mhs->id,
                'kategori_id' => $k($kat),
                'jenis' => $jenis,
                'nama_barang' => $nama,
                'deskripsi' => $desk,
                'lokasi' => $lokasi,
                'waktu' => $waktu,
                'status' => $status,
            ]);
        }
    }
}