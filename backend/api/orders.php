<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

$userId = (string) ($_GET['user_id'] ?? '');
$query = ['order' => 'tanggal_pesanan.desc', 'limit' => '10'];
if ($userId !== '') {
    $query['id_masyarakat'] = 'eq.' . $userId;
}

$orders = supabase_fetch('pesanan', '*', $query);

json_response([
    'ok' => true,
    'orders' => $orders,
]);

