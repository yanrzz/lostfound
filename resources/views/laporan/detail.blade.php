@extends('layouts.app')
@section('title', $laporan->nama_barang)
@section('content')
<p><a href="{{ route('laporan.daftar', $laporan->jenis) }}">← Kembali ke daftar</a></p>
<div class="detail">
    <div class="gallery">
        <div class="main">
            @if($laporan->fotos->isNotEmpty())
                <img id="foto-utama" src="{{ $laporan->fotos->first()->url }}" alt="Foto {{ $laporan->nama_barang }}">
            @else
                <span style="color:#8a97ab">Tidak ada foto</span>
            @endif
        </div>
        @if($laporan->fotos->count() > 1)
            <div class="thumbs">
                @foreach($laporan->fotos as $i => $foto)
                    <img src="{{ $foto->url }}" alt="Foto {{ $i + 1 }}" class="{{ $i === 0 ? 'on' : '' }}" onclick="ganti(this)">
                @endforeach
            </div>
        @endif
    </div>

    <div class="card info">
        <span class="badge b-{{ $laporan->jenis }}">{{ $laporan->jenis === 'hilang' ? 'Barang Hilang' : 'Barang Ditemukan' }}</span>
        <h1>{{ $laporan->nama_barang }}</h1>
        <dl class="kv">
            <dt>Kategori</dt><dd>{{ $laporan->kategori->getNama() }}</dd>
            <dt>Deskripsi</dt><dd>{!! nl2br(e($laporan->deskripsi)) !!}</dd>
            <dt>Lokasi</dt><dd>{{ $laporan->lokasi }}</dd>
            <dt>{{ $laporan->jenis === 'hilang' ? 'Waktu hilang' : 'Waktu ditemukan' }}</dt><dd>{{ $laporan->waktu->translatedFormat('d F Y, H:i') }}</dd>
            <dt>Dilaporkan</dt><dd>{{ $laporan->created_at->diffForHumans() }}</dd>
        </dl>

        @if($tampilKontak)
            <div class="kontak-box" role="region" aria-label="Kontak pembuat laporan">
                {{ $laporan->jenis === 'hilang' ? 'Pelapor' : 'Penemu' }}: {{ $laporan->mahasiswa->nama }}
                <strong>{{ $laporan->mahasiswa->kontak }}</strong>
                <small>Hubungi dengan sopan dan pastikan kecocokan barang sebelum bertemu.</small>
            </div>
        @else
            <div class="actions">
                <a class="btn btn-primary" href="{{ route('laporan.kontak', $laporan) }}">Hubungi Pembuat Laporan</a>
            </div>
        @endif
    </div>
</div>
@push('scripts')
<script>
function ganti(el){document.getElementById('foto-utama').src=el.src;document.querySelectorAll('.thumbs img').forEach(i=>i.classList.remove('on'));el.classList.add('on');}
</script>
@endpush
@endsection
