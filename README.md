# Sistem Informasi Arsip IFK
Dinas Kesehatan Kabupaten Malang

## Requirements
- PHP 8.3+
- MySQL
- Composer
- Node.js (untuk Vite, jika diperlukan)

## Setup
1. Clone / buka project
2. Copy environment:
   - Jika belum ada `.env`, lakukan: `copy .env.example .env`
3. Konfigurasi `.env`:
   - `APP_NAME="Sistem Arsip IFK"`
   - `DB_DATABASE=db_arsip_ifk`
   - `FILESYSTEM_DISK=local`

4. Generate key:
   - `php artisan key:generate`

5. Jalankan migrasi:
   - `php artisan migrate --force`

6. Seed data:
   - `php artisan db:seed --force`

7. Storage link (wajib disebut sesuai requirement):
   - `php artisan storage:link`

> Catatan: file arsip disimpan di disk `local` dan diunduh via route Controller (bukan URL publik). Perintah `storage:link` tetap disertakan untuk kebutuhan umum Laravel.

## Default Login Credentials
- Admin
  - Username: `admin`
  - Password: `admin123`
- Staf
  - Username: `staf01`
  - Password: `staf123`

## Command ringkas
- `php artisan migrate --force`
- `php artisan db:seed --force`
- `php artisan storage:link`

## Fitur Utama
- Auth manual via session berbasis `username`
- CRUD Arsip (Admin)
- Kelola Kategori (Admin)
- Manajemen Pengguna (Admin)
- Backup arsip lama (> 1 tahun) ke tabel `backup_arsips`
- Laporan dan print

