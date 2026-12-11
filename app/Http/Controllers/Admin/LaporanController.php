<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /** Dashboard admin: ringkasan jumlah laporan. */
    public function dashboard()
    {
        return view('admin.dashboard', [
            'jumlah' => [
                'menunggu' => Laporan::where('status', Laporan::STATUS_MENUNGGU)->count(),
                'tervalidasi' => Laporan::where('status', Laporan::STATUS_TERVALIDASI)->count(),
                'ditolak' => Laporan::where('status', Laporan::STATUS_DITOLAK)->count(),
            ],
            'terbaru' => Laporan::with('kategori')->where('status', Laporan::STATUS_MENUNGGU)->latest()->take(5)->get(),
        ]);
    }

    /** 4.10 Melihat laporan masuk. */
    public function index(Request $request)
    {
        $status = $request->query('status');
        $laporans = Laporan::with(['kategori', 'mahasiswa', 'fotos'])
            ->when(in_array($status, [Laporan::STATUS_MENUNGGU, Laporan::STATUS_TERVALIDASI, Laporan::STATUS_DITOLAK], true),
                fn ($q) => $q->where('status', $status))
            ->latest()->paginate(10)->withQueryString();

        return view('admin.laporan.index', ['laporans' => $laporans, 'status' => $status]);
    }

    public function show(Laporan $laporan)
    {
        $laporan->load(['kategori', 'mahasiswa', 'fotos', 'admin']);

        return view('admin.laporan.show', ['laporan' => $laporan]);
    }

    /** 4.11 Memverifikasi laporan (REQ-4.11.3). */
    public function verifikasi(Request $request, Laporan $laporan)
    {
        $laporan->ubahStatus(Laporan::STATUS_TERVALIDASI, $request->user()->id);

        return redirect()->route('admin.laporan.index')->with('success', 'Laporan diverifikasi dan kini tampil di daftar publik.');
    }

    /** Menolak laporan (REQ-4.11.4): tidak ditampilkan pada daftar publik. */
    public function tolak(Request $request, Laporan $laporan)
    {
        $laporan->ubahStatus(Laporan::STATUS_DITOLAK, $request->user()->id);

        return redirect()->route('admin.laporan.index')->with('success', 'Laporan ditolak.');
    }

    /** Menghapus laporan dari basis data (REQ-4.11.4). */
    public function hapus(Laporan $laporan)
    {
        $laporan->hapusBeserta();

        return redirect()->route('admin.laporan.index')->with('success', 'Laporan dihapus.');
    }
}
