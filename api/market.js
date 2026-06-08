const { fetchRows, json } = require('./_lib/supabase');

module.exports = async function market(req, res) {
  const products = await fetchRows('produk', '*', { order: 'id_produk.asc' });
  const images = await fetchRows('gambar_produk', '*');
  const sellers = await fetchRows('profiles', 'id,nama_lengkap');
  const categories = await fetchRows('kategori_produk', 'id_kategori,nama_kategori');

  const imageMap = new Map();
  const galleryMap = new Map();
  for (const row of images) {
    const id = Number(row.id_produk ?? 0);
    const url = String(row.public_url ?? '').trim();
    if (!id || !url) continue;
    if (!galleryMap.has(id)) galleryMap.set(id, []);
    galleryMap.get(id).push(url);
    if (!imageMap.has(id) || row.is_primary) imageMap.set(id, url);
  }

  const sellerMap = new Map(
    sellers
      .map((row) => [String(row.id ?? ''), String(row.nama_lengkap ?? '').trim()])
      .filter(([, name]) => name !== '')
  );

  const categoryMap = new Map(
    categories
      .map((row) => [Number(row.id_kategori ?? 0), String(row.nama_kategori ?? '').trim()])
      .filter(([id, name]) => id > 0 && name !== '')
  );

  const result = products.map((row) => {
    const id = Number(row.id_produk ?? 0);
    const sellerId = String(row.id_seller ?? '');
    const categoryId = Number(row.id_kategori ?? row.kategori_id ?? row.id_category ?? 0);

    return {
      id_produk: id,
      nama_produk: String(row.nama_produk ?? row.nama ?? 'Produk'),
      harga: Number(row.harga ?? row.harga_produk ?? 0),
      stok: Number(row.stok ?? row.stock ?? 0),
      seller_id: sellerId,
      nama_toko: sellerMap.get(sellerId) || 'Toko ReWorth',
      kategori: categoryMap.get(categoryId) || String(row.kategori ?? 'Daur Ulang'),
      status_produk: String(row.status_produk ?? 'aktif'),
      gambar_url: imageMap.get(id) ?? null,
      gambar_galeri: galleryMap.get(id) ?? [],
      deskripsi: String(row.deskripsi ?? row.deskripsi_produk ?? ''),
      cara_penggunaan: String(row.cara_penggunaan ?? row.cara_pakai ?? ''),
      lokasi_toko: String(row.lokasi_toko ?? row.lokasi ?? ''),
      created_at: String(row.created_at ?? ''),
    };
  });

  json(res, 200, {
    ok: true,
    count: result.length,
    products: result,
  });
};
