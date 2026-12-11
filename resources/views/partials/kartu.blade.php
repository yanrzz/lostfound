{{-- Kartu satu laporan --}}

<a class="card item" href="{{ route('laporan.detail', $laporan) }}">

    <div class="thumb">

        @if ($laporan->foto_utama_url)
            <img src="{{ $laporan->foto_utama_url }}" alt="Foto {{ $laporan->nama_barang }}" loading="lazy"
                onerror="this.style.display='none'">
        @else
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <rect x="3" y="4" width="18" height="16" rx="2" />
                <circle cx="9" cy="10" r="2" />
                <path d="m21 16-5-5-8 8" />
            </svg>
        @endif

    </div>

    <div class="body">

        <div>
            <span class="badge b-{{ $laporan->jenis }}">
                {{ $laporan->jenis === 'hilang' ? 'Hilang' : 'Ditemukan' }}
            </span>

            <span class="badge b-kat">
                {{ $laporan->kategori->getNama() }}
            </span>
        </div>

        <h3>{{ $laporan->nama_barang }}</h3>

        <div class="meta">
            <span>{{ $laporan->tampilkanDetail() }}</span>
        </div>

    </div>

</a>
