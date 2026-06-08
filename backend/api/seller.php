<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

$userId = (string) ($_GET['user_id'] ?? '');
$profile = $userId !== ''
    ? supabase_fetch_one('profiles', '*', ['id' => 'eq.' . $userId])
    : supabase_fetch_one('profiles', '*', ['order' => 'created_at.asc']);
$application = $userId !== ''
    ? supabase_fetch_one('pengajuan_seller', '*', ['id_user' => 'eq.' . $userId])
    : supabase_fetch_one('pengajuan_seller', '*', ['order' => 'created_at.desc']);
$banks = $userId !== ''
    ? supabase_fetch('kartu_pembayaran', '*', ['id_user' => 'eq.' . $userId, 'order' => 'created_at.desc'])
    : supabase_fetch('kartu_pembayaran', '*', ['order' => 'created_at.desc', 'limit' => '3']);

json_response([
    'ok' => true,
    'profile' => $profile,
    'application' => $application,
    'payment_cards' => $banks,
]);

