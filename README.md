# Aplikasi Barang Hilang & Ditemukan di Kampus (Laravel 12)

Implementasi UI/aplikasi berdasarkan SRS (use case B.1, activity diagram B.2–B.12, class diagram D.1) dan ERD hasil diskusi Pertemuan 6.

## Menjalankan
```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite        # (Windows: type nul > database\database.sqlite)
php artisan migrate:fresh --seed
php artisan storage:link              # agar foto unggahan bisa diakses
php artisan serve
```
Buka http://127.0.0.1:8000 · Admin: http://127.0.0.1:8000/admin/login
Akun awal: `admin` / `admin123` (ganti di `database/seeders/DatabaseSeeder.php` sebelum dipakai sungguhan).

Tanpa Vite/npm: seluruh gaya ada di `public/css/app.css`.

## Pemetaan SRS → kode
| Use case (SRS) | Route | Controller@method |
|---|---|---|
| 4.1/4.2 Buat laporan hilang/ditemukan (+4.3 foto & deskripsi) | `GET/POST /lapor/{jenis}` | LaporanController@buat, simpan |
| 4.4/4.5 Daftar barang | `GET /barang/{jenis}` | LaporanController@daftar |
| 4.6 Cari nama/kategori | `GET /cari?q=` | LaporanController@cari |
| 4.7 Detail laporan | `GET /laporan/{id}` | LaporanController@detail |
| 4.8 Hubungi pembuat laporan | `GET /laporan/{id}/kontak` | LaporanController@kontak |
| 4.9 Login admin | `GET/POST /admin/login` | Admin\AuthController |
| 4.10 Laporan masuk | `GET /admin/laporan` | Admin\LaporanController@index |
| 4.11 Verifikasi/Tolak/Hapus | `POST …/verifikasi`, `POST …/tolak`, `DELETE …` | Admin\LaporanController |

Aturan bisnis: hanya laporan `tervalidasi` tampil publik; kontak hanya muncul lewat "Hubungi Pembuat Laporan"; semua kolom + minimal 1 foto wajib; area admin dilindungi middleware `EnsureAdmin`.


## Role & Database
Dua role sesuai SRS 2.3 (Kelas Pengguna) dan 5.3 (Keamanan):

| Role | ID | Akses | Login |
|---|---|---|---|
| `admin` | 1 | Dashboard, laporan masuk, verifikasi/tolak/hapus | username + password |
| `mahasiswa` | 2 | Buat laporan, lihat daftar/detail, cari, hubungi pembuat laporan | tidak perlu login |

Implementasi: tabel `roles` + tabel `users` (`role_id`), model `User` (induk) -> `Admin` / `Mahasiswa` (otomatis terfilter & terisi role).
Route admin dilindungi `->middleware('role:admin')` (`App\Http\Middleware\CekRole`), plus Gate `kelola-laporan`.

```
roles (id, nama, keterangan)
  1 ─── * users (id, role_id, nama, nim*, kontak*, username*, password*)      * = nullable (khusus role tertentu)
              1 ─── * laporans (mahasiswa_id -> users)         pelapor/penemu
              1 ─── * laporans (diverifikasi_oleh -> users)    admin pemroses
kategoris 1 ─── * laporans (kategori_id)
laporans  1 ─── * fotos (laporan_id)
```
Jalankan tes: `php artisan test` (termasuk `tests/Feature/RoleAksesTest.php`).
