const { fetchOne, fetchRows, json } = require('./_lib/supabase');

module.exports = async function home(req, res) {
  const profile = await fetchOne('profiles', '*', { order: 'created_at.asc' });
  const featured = await fetchRows('produk', '*', {
    order: 'id_produk.asc',
    limit: '3',
  });
  const reports = await fetchRows('laporan_sampah', 'status_laporan,poin_diberikan,waktu_lapor');
  const orders = await fetchRows('pesanan', 'status_pesanan,tanggal_pesanan,total_bayar,kode_pesanan', {
    order: 'tanggal_pesanan.desc',
    limit: '5',
  });

  json(res, 200, {
    ok: true,
    user: profile
      ? {
          id: profile.id ?? null,
          nama: profile.nama_lengkap ?? profile.nama ?? 'Pengguna ReWorth',
          email: profile.email ?? '',
          poin: Number(profile.total_poin ?? 0),
          laporan_valid: Number(profile.total_laporan_valid ?? 0),
          status_pengajuan_seller: profile.status_pengajuan_seller ?? null,
        }
      : null,
    featured_products: featured,
    report_count: reports.length,
    recent_orders: orders,
  });
};
