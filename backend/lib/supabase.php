<?php

declare(strict_types=1);

const SUPABASE_URL_DEFAULT = 'https://odtbyyhqyprczbfevflf.supabase.co';
const SUPABASE_API_KEY_DEFAULT = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im9kdGJ5eWhxeXByY3piZmV2ZmxmIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NzgxNTU4MjksImV4cCI6MjA5MzczMTgyOX0.Yx84RnYTa8h-RLYkxKO2wWY60ZcDSTYYO_vqB7Bqv14';

function supabase_config(): array
{
    $url = getenv('SUPABASE_URL');
    $apiKey = getenv('SUPABASE_API_KEY');

    return [
        'url' => is_string($url) && trim($url) !== '' ? trim($url) : SUPABASE_URL_DEFAULT,
        'api_key' => is_string($apiKey) && trim($apiKey) !== '' ? trim($apiKey) : SUPABASE_API_KEY_DEFAULT,
    ];
}

function supabase_request(string $method, string $path, array $query = [], ?array $payload = null): array
{
    $config = supabase_config();
    $url = rtrim($config['url'], '/') . '/rest/v1/' . ltrim($path, '/');
    if ($query !== []) {
        $url .= '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
    }

    $headers = [
        'apikey: ' . $config['api_key'],
        'Authorization: Bearer ' . $config['api_key'],
        'Content-Type: application/json',
        'Accept: application/json',
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => strtoupper($method),
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
    ]);

    if ($payload !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    $raw = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($raw === false || $error !== '') {
        return ['status' => 0, 'data' => null, 'error' => $error ?: 'cURL error'];
    }

    $decoded = json_decode($raw, true);
    return [
        'status' => $status,
        'data' => is_array($decoded) ? $decoded : null,
        'error' => $status >= 200 && $status < 300 ? null : ($decoded['message'] ?? ('HTTP ' . $status)),
    ];
}

function supabase_fetch(string $table, string $select = '*', array $query = []): array
{
    $result = supabase_request('GET', $table, array_merge(['select' => $select], $query));
    $data = $result['data'] ?? [];
    return is_array($data) ? $data : [];
}

function supabase_fetch_one(string $table, string $select = '*', array $query = []): ?array
{
    $rows = supabase_fetch($table, $select, array_merge($query, ['limit' => '1']));
    return $rows[0] ?? null;
}
