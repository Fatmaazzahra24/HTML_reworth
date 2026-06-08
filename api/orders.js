const { fetchRows, json } = require('./_lib/supabase');

module.exports = async function orders(req, res) {
  const userId = String(req.query.user_id ?? '');
  const query = {
    order: 'tanggal_pesanan.desc',
    limit: '10',
  };

  if (userId) {
    query.id_masyarakat = `eq.${userId}`;
  }

  const rows = await fetchRows(
    'pesanan',
    'id_pesanan,kode_pesanan,status_pesanan,tanggal_pesanan,total_bayar,id_alamat',
    query
  );

  json(res, 200, { ok: true, orders: rows });
};
