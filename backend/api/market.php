<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

$products = supabase_fetch('produk', '*', ['order' => 'id_produk.asc']);
$images = supabase_fetch('gambar_produk', '*');
$sellers = supabase_fetch('profiles', 'id,nama_lengkap');
$categories = supabase_fetch('kategori_produk', 'id_kategori,nama_kategori');

$imageMap = [];
$galleryMap = [];
foreach ($images as $row) {
    $id = (int) ($row['id_produk'] ?? 0);
    $url = trim((string) ($row['public_url'] ?? ''));
    if ($id <= 0 || $url === '') {
        continue;
    }

    $galleryMap[$id] ??= [];
    $galleryMap[$id][] = $url;
    if (!isset($imageMap[$id]) || !empty($row['is_primary'])) {
        $imageMap[$id] = $url;
    }
}

$sellerMap = [];
foreach ($sellers as $row) {
    $id = (string) ($row['id'] ?? '');
    $name = trim((string) ($row['nama_lengkap'] ?? ''));
    if ($id !== '' && $name !== '') {
        $sellerMap[$id] = $name;
    }
}

$categoryMap = [];
foreach ($categories as $row) {
    $id = (int) ($row['id_kategori'] ?? 0);
    $name = trim((string) ($row['nama_kategori'] ?? ''));
    if ($id > 0 && $name !== '') {
        $categoryMap[$id] = $name;
    }
}

$result = [];
foreach ($products as $row) {
    $id = (int) ($row['id_produk'] ?? 0);
    $sellerId = (string) ($row['id_seller'] ?? '');
    $categoryId = (int) (($row['id_kategori'] ?? $row['kategori_id'] ?? $row['id_category'] ?? 0));

    $result[] = [
        'id_produk' => $id,
        'nama_produk' => (string) ($row['nama_produk'] ?? $row['nama'] ?? 'Produk'),
        'harga' => (float) ($row['harga'] ?? $row['harga_produk'] ?? 0),
        'stok' => (int) ($row['stok'] ?? $row['stock'] ?? 0),
        'seller_id' => $sellerId,
        'nama_toko' => $sellerMap[$sellerId] ?? 'Toko ReWorth',
        'kategori' => $categoryMap[$categoryId] ?? (string) ($row['kategori'] ?? 'Daur Ulang'),
        'status_produk' => (string) ($row['status_produk'] ?? 'aktif'),
        'gambar_url' => $imageMap[$id] ?? null,
        'gambar_galeri' => $galleryMap[$id] ?? [],
        'deskripsi' => (string) ($row['deskripsi'] ?? $row['deskripsi_produk'] ?? ''),
        'cara_penggunaan' => (string) ($row['cara_penggunaan'] ?? $row['cara_pakai'] ?? ''),
        'lokasi_toko' => (string) ($row['lokasi_toko'] ?? $row['lokasi'] ?? ''),
        'created_at' => (string) ($row['created_at'] ?? ''),
    ];
}

json_response([
    'ok' => true,
    'count' => count($result),
    'products' => $result,
]);

