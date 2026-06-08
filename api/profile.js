const { fetchOne, json } = require('./_lib/supabase');

module.exports = async function profile(req, res) {
  const userId = String(req.query.user_id ?? '');
  const profile = userId
    ? await fetchOne('profiles', '*', { id: `eq.${userId}` })
    : await fetchOne('profiles', '*', { order: 'created_at.asc' });

  json(res, 200, {
    ok: true,
    profile,
  });
};
