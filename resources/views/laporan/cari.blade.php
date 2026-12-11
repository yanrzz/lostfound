@extends('layouts.app')
@section('title', 'Cari Barang')
@section('content')
<h1 class="page">Cari Barang</h1>
<p class="sub">Masukkan nama atau kategori barang (mis. “dompet”, “elektronik”).</p>
<form class="card" style="padding:16px;display:flex;gap:10px;margin-bottom:24px" action="{{ route('cari') }}" method="get" role="search">
    <input type="search" name="q" value="{{ $q }}" placeholder="Nama atau kategori barang…" aria-label="Kata kunci" autofocus>
    <button class="btn btn-brand" type="submit">Cari</button>
</form>

@if($hasil !== null)
    @if($hasil->isEmpty())
        <div class="empty"><strong>Barang tidak ditemukan.</strong><br>Tidak ada laporan untuk “{{ $q }}”. Coba kata kunci lain atau <a href="{{ route('laporan.buat', 'hilang') }}">buat laporan baru</a>.</div>
    @else
        <p class="sub">{{ $hasil->total() }} hasil untuk “{{ $q }}”</p>
        <div class="grid">@foreach($hasil as $laporan) @include('partials.kartu') @endforeach</div>
        {{ $hasil->links('partials.pager') }}
    @endif
@endif
@endsection
