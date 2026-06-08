const { fetchRows, json } = require('./_lib/supabase');

module.exports = async function payments(req, res) {
  const userId = String(req.query.user_id ?? '');
  const query = {
    order: 'updated_at.desc',
    limit: '10',
  };

  if (userId) {
    query.id_masyarakat = `eq.${userId}`;
  }

  const rows = await fetchRows(
    'kartu_pembayaran',
    'id_kartu,id_masyarakat,nama_bank,jenis_kartu,nama_pemilik,last4_digit,expiry_date,kartu_utama,status_aktif,created_at,updated_at',
    query
  );

  json(res, 200, { ok: true, payment_cards: rows });
};
