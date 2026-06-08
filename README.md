# ReWorth Mobile HTML Deck

Folder ini berisi versi HTML ReWorth yang sudah dipecah per page, jadi flow-nya lebih mirip app asli dan enak di-host.

## Struktur

- `index.html` adalah entry root yang otomatis mengarah ke `welcome.html`.
- `launcher.html` adalah katalog semua page untuk preview dan navigasi cepat.
- `gallery.html` adalah preview lama yang masih bisa dipakai untuk lihat semua screen dalam satu dokumen.
- `pages/` berisi 1 file HTML per route, misalnya `pages/home.html`, `pages/market.html`, dan seterusnya. File di folder ini sudah standalone, jadi bisa dibuka langsung dari browser tanpa server.
- `partials/` berisi fragment markup per page yang diload oleh loader JS.
- `assets/js/app.js` menangani navigasi antar page, interaksi button, dan hydration data dari API.
- `backend/` berisi endpoint PHP JSON untuk hosting lokal berbasis PHP.
- `api/` berisi serverless function yang kompatibel dengan Vercel dan tersambung ke Supabase.
- `db/` berisi catatan koneksi database dan referensi schema yang dipakai bersama dashboard.
- `ROUTES.md` berisi daftar URL lengkap untuk semua halaman dan API.

## Cara Pakai Lokal

Kalau hanya mau lihat desain:

1. Buka [index.html](index.html) kalau mau lihat flow app yang paling mirip user asli.
2. Buka [launcher.html](launcher.html) kalau mau lompat langsung ke screen tertentu.
3. Gunakan file per-page di folder `pages/` kalau mau fokus ke satu screen saja. File ini bisa langsung dibuka walau tanpa `php` server.

Kalau mau jalankan lewat PHP:

```bash
php -S localhost:8000 -t figma-html
```

Lalu buka:

```text
http://localhost:8000/
```

Kalau buka root lewat server, kamu akan masuk ke `pages/welcome.html` dulu.

Kalau deploy ke Vercel:

1. Set root project ke folder `mobile_reworth/figma-html`.
2. Tambahkan env var `SUPABASE_URL` dan `SUPABASE_API_KEY`.
3. Deploy biasa. Rewrite di `vercel.json` akan mengarahkan `/backend/api/*.php` ke fungsi `/api/*`.

## Backend

- Endpoint health: `backend/api/health.php`
- Endpoint market: `backend/api/market.php`
- Endpoint home: `backend/api/home.php`
- Endpoint profile: `backend/api/profile.php`
- Endpoint orders: `backend/api/orders.php`
- Endpoint addresses: `backend/api/addresses.php`
- Endpoint payments: `backend/api/payments.php`
- Endpoint notifications: `backend/api/notifications.php`
- Endpoint rewards: `backend/api/rewards.php`
- Endpoint seller: `backend/api/seller.php`

Backend ini memakai Supabase REST API dengan konfigurasi yang sama seperti workspace ReWorth.
Kalau mau override project Supabase saat hosting, set env var:

- `SUPABASE_URL`
- `SUPABASE_API_KEY`

Untuk Vercel, API yang aktif ada di folder `api/` dan path lama `backend/api/*.php` akan diarahkan ke sana lewat rewrite.

## Database

Database app ini tidak dibuat duplikat di folder mobile, tapi memakai schema Supabase yang sama dengan dashboard ReWorth.
Referensi migrasi dan SQL ada di:

- `../../dashboard_reworth/sql/2026-06-03_checkout_qris_dummy.sql`
- `../../dashboard_reworth/sql/2026-06-03_manual_payment_verification.sql`
- `../../dashboard_reworth/sql/2026-06-04_seller_application_rls.sql`
- `../../dashboard_reworth/sql/seed_seller_demo.sql`

Kalau kamu mau, `backend/api/*` tinggal diarahkan ke schema yang sama itu supaya mobile dan dashboard baca data yang konsisten.
