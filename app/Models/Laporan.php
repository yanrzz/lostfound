<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/**
 * Kelas induk Laporan.
 * Turunan: LaporanBarangHilang dan LaporanBarangDitemukan.
 */
class Laporan extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_TERVALIDASI = 'tervalidasi';
    public const STATUS_DITOLAK = 'ditolak';

    protected $table = 'laporans';

    protected $fillable = [
        'mahasiswa_id',
        'kategori_id',
        'jenis',
        'nama_barang',
        'deskripsi',
        'lokasi',
        'waktu',
        'status',
        'diverifikasi_oleh',
    ];

    protected function casts(): array
    {
        return [
            'waktu' => 'datetime',
        ];
    }

    /**
     * Polimorfisme berdasarkan jenis laporan.
     */
    public function newFromBuilder($attributes = [], $connection = null)
    {
        $attributes = (array) $attributes;

        $kelas = match ($attributes['jenis'] ?? null) {
            'hilang' => LaporanBarangHilang::class,
            'ditemukan' => LaporanBarangDitemukan::class,
            default => static::class,
        };

        $model = new $kelas;

        $model->exists = true;
        $model->setRawAttributes($attributes, true);
        $model->setConnection(
            $connection ?: $this->getConnectionName()
        );

        $model->fireModelEvent('retrieved', false);

        return $model;
    }

    /**
     * Metode yang dapat di-override oleh kelas turunan.
     */
    public function tampilkanDetail(): string
    {
        return 'Detail laporan';
    }

    public function validasiKelengkapan(): bool
    {
        foreach (
            ['nama_barang', 'deskripsi', 'lokasi', 'waktu', 'kategori_id']
            as $kolom
        ) {
            if (blank($this->{$kolom})) {
                return false;
            }
        }

        return true;
    }

    public function ubahStatus(
        string $status,
        ?int $adminId = null
    ): void {
        $this->update([
            'status' => $status,
            'diverifikasi_oleh' => $adminId,
        ]);
    }

    // =========================
    // RELASI
    // =========================

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(
            Mahasiswa::class,
            'mahasiswa_id'
        );
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(
            Kategori::class,
            'kategori_id'
        );
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(
            Foto::class,
            'laporan_id'
        );
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(
            Admin::class,
            'diverifikasi_oleh'
        );
    }

    // =========================
    // ACCESSOR FOTO UTAMA
    // =========================

    public function getFotoUtamaUrlAttribute(): ?string
    {
        $foto = $this->fotos()->first();

        return $foto ? $foto->url : null;
    }

    // =========================
    // SCOPE
    // =========================

    public function scopeTampil(Builder $q): Builder
    {
        return $q->where(
            'status',
            self::STATUS_TERVALIDASI
        );
    }

    public function scopeCari(
        Builder $q,
        string $kataKunci
    ): Builder {
        $like = '%' . $kataKunci . '%';

        return $q->where(function (Builder $w) use ($like) {
            $w->where('nama_barang', 'like', $like)
                ->orWhereHas(
                    'kategori',
                    fn(Builder $k) => $k->where(
                        'nama_kategori',
                        'like',
                        $like
                    )
                );
        });
    }

    // =========================
    // HAPUS LAPORAN DAN FOTO
    // =========================

    public function hapusBeserta(): void
    {
        foreach ($this->fotos as $foto) {
            Storage::disk('public')->delete(
                'foto/' . $foto->nama_file
            );
        }

        $this->delete();
    }
}