// Serves the live estimator and its published rates from stateart.pk.
// stateart.pk can answer "Database Error" when several files load at once, so each
// file is retried, then the last good copy is used, then the saved copy in fallback/.
const fs = require('fs');
const path = require('path');

const ORIGIN = 'https://stateart.pk/';
const types = {
  '': 'text/html; charset=UTF-8',
  'sw.js': 'application/javascript', 'app.js': 'application/javascript', 'services.js': 'application/javascript',
  'tracking.js': 'application/javascript', 'print-catalog.js': 'application/javascript', 'print-products.js': 'application/javascript',
  'app.css': 'text/css; charset=UTF-8', 'print-products.css': 'text/css; charset=UTF-8',
  'manifest.webmanifest': 'application/manifest+json',
  'wordmark.svg': 'image/svg+xml', 'stateart-wordmark-white.svg': 'image/svg+xml', 'icons/favicon.svg': 'image/svg+xml',
  'icons/apple-touch-icon.png': 'image/png', 'icons/icon-192.png': 'image/png', 'icons/icon-512.png': 'image/png', 'icons/maskable-512.png': 'image/png',
};
const lastGood = new Map();
const wait = ms => new Promise(done => setTimeout(done, ms));

function lookup(name) {
  if (name === 'rates') {
    return { url: 'wp-json/stateart/v1/quotation-rates', type: 'application/json; charset=UTF-8', saved: 'rates.json', seconds: 60,
      valid: body => ['live', 'off'].includes(JSON.parse(body).mode) };
  }
  const match = /^(urdu\/)?estimator\/(.*)$/.exec(name || '');
  if (!match) return null;
  const file = match[2] === 'index.html' ? '' : match[2];
  if (!Object.hasOwn(types, file)) return null;
  return { url: (match[1] || '') + 'estimator/' + file, type: types[file], saved: file || (match[1] ? 'ur.html' : 'en.html'), seconds: 300,
    valid: (body, type) => file ? !type.startsWith('text/html') : body.includes('id="calculator-root"') };
}

async function load(item) {
  for (let attempt = 0; attempt < 5; attempt++) {
    if (attempt) await wait(250 * attempt + Math.random() * 250);
    try {
      const res = await fetch(ORIGIN + item.url, { signal: AbortSignal.timeout(6000) });
      const body = Buffer.from(await res.arrayBuffer());
      if (res.status === 200 && item.valid(body, res.headers.get('content-type') || '')) return body;
    } catch {}
  }
  return null;
}

module.exports = async (req, res) => {
  const item = lookup(new URL(req.url, 'http://x').searchParams.get('file'));
  if (!item || !['GET', 'HEAD'].includes(req.method)) {
    res.statusCode = item ? 405 : 404;
    res.end();
    return;
  }
  let body = await load(item);
  const live = !!body;
  if (live) lastGood.set(item.url, body);
  else body = lastGood.get(item.url) || fs.readFileSync(path.join(__dirname, '..', 'fallback', item.saved));
  res.statusCode = 200;
  res.setHeader('Content-Type', item.type);
  res.setHeader('X-Content-Type-Options', 'nosniff');
  res.setHeader('X-Robots-Tag', 'noindex');
  res.setHeader('X-Estimator-Source', live ? 'live' : 'saved');
  res.setHeader('Cache-Control', item.saved === 'rates.json' ? 'no-store' : 'no-cache');
  // A saved copy is kept only briefly, so the live one returns quickly.
  res.setHeader('Vercel-CDN-Cache-Control', `public, s-maxage=${live ? item.seconds : 10}, stale-while-revalidate=86400`);
  res.end(body);
};
