# Sulteng Trip

Website travel khusus Sulawesi Tengah: panduan wisata, direktori destinasi, dan pemesanan paket tur dengan pembayaran simulasi (Midtrans sandbox). Proyek portofolio.

- Desain (Opsi C "Cerah & Ringan"): https://claude.ai/artifact/7Af6zeji663KLc2HYiUDNz
- Spesifikasi: https://claude.ai/artifact/U6CZZS9eLw2zWy4JfoZPAx

## Stack

- Laravel 13 (PHP 8.3+)
- Filament 5 untuk panel admin di `/admin`
- Blade + Tailwind CSS 4 + Alpine.js untuk halaman publik
- `spatie/laravel-translatable` untuk konten dua bahasa (Indonesia dan Inggris)
- Midtrans Snap mode sandbox untuk pembayaran

## Menjalankan secara lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

Buka http://localhost:8000/admin dan masuk dengan `ADMIN_EMAIL` / `ADMIN_PASSWORD` dari `.env` (bawaan: `admin@sultengtrip.test` / `password`, hanya untuk pengembangan).

Isi `MIDTRANS_SERVER_KEY` dan `MIDTRANS_CLIENT_KEY` dengan kunci dari dashboard sandbox Midtrans untuk mencoba pembayaran.

## Data contoh

Seeder mengisi 13 kabupaten/kota, 3 kategori, 9 destinasi, dan 3 paket tur beserta jadwalnya. Deskripsi, harga, dan jadwal adalah contoh dan perlu diganti sebelum situs dipublikasikan.

## Pengujian

```bash
php artisan test
```

## Status

- [x] Fondasi: database, model, seeder, panel admin
- [ ] Halaman publik (beranda, destinasi, paket, panduan)
- [ ] Pemesanan dan pembayaran sandbox
- [ ] Deploy
