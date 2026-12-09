# Panduan Deploy SIAKAD STIT Darul Ilmi Tasikmalaya (Laravel 13 + MySQL) di XAMPP & cPanel

## 1. Persiapan Lokal (XAMPP PHP 8.3+ & MySQL)
1. Ekstrak folder `siakad-stit-darul-ilmi` ke `C:\xampp\htdocs\siakad-stit-darul-ilmi`.
2. Pastikan logo kampus berada di `public/assets/logo.png`.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`), buat database baru bernama:
   `siakad_stit_darul_ilmi`
4. Salin `.env.example` menjadi `.env` (konfigurasi default sudah mengarah ke MySQL XAMPP `127.0.0.1:3306` user `root` tanpa password).
5. Jalankan perintah berikut di terminal folder proyek:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   ```
6. Akses aplikasi langsung melalui Apache XAMPP (`.htaccess` sudah otomatis mengarahkan ke `public/`):
   `http://localhost/siakad-stit-darul-ilmi`

## 2. Akun Demo Default (Password: `password123`)
- **Admin**: `admin.siakad` / `ADM-001` / `admin@stitdarulilmi.ac.id`
- **Operator FTK**: `operator.ftk` / `OPR-FTK-01`
- **Dosen**: `cecep.hidayat` / NIDN `0415088201`
- **Mahasiswa**: `ahmad.fauzan` / NIM `202401001`

## 3. Deploy ke cPanel Hosting
1. Upload seluruh file ke folder aplikasi di cPanel dan arahkan Document Root ke `/public` (atau gunakan `.htaccess` root yang sudah tersedia).
2. Buat database MySQL & user di cPanel, lalu sesuaikan `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, dan `APP_URL` di `.env`.
3. Jalankan `php artisan migrate --seed --force` dan `php artisan config:cache`.
