@extends('layouts.app')
@php $judul = $jenis === 'hilang' ? 'Daftar Barang Hilang' : 'Daftar Barang Ditemukan'; @endphp
@section('title', $judul)
@section('content')
<div class="sec-head">
    <div>
        <h1 class="page">{{ $judul }}</h1>
        <p class="sub">{{ $jenis === 'hilang' ? 'Periksa apakah barang yang Anda temukan cocok dengan salah satu laporan.' : 'Kenali barang milik Anda dan hubungi penemunya.' }}</p>
    </div>
    <a class="btn btn-brand" href="{{ route('laporan.buat', $jenis) }}">+ Buat Laporan</a>
</div>

<div class="chips" aria-label="Filter kategori">
    <a class="chip @unless(request('kategori')) on @endunless" href="{{ route('laporan.daftar', $jenis) }}">Semua</a>
    @foreach($kategoris as $kat)
        <a class="chip @if(request('kategori') == $kat->id) on @endif" href="{{ route('laporan.daftar', [$jenis, 'kategori' => $kat->id]) }}">{{ $kat->nama_kategori }}</a>
    @endforeach
</div>

@if($laporans->isEmpty())
    <div class="empty">Belum ada data {{ $jenis === 'hilang' ? 'barang hilang' : 'barang ditemukan' }}@if(request('kategori')) pada kategori ini @endif.</div>
@else
    <div class="grid">@foreach($laporans as $laporan) @include('partials.kartu') @endforeach</div>
    {{ $laporans->links('partials.pager') }}
@endif
@endsection
