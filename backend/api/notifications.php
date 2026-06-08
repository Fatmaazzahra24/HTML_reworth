<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

$reports = supabase_fetch('laporan_sampah', 'status_laporan,poin_diberikan,waktu_lapor,jalan,kelurahan,kecamatan', ['order' => 'waktu_lapor.desc', 'limit' => '6']);
$orders = supabase_fetch('pesanan', 'status_pesanan,tanggal_pesanan,total_bayar,kode_pesanan', ['order' => 'tanggal_pesanan.desc', 'limit' => '6']);

json_response([
    'ok' => true,
    'report_notifications' => $reports,
    'order_notifications' => $orders,
]);

