# Cleaning Monitor (Gracia Pharmindo)

Aplikasi monitoring pekerjaan Cleaning Service berbasis **Laravel 12 + Blade + Tailwind CSS v4**.
Cleaning Service (CS) mengisi form harian beserta foto *before/after*, dan Admin memonitor
log, rekap bulanan, serta dashboard performa.

## Fitur

- **Login** dengan 2 role: `admin` dan `cs`.
- **Admin**
  - CRUD akun user (`/admin/users`)
  - Lihat log harian + filter (cleaner, bulan, tahun, tipe, lokasi) — `/admin/cleaning-logs`
  - Monthly Report / rekap kebersihan per lokasi per hari — `/admin/monthly-report`
  - Dashboard: jumlah log per cleaner per bulan & total waktu kerja — `/admin/dashboard`
- **CS**: hanya mengirim form log kebersihan (kamera/galeri, dropdown lokasi bertingkat) — `/cs/logs/create`

## Stack & Database

- Laravel 12, PHP 8.2, Blade, Tailwind CSS v4 (Vite)
- Database **SQLite** (zero-config, file di `database/database.sqlite`)
- Upload foto disimpan di `storage/app/public` (di-symlink ke `public/storage`)

## Menjalankan

```bash
composer install
npm install && npm run build      # atau: npm run dev (mode watch)
php artisan migrate:fresh --seed  # buat tabel + data contoh
php artisan storage:link          # sekali saja
php artisan serve
```

Buka http://127.0.0.1:8000

## Akun demo (password semua: `password`)

| Role  | Username |
|-------|----------|
| Admin | `spv`    |
| CS    | `iman`, `agung`, `tete`, `yuyun` |

## Struktur data

- `users` — `name`, `username` (unik), `role` (admin/cs), `password`
- `location_types` — tipe lokasi (Area Luar, Area Dalam, Sampah, Toilet, Lain-Lain)
- `locations` — lokasi detail, milik 1 tipe
- `cleaning_logs` — `user_id`, `cleaner_name`, `location_id`, `location_type_id`,
  `start_time`, `end_time`, `image_before_path`, `image_after_path`, `notes`
# cleaning
