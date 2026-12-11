<?php

namespace App\Models;

class LaporanBarangDitemukan extends Laporan
{
    public function tampilkanDetail(): string
    {
        return 'Ditemukan di ' . $this->lokasi . ', ' . $this->waktu->translatedFormat('d F Y H:i');
    }
}
