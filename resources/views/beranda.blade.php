@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<section class="hero">
    <h1>Kehilangan atau menemukan barang di kampus?</h1>
    <p>Satu tempat untuk melapor dan mencari, tidak lagi tertimbun di grup WhatsApp.</p>
    <div class="cta">
        <a class="btn btn-primary" href="{{ route('laporan.buat', 'hilang') }}">Saya Kehilangan Barang</a>
        <a class="btn btn-ghost" href="{{ route('laporan.buat', 'ditemukan') }}">Saya Menemukan Barang</a>
    </div>
    <form class="searchbar" action="{{ route('cari') }}" method="get" role="search">
        <input type="search" name="q" placeholder="Cari nama barang atau kategori…" aria-label="Kata kunci">
        <button class="btn btn-primary" type="submit">Cari</button>
    </form>
</section>

<div class="sec-head"><h2>Barang Hilang Terbaru</h2><a href="{{ route('laporan.daftar', 'hilang') }}">Lihat semua →</a></div>
@if($hilang->isEmpty())
    <div class="empty">Belum ada data barang hilang.</div>
@else
    <div class="grid">@foreach($hilang as $laporan) @include('partials.kartu') @endforeach</div>
@endif

<div class="sec-head"><h2>Barang Ditemukan Terbaru</h2><a href="{{ route('laporan.daftar', 'ditemukan') }}">Lihat semua →</a></div>
@if($ditemukan->isEmpty())
    <div class="empty">Belum ada data barang ditemukan.</div>
@else
    <div class="grid">@foreach($ditemukan as $laporan) @include('partials.kartu') @endforeach</div>
@endif
@endsection
