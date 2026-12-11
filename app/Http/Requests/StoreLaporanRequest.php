<?php

namespace App\Http\Requests;

use App\Models\Foto;
use Illuminate\Foundation\Http\FormRequest;

/** REQ-4.1.4 / 4.2.4 / 4.3.3: validasi kelengkapan data sebelum laporan disimpan. */
class StoreLaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_barang' => ['required', 'string', 'max:100'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'lokasi' => ['required', 'string', 'max:150'],
            'waktu' => ['required', 'date', 'before_or_equal:now'],
            'foto' => ['required', 'array', 'min:1', 'max:5'],
            'foto.*' => [
                'image',
                'mimes:' . implode(',', Foto::FORMAT_DIIZINKAN),
                'max:' . Foto::UKURAN_MAKS_KB,
            ],
            'nama' => ['required', 'string', 'max:100'],
            'nim' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9]+$/'],
            'kontak' => ['required', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'exists' => ':attribute tidak valid.',
            'max.string' => ':attribute maksimal :max karakter.',
            'waktu.date' => 'Format waktu tidak valid.',
            'waktu.before_or_equal' => 'Waktu tidak boleh di masa depan.',
            'foto.required' => 'Minimal satu foto barang wajib diunggah.',
            'foto.min' => 'Minimal satu foto barang wajib diunggah.',
            'foto.max' => 'Maksimal 5 foto per laporan.',
            'foto.*.image' => 'Berkas harus berupa gambar.',
            'foto.*.mimes' => 'Format foto harus JPG atau PNG.',
            'foto.*.max' => 'Ukuran tiap foto maksimal ' . (Foto::UKURAN_MAKS_KB / 1024) . ' MB.',
            'foto.*.uploaded' => 'Foto gagal diunggah (periksa ukuran berkas).',
            'nim.regex' => 'NIM hanya boleh berisi huruf dan angka.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_barang' => 'Nama barang',
            'kategori_id' => 'Kategori',
            'deskripsi' => 'Deskripsi',
            'lokasi' => 'Lokasi',
            'waktu' => 'Waktu',
            'nama' => 'Nama pelapor',
            'nim' => 'NIM',
            'kontak' => 'Kontak',
        ];
    }
}
