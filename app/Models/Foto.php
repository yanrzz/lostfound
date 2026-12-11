<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Foto extends Model
{
    public const FORMAT_DIIZINKAN = ['jpg', 'jpeg', 'png'];

    public const UKURAN_MAKS_KB = 2048;

    protected $fillable = [
        'laporan_id',
        'nama_file',
        'ukuran',
        'format',
    ];

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }

    /**
     * Mengambil URL foto dari storage public.
     */
    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->url(
            'foto/' . $this->nama_file
        );
    }
}