<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Laporan;

class BerandaController extends Controller
{
    /** Halaman utama: daftar barang hilang dan ditemukan (SRS 3.1). */
    public function index()
    {
        $with = ['kategori', 'fotos'];

        return view('beranda', [
            'hilang' => Laporan::with($with)->tampil()->where('jenis', 'hilang')->latest()->take(6)->get(),
            'ditemukan' => Laporan::with($with)->tampil()->where('jenis', 'ditemukan')->latest()->take(6)->get(),
            'kategoris' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }
}
