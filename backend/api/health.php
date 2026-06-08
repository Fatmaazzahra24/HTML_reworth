<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

json_response([
    'ok' => true,
    'supabase_configured' => SUPABASE_URL !== '' && SUPABASE_API_KEY !== '',
    'server_time' => gmdate('c'),
]);

