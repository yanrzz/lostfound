<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLaporanRequest;
use App\Models\Foto;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LaporanController extends Controller
{
    private const JENIS = ['hilang', 'ditemukan'];

    /** 4.4 / 4.5 Melihat daftar barang hilang / ditemukan. */
    public function daftar(string $jenis, Request $request)
    {
        abort_unless(in_array($jenis, self::JENIS, true), 404);

        $laporans = Laporan::with(['kategori', 'fotos'])
            ->tampil()->where('jenis', $jenis)
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori_id', $request->integer('kategori')))
            ->latest()->paginate(9)->withQueryString();

        return view('laporan.daftar', [
            'jenis' => $jenis,
            'laporans' => $laporans,
            'kategoris' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    /** 4.6 Mencari barang berdasarkan nama atau kategori. */
    public function cari(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $hasil = null;

        if ($q !== '') {
            $hasil = Laporan::with(['kategori', 'fotos'])->tampil()->cari($q)->latest()->paginate(9)->withQueryString();
        }

        return view('laporan.cari', ['q' => $q, 'hasil' => $hasil]);
    }

    /** 4.7 Melihat detail laporan (data kontak TIDAK ditampilkan di sini, lihat kontak()). */
    public function detail(Laporan $laporan)
    {
        abort_unless($laporan->status === Laporan::STATUS_TERVALIDASI, 404);
        $laporan->load(['kategori', 'fotos']);

        return view('laporan.detail', ['laporan' => $laporan, 'tampilKontak' => false]);
    }

    /** 4.8 Menghubungi pembuat laporan: kontak baru tampil setelah pengguna memintanya. */
    public function kontak(Laporan $laporan)
    {
        abort_unless($laporan->status === Laporan::STATUS_TERVALIDASI, 404);
        $laporan->load(['kategori', 'fotos', 'mahasiswa']);

        return view('laporan.detail', ['laporan' => $laporan, 'tampilKontak' => true]);
    }

    /** 4.1 / 4.2 Formulir pembuatan laporan. */
    public function buat(string $jenis)
    {
        abort_unless(in_array($jenis, self::JENIS, true), 404);

        return view('laporan.buat', [
            'jenis' => $jenis,
            'kategoris' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    /** 4.1.5 / 4.2.5 / 4.3.4 Simpan laporan + foto ke basis data. */
    public function simpan(StoreLaporanRequest $request, string $jenis)
    {
        abort_unless(in_array($jenis, self::JENIS, true), 404);
        $data = $request->validated();
        $tersimpan = [];

        try {
            DB::transaction(function () use ($data, $request, $jenis, &$tersimpan) {
                $mahasiswa = Mahasiswa::updateOrCreate(
                    ['nim' => strtoupper($data['nim'])],
                    ['nama' => $data['nama'], 'kontak' => $data['kontak']],
                );

                $laporan = Laporan::create([
                    'mahasiswa_id' => $mahasiswa->id,
                    'kategori_id' => $data['kategori_id'],
                    'jenis' => $jenis,
                    'nama_barang' => $data['nama_barang'],
                    'deskripsi' => $data['deskripsi'],
                    'lokasi' => $data['lokasi'],
                    'waktu' => $data['waktu'],
                    'status' => Laporan::STATUS_MENUNGGU,
                ]);

                foreach ($request->file('foto') as $berkas) {
                    $ekstensi = strtolower($berkas->guessExtension() ?: $berkas->getClientOriginalExtension());
                    $nama = Str::uuid() . '.' . $ekstensi;
                    $berkas->storeAs('foto', $nama, 'public');
                    $tersimpan[] = $nama;

                    $laporan->fotos()->create([
                        'nama_file' => $nama,
                        'ukuran' => $berkas->getSize(),
                        'format' => $ekstensi,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            // Keselamatan (SRS 5.2): bersihkan berkas yatim dan tampilkan pesan, data isian tetap dipertahankan.
            foreach ($tersimpan as $nama) {
                Storage::disk('public')->delete('foto/' . $nama);
            }
            report($e);

            return back()->withInput()->with('error', 'Laporan gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->route('beranda')
            ->with('success', 'Laporan berhasil dikirim dan menunggu verifikasi admin.');
    }
}
