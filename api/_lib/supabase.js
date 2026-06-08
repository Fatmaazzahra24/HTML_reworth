const DEFAULT_SUPABASE_URL = 'https://odtbyyhqyprczbfevflf.supabase.co';
const DEFAULT_SUPABASE_API_KEY =
  'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im9kdGJ5eWhxeXByY3piZmV2ZmxmIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NzgxNTU4MjksImV4cCI6MjA5MzczMTgyOX0.Yx84RnYTa8h-RLYkxKO2wWY60ZcDSTYYO_vqB7Bqv14';

function env(name, fallback) {
  const value = process.env[name];
  return typeof value === 'string' && value.trim() !== '' ? value.trim() : fallback;
}

function config() {
  return {
    url: env('SUPABASE_URL', DEFAULT_SUPABASE_URL),
    apiKey: env('SUPABASE_API_KEY', DEFAULT_SUPABASE_API_KEY),
  };
}

function buildUrl(path, query = {}) {
  const { url } = config();
  const full = new URL(`/rest/v1/${String(path).replace(/^\/+/, '')}`, url);
  for (const [key, value] of Object.entries(query)) {
    if (value === undefined || value === null || value === '') continue;
    full.searchParams.set(key, String(value));
  }
  return full;
}

async function request(method, path, query = {}, payload = null) {
  const { apiKey } = config();
  const response = await fetch(buildUrl(path, query), {
    method: String(method).toUpperCase(),
    headers: {
      apikey: apiKey,
      Authorization: `Bearer ${apiKey}`,
      'Content-Type': 'application/json',
      Accept: 'application/json',
    },
    body: payload === null ? undefined : JSON.stringify(payload),
  });

  const raw = await response.text();
  let data = null;
  try {
    data = raw ? JSON.parse(raw) : null;
  } catch {
    data = raw;
  }

  return {
    status: response.status,
    ok: response.ok,
    data,
  };
}

async function fetchRows(table, select = '*', query = {}) {
  const result = await request('GET', table, { select, ...query });
  return Array.isArray(result.data) ? result.data : [];
}

async function fetchOne(table, select = '*', query = {}) {
  const rows = await fetchRows(table, select, { ...query, limit: '1' });
  return rows[0] ?? null;
}

function json(res, status, payload) {
  res.statusCode = status;
  res.setHeader('Content-Type', 'application/json; charset=utf-8');
  res.setHeader('Cache-Control', 'no-store');
  res.end(JSON.stringify(payload));
}

module.exports = {
  config,
  request,
  fetchRows,
  fetchOne,
  json,
};
