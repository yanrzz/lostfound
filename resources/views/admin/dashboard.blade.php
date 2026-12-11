@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<h1 class="page">Dashboard Admin</h1>
<p class="sub">Ringkasan laporan yang masuk.</p>
<div class="stats">
    <a class="card stat" href="{{ route('admin.laporan.index', ['status' => 'menunggu']) }}"><b>{{ $jumlah['menunggu'] }}</b><span>Menunggu verifikasi</span></a>
    <a class="card stat" href="{{ route('admin.laporan.index', ['status' => 'tervalidasi']) }}"><b>{{ $jumlah['tervalidasi'] }}</b><span>Tervalidasi</span></a>
    <a class="card stat" href="{{ route('admin.laporan.index', ['status' => 'ditolak']) }}"><b>{{ $jumlah['ditolak'] }}</b><span>Ditolak</span></a>
</div>
<div class="sec-head"><h2>Menunggu verifikasi</h2><a href="{{ route('admin.laporan.index') }}">Semua laporan →</a></div>
@if($terbaru->isEmpty())
    <div class="empty">Tidak ada laporan yang menunggu verifikasi.</div>
@else
<div class="card tbl-wrap"><table>
    <thead><tr><th>Barang</th><th>Jenis</th><th>Kategori</th><th>Masuk</th><th></th></tr></thead>
    <tbody>@foreach($terbaru as $l)
        <tr><td>{{ $l->nama_barang }}</td>
            <td><span class="badge b-{{ $l->jenis }}">{{ ucfirst($l->jenis) }}</span></td>
            <td>{{ $l->kategori->getNama() }}</td>
            <td>{{ $l->created_at->diffForHumans() }}</td>
            <td><a class="btn btn-line btn-sm" href="{{ route('admin.laporan.show', $l) }}">Periksa</a></td></tr>
    @endforeach</tbody>
</table></div>
@endif
@endsection
