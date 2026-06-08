<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

$userId = (string) ($_GET['user_id'] ?? '');
$query = ['limit' => '10'];
if ($userId !== '') {
    $query['id_masyarakat'] = 'eq.' . $userId;
}

$addresses = supabase_fetch('alamat', '*', $query);

json_response([
    'ok' => true,
    'addresses' => $addresses,
]);

