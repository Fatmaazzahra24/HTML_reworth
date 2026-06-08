const { fetchRows, json } = require('./_lib/supabase');

module.exports = async function seller(req, res) {
  const userId = String(req.query.user_id ?? '');
  const query = {
    order: 'created_at.desc',
    limit: '5',
  };

  if (userId) {
    query.id_masyarakat = `eq.${userId}`;
  }

  const rows = await fetchRows('pengajuan_seller', '*', query);

  json(res, 200, { ok: true, applications: rows });
};
