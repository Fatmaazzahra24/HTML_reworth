# Database ReWorth

Folder ini dipakai sebagai catatan koneksi database untuk versi mobile HTML ReWorth.

## Sumber Data

- Backend PHP ada di `../backend/api/`.
- Backend tersebut memanggil Supabase REST API.
- Schema database yang sama dipakai bareng dashboard ReWorth.

## Referensi SQL

Kalau kamu mau cek atau menambah struktur DB, lihat folder SQL di:

- `../../dashboard_reworth/sql/2026-06-03_checkout_qris_dummy.sql`
- `../../dashboard_reworth/sql/2026-06-03_manual_payment_verification.sql`
- `../../dashboard_reworth/sql/2026-06-04_seller_application_rls.sql`
- `../../dashboard_reworth/sql/seed_seller_demo.sql`

## Override Saat Hosting

Kalau project Supabase berbeda saat deploy, set environment variable berikut:

- `SUPABASE_URL`
- `SUPABASE_API_KEY`

Setelah itu backend otomatis pakai nilai env tersebut, dan kalau env belum ada maka akan fallback ke konfigurasi default yang sudah ada.
