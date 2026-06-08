const { fetchOne, json } = require('./_lib/supabase');

module.exports = async function rewards(req, res) {
  const profile = await fetchOne('profiles', 'id,nama_lengkap,total_poin', {
    order: 'created_at.asc',
  });

  json(res, 200, {
    ok: true,
    points: Number(profile?.total_poin ?? 0),
    items: [
      { title: 'Voucher Belanja', cost: 100, status: 'populer' },
      { title: 'Botol Tumbler', cost: 250, status: 'limited' },
      { title: 'Tas Belanja Eco', cost: 180, status: 'ready' },
    ],
  });
};
