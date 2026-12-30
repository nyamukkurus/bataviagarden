# BataviaGarden Laravel

Full-stack Laravel Blade + Tailwind CSS untuk BataviaGarden dengan PostgreSQL Supabase.

## Struktur utama

- `app/Models`: Produk, Pesanan, ItemPesanan, PesanKontak
- `app/Http/Controllers`: BerandaController, ProdukController, KeranjangController, CheckoutController
- `routes/web.php`: route landing, produk, keranjang, checkout, kontak, terima kasih
- `resources/views`: layout Blade dan halaman landing, produk, keranjang, checkout, terima kasih
- `resources/css/app.css`: Tailwind CSS v4 dan tema botanical
- `resources/js/app.js`: menu mobile, toast flash, pencarian produk
- `public/assets/img`: lokasi aset gambar proyek

## Konfigurasi Supabase

Salin `.env.example` menjadi `.env`, jalankan `php artisan key:generate`, lalu isi:

- `DB_HOST`: host PostgreSQL Supabase
- `DB_PORT`: 5432
- `DB_DATABASE`: database Supabase, biasanya `postgres`
- `DB_USERNAME`: username PostgreSQL Supabase
- `DB_PASSWORD`: password database
- `DB_SSLMODE=require`
- `APP_URL`: URL aplikasi lokal atau produksi
- `APP_KEY`: dibuat oleh `php artisan key:generate`

Tidak ada migration produksi yang dijalankan. Tabel dan RPC Supabase sudah ada.

## Session serverless

`.env.example` memakai `SESSION_DRIVER=cookie` agar aman untuk serverless/Vercel. Alternatif `SESSION_DRIVER=database` membutuhkan tabel `sessions` yang tersedia dan connection database yang stabil. Jangan memakai `file` untuk transaksi serverless.

## EmailJS/Mail stub

Checkout memiliki stub notifikasi opsional. Isi `EMAILJS_PUBLIC_KEY`, `EMAILJS_SERVICE_ID`, dan `EMAILJS_TEMPLATE_ID` jika ingin mengaktifkan integrasi. Stub saat ini tidak memblokir alur checkout.

## Jalankan lokal

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan serve
npm run dev
```

Untuk build produksi:

```bash
npm run build
```

## Deploy

GitHub Pages tidak cocok untuk aplikasi Laravel server-side. Gunakan Vercel/host PHP Laravel dengan PHP runtime adapter, environment variables Supabase, `SESSION_DRIVER=cookie`, dan `APP_KEY` yang stabil. Jangan commit `.env`.
