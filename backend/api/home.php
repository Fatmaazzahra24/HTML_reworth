<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

$profile = supabase_fetch_one('profiles', '*', ['order' => 'created_at.asc']);
$featured = supabase_fetch('produk', '*', ['order' => 'id_produk.asc', 'limit' => '3']);
$reports = supabase_fetch('laporan_sampah', 'status_laporan,poin_diberikan,waktu_lapor');
$orders = supabase_fetch('pesanan', 'status_pesanan,tanggal_pesanan,total_bayar,kode_pesanan', ['order' => 'tanggal_pesanan.desc', 'limit' => '5']);

json_response([
    'ok' => true,
    'user' => $profile ? [
        'id' => $profile['id'] ?? null,
        'nama' => $profile['nama_lengkap'] ?? $profile['nama'] ?? 'Pengguna ReWorth',
        'email' => $profile['email'] ?? '',
        'poin' => (int) ($profile['total_poin'] ?? 0),
        'laporan_valid' => (int) ($profile['total_laporan_valid'] ?? 0),
        'status_pengajuan_seller' => $profile['status_pengajuan_seller'] ?? null,
    ] : null,
    'featured_products' => $featured,
    'report_count' => count($reports),
    'recent_orders' => $orders,
]);

