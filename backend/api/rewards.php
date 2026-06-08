<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

$profile = supabase_fetch_one('profiles', 'id,nama_lengkap,total_poin', ['order' => 'created_at.asc']);

json_response([
    'ok' => true,
    'points' => (int) ($profile['total_poin'] ?? 0),
    'items' => [
        ['title' => 'Voucher Belanja', 'cost' => 100, 'status' => 'populer'],
        ['title' => 'Botol Tumbler', 'cost' => 250, 'status' => 'limited'],
        ['title' => 'Tas Belanja Eco', 'cost' => 180, 'status' => 'ready'],
    ],
]);

