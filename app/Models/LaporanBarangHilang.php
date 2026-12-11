<?php

namespace App\Models;

class LaporanBarangHilang extends Laporan
{
    public function tampilkanDetail(): string
    {
        return 'Hilang di ' . $this->lokasi . ', ' . $this->waktu->translatedFormat('d F Y H:i');
    }
}
