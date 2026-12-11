@extends('layouts.app')
@section('title', 'Periksa Laporan')
@section('content')
<p><a href="{{ route('admin.laporan.index') }}">← Kembali ke laporan masuk</a></p>
<div class="detail">
    <div class="gallery">
        @forelse($laporan->fotos as $foto)
            <div class="main"><img src="{{ $foto->url }}" alt="Foto {{ $loop->iteration }}"></div>
        @empty
            <div class="main"><span style="color:#8a97ab">Tidak ada foto</span></div>
        @endforelse
    </div>
    <div class="card info">
        <span class="badge b-{{ $laporan->jenis }}">{{ $laporan->jenis === 'hilang' ? 'Barang Hilang' : 'Barang Ditemukan' }}</span>
        <span class="badge b-{{ $laporan->status }}">{{ ucfirst($laporan->status) }}</span>
        <h1>{{ $laporan->nama_barang }}</h1>
        <dl class="kv">
            <dt>Kategori</dt><dd>{{ $laporan->kategori->getNama() }}</dd>
            <dt>Deskripsi</dt><dd>{!! nl2br(e($laporan->deskripsi)) !!}</dd>
            <dt>Lokasi</dt><dd>{{ $laporan->lokasi }}</dd>
            <dt>Waktu</dt><dd>{{ $laporan->waktu->translatedFormat('d F Y, H:i') }}</dd>
            <dt>Pelapor</dt><dd>{{ $laporan->mahasiswa->nama }} ({{ $laporan->mahasiswa->nim }})</dd>
            <dt>Kontak</dt><dd>{{ $laporan->mahasiswa->kontak }}</dd>
            @if($laporan->admin)<dt>Diproses oleh</dt><dd>{{ $laporan->admin->nama }}</dd>@endif
        </dl>
        <div class="actions">
            @if($laporan->status !== 'tervalidasi')
            <form method="post" action="{{ route('admin.laporan.verifikasi', $laporan) }}">@csrf
                <button class="btn btn-ok" type="submit">Verifikasi</button></form>
            @endif
            @if($laporan->status !== 'ditolak')
            <form method="post" action="{{ route('admin.laporan.tolak', $laporan) }}">@csrf
                <button class="btn btn-warn" type="submit">Tolak</button></form>
            @endif
            <form method="post" action="{{ route('admin.laporan.hapus', $laporan) }}" onsubmit="return confirm('Hapus laporan ini secara permanen?')">@csrf @method('DELETE')
                <button class="btn btn-danger" type="submit">Hapus</button></form>
        </div>
    </div>
</div>
@endsection
