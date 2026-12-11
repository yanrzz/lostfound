@extends('layouts.app')
@section('title', 'Laporan Masuk')
@section('content')
<h1 class="page">Laporan Masuk</h1>
<p class="sub">Seluruh laporan barang hilang dan ditemukan.</p>
<div class="chips">
    <a class="chip @unless($status) on @endunless" href="{{ route('admin.laporan.index') }}">Semua</a>
    @foreach(['menunggu' => 'Menunggu', 'tervalidasi' => 'Tervalidasi', 'ditolak' => 'Ditolak'] as $k => $v)
        <a class="chip @if($status === $k) on @endif" href="{{ route('admin.laporan.index', ['status' => $k]) }}">{{ $v }}</a>
    @endforeach
</div>
@if($laporans->isEmpty())
    <div class="empty">Belum ada laporan{{ $status ? ' dengan status ini' : '' }}.</div>
@else
<div class="card tbl-wrap"><table>
    <thead><tr><th>Foto</th><th>Barang</th><th>Jenis</th><th>Pelapor</th><th>Status</th><th>Masuk</th><th></th></tr></thead>
    <tbody>@foreach($laporans as $l)
        <tr>
            <td>@if($l->foto_utama_url)<img class="mini" src="{{ $l->foto_utama_url }}" alt="">@else<div class="mini"></div>@endif</td>
            <td><strong>{{ $l->nama_barang }}</strong><div class="meta">{{ $l->kategori->getNama() }}</div></td>
            <td><span class="badge b-{{ $l->jenis }}">{{ ucfirst($l->jenis) }}</span></td>
            <td>{{ $l->mahasiswa->nama }}<div class="meta">{{ $l->mahasiswa->nim }}</div></td>
            <td><span class="badge b-{{ $l->status }}">{{ ucfirst($l->status) }}</span></td>
            <td>{{ $l->created_at->translatedFormat('d M Y H:i') }}</td>
            <td><a class="btn btn-line btn-sm" href="{{ route('admin.laporan.show', $l) }}">Periksa</a></td>
        </tr>
    @endforeach</tbody>
</table></div>
{{ $laporans->links('partials.pager') }}
@endif
@endsection
