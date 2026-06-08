<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

$userId = (string) ($_GET['user_id'] ?? '');
$profile = $userId !== ''
    ? supabase_fetch_one('profiles', '*', ['id' => 'eq.' . $userId])
    : supabase_fetch_one('profiles', '*', ['order' => 'created_at.asc']);

json_response([
    'ok' => true,
    'profile' => $profile,
]);

