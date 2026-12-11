@extends('layouts.app')
@section('title', 'Bantuan')
@section('content')
<div class="help">
    <h1 class="page">Panduan Penggunaan</h1>
    <p class="sub">Langkah singkat untuk mahasiswa dan admin.</p>
    <div class="card"><h2 style="margin-top:0">Membuat laporan</h2>
        <ol><li>Pilih <em>Saya Kehilangan Barang</em> atau <em>Saya Menemukan Barang</em> di Beranda.</li>
        <li>Isi nama, kategori, deskripsi, unggah foto, lalu isi lokasi dan waktu.</li>
        <li>Isi data diri dan kontak, tekan <em>Simpan Laporan</em>.</li>
        <li>Laporan tampil di daftar publik setelah diverifikasi admin.</li></ol></div>
    <div class="card"><h2 style="margin-top:0">Mencari barang</h2>
        <ol><li>Buka menu <em>Cari</em> dan ketik nama atau kategori barang.</li>
        <li>Pilih salah satu hasil untuk melihat detail, lalu tekan <em>Hubungi Pembuat Laporan</em> untuk melihat kontaknya.</li></ol></div>
    <div class="card"><h2 style="margin-top:0">Admin</h2>
        <ol><li>Login melalui menu <em>Login Admin</em>.</li>
        <li>Buka <em>Laporan Masuk</em>, pilih laporan, periksa data dan foto.</li>
        <li>Pilih <em>Verifikasi</em> bila valid, atau <em>Tolak</em>/<em>Hapus</em> bila tidak valid.</li></ol></div>
</div>
@endsection
