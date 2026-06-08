const { fetchRows, json } = require('./_lib/supabase');

module.exports = async function addresses(req, res) {
  const userId = String(req.query.user_id ?? '');
  const query = {
    order: 'updated_at.desc',
    limit: '10',
  };

  if (userId) {
    query.id_masyarakat = `eq.${userId}`;
  }

  const rows = await fetchRows(
    'alamat',
    'id_alamat,id,user_id,id_masyarakat,nama_penerima,no_hp,nomor_hp,jalan,kelurahan,kecamatan,kota,provinsi,kode_pos,patokan,alamat_utama,is_default,utama,created_at,updated_at',
    query
  );

  json(res, 200, { ok: true, addresses: rows });
};
