@extends('layouts.app')
@php $hilang = $jenis === 'hilang'; @endphp
@section('title', $hilang ? 'Lapor Barang Hilang' : 'Lapor Barang Ditemukan')
@section('content')
<h1 class="page">{{ $hilang ? 'Laporkan Barang Hilang' : 'Laporkan Barang Ditemukan' }}</h1>
<p class="sub">Semua kolom wajib diisi. Laporan akan tampil setelah diverifikasi admin.</p>

<form class="card form-card" method="post" action="{{ route('laporan.simpan', $jenis) }}" enctype="multipart/form-data" novalidate>
    @csrf
    @if($errors->any())
        <div class="err-sum" role="alert"><strong>Data belum lengkap:</strong>
            <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <h2 class="fieldset-t">Data barang</h2>
    <div class="field @error('nama_barang') has-err @enderror">
        <label for="nama_barang">Nama barang</label>
        <input id="nama_barang" type="text" name="nama_barang" value="{{ old('nama_barang') }}" maxlength="100" placeholder="mis. Dompet kulit hitam" required>
        @error('nama_barang')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field @error('kategori_id') has-err @enderror">
        <label for="kategori_id">Kategori</label>
        <select id="kategori_id" name="kategori_id" required>
            <option value="">— Pilih kategori —</option>
            @foreach($kategoris as $k)
                <option value="{{ $k->id }}" @selected(old('kategori_id') == $k->id)>{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
        @error('kategori_id')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field @error('deskripsi') has-err @enderror">
        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" maxlength="2000" placeholder="Ciri-ciri khusus: warna, merek, isi, goresan, dll." required>{{ old('deskripsi') }}</textarea>
        @error('deskripsi')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field @if($errors->has('foto') || $errors->has('foto.*')) has-err @endif">
        <label for="foto">Foto barang</label>
        <input id="foto" type="file" name="foto[]" accept="image/png,image/jpeg" multiple required>
        <div class="hint">JPG/PNG, maks. 2 MB per foto, hingga 5 foto. Di ponsel Anda bisa langsung memakai kamera.</div>
        @error('foto')<div class="err">{{ $message }}</div>@enderror
        @foreach($errors->get('foto.*') as $pesan)<div class="err">{{ $pesan[0] }}</div>@endforeach
        <div class="preview" id="preview"></div>
    </div>

    <h2 class="fieldset-t">{{ $hilang ? 'Lokasi & waktu kehilangan' : 'Lokasi & waktu ditemukan' }}</h2>
    <div class="row2">
        <div class="field @error('lokasi') has-err @enderror">
            <label for="lokasi">Lokasi</label>
            <input id="lokasi" type="text" name="lokasi" value="{{ old('lokasi') }}" maxlength="150" placeholder="mis. Kantin Fakultas Teknik" required>
            @error('lokasi')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field @error('waktu') has-err @enderror">
            <label for="waktu">Waktu</label>
            <input id="waktu" type="datetime-local" name="waktu" value="{{ old('waktu') }}" max="{{ now()->format('Y-m-d\TH:i') }}" required>
            @error('waktu')<div class="err">{{ $message }}</div>@enderror
        </div>
    </div>

    <h2 class="fieldset-t">Data pelapor</h2>
    <div class="row2">
        <div class="field @error('nama') has-err @enderror">
            <label for="nama">Nama</label>
            <input id="nama" type="text" name="nama" value="{{ old('nama') }}" maxlength="100" required>
            @error('nama')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field @error('nim') has-err @enderror">
            <label for="nim">NIM</label>
            <input id="nim" type="text" name="nim" value="{{ old('nim') }}" maxlength="20" placeholder="mis. D0224310" required>
            @error('nim')<div class="err">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="field @error('kontak') has-err @enderror">
        <label for="kontak">Kontak (WhatsApp / email)</label>
        <input id="kontak" type="text" name="kontak" value="{{ old('kontak') }}" maxlength="100" required>
        <div class="hint">Hanya tampil ke pengguna lain saat mereka menekan “Hubungi Pembuat Laporan”.</div>
        @error('kontak')<div class="err">{{ $message }}</div>@enderror
    </div>

    <div class="actions">
        <button class="btn btn-brand" type="submit">Simpan Laporan</button>
        <a class="btn btn-line" href="{{ route('beranda') }}">Batal</a>
    </div>
</form>
@push('scripts')
<script>
document.getElementById('foto').addEventListener('change', function () {
    const box = document.getElementById('preview'); box.innerHTML = '';
    [...this.files].slice(0, 5).forEach(f => { const i = new Image(); i.src = URL.createObjectURL(f); i.alt = f.name; box.appendChild(i); });
});
</script>
@endpush
@endsection
