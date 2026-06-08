const { fetchRows, json } = require('./_lib/supabase');

module.exports = async function notifications(req, res) {
  const userId = String(req.query.user_id ?? '');
  const reportQuery = {
    order: 'waktu_lapor.desc',
    limit: '3',
  };
  const orderQuery = {
    order: 'tanggal_pesanan.desc',
    limit: '3',
  };

  if (userId) {
    reportQuery.id_masyarakat = `eq.${userId}`;
    orderQuery.id_masyarakat = `eq.${userId}`;
  }

  const reports = await fetchRows(
    'laporan_sampah',
    'status_laporan,poin_diberikan,waktu_lapor,jalan,kelurahan,kecamatan',
    reportQuery
  );
  const orders = await fetchRows(
    'pesanan',
    'status_pesanan,tanggal_pesanan,total_bayar,kode_pesanan',
    orderQuery
  );

  json(res, 200, { ok: true, reports, orders });
};
