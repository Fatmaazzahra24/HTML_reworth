<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

$userId = (string) ($_GET['user_id'] ?? '');
$query = ['order' => 'created_at.desc', 'limit' => '10'];
if ($userId !== '') {
    $query['id_user'] = 'eq.' . $userId;
}

$cards = supabase_fetch('kartu_pembayaran', '*', $query);

json_response([
    'ok' => true,
    'payment_cards' => $cards,
]);

