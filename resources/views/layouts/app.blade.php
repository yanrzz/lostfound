<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@php $adminLogin = auth()->check() && auth()->user()->isAdmin(); @endphp
<header class="site-head">
    <div class="wrap">
        <a class="brand" href="{{ route('beranda') }}">
            <span class="logo">LF</span><span>Barang Hilang &amp; Ditemukan</span>
        </a>
        <nav class="nav" aria-label="Menu utama">
            <a href="{{ route('beranda') }}" @class(['on' => request()->routeIs('beranda')])>Beranda</a>
            <a href="{{ route('laporan.daftar', 'hilang') }}" @class(['on' => request()->is('barang/hilang')])>Barang Hilang</a>
            <a href="{{ route('laporan.daftar', 'ditemukan') }}" @class(['on' => request()->is('barang/ditemukan')])>Barang Ditemukan</a>
            <a href="{{ route('cari') }}" @class(['on' => request()->routeIs('cari')])>Cari</a>
            <a href="{{ route('bantuan') }}" @class(['on' => request()->routeIs('bantuan')])>Bantuan</a>
            @if($adminLogin)
                <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
            @else
                <a href="{{ route('admin.login') }}">Login Admin</a>
            @endif
        </nav>
    </div>
</header>

@if($adminLogin && request()->is('admin*'))
<div class="admin-bar">
    <div class="wrap">
        <span>Masuk sebagai <strong>{{ auth()->user()->nama }}</strong></span>
        <a href="{{ route('admin.dashboard') }}">Ringkasan</a>
        <a href="{{ route('admin.laporan.index') }}">Laporan Masuk</a>
        <form method="post" action="{{ route('admin.logout') }}" style="margin-left:auto">
            @csrf <button class="btn btn-line btn-sm" type="submit">Keluar</button>
        </form>
    </div>
</div>
@endif

<main>
    <div class="wrap">
        @if(session('success')) <div class="flash success" role="status">{{ session('success') }}</div> @endif
        @if(session('error')) <div class="flash error" role="alert">{{ session('error') }}</div> @endif
        @yield('content')
    </div>
</main>

<footer class="site-foot">
    <div class="wrap">Aplikasi Barang Hilang &amp; Ditemukan di Kampus · Informatika B24 · Universitas Sulawesi Barat · 2026</div>
</footer>
@stack('scripts')
</body>
</html>
