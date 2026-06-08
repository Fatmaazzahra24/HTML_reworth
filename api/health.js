const { config, json } = require('./_lib/supabase');

module.exports = async function health(req, res) {
  json(res, 200, {
    ok: true,
    service: 'reworth-mobile-html',
    hasSupabaseUrl: Boolean(config().url),
    timestamp: new Date().toISOString(),
  });
};
