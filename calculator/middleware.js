// Vercel Routing Middleware: the app page opens only with a valid, unexpired link.
// Link format: /?k=<unix-expiry>.<hmac-sha256(PREVIEW_SECRET, expiry) first 32 hex chars>
export const config = { matcher: ['/', '/index.html'] };

const page = (title, body) => new Response(
  `<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>${title}</title>` +
  `<body style="margin:0;min-height:100vh;display:grid;place-items:center;background:#1a2a5e;color:#fff;font-family:Inter,system-ui,sans-serif;text-align:center;padding:24px">` +
  `<div><div style="display:flex;height:5px;width:120px;margin:0 auto 24px"><i style="flex:1;background:#00aeef"></i><i style="flex:1;background:#ec008c"></i><i style="flex:1;background:#ffe600"></i></div>` +
  `<h1 style="font-size:22px;margin:0 0 8px">${title}</h1><p style="opacity:.8;margin:0">${body}</p></div></body>`,
  { status: 403, headers: { 'content-type': 'text/html; charset=utf-8', 'cache-control': 'no-store' } }
);

async function sign(secret, msg) {
  const key = await crypto.subtle.importKey('raw', new TextEncoder().encode(secret), { name: 'HMAC', hash: 'SHA-256' }, false, ['sign']);
  const sig = await crypto.subtle.sign('HMAC', key, new TextEncoder().encode(msg));
  return [...new Uint8Array(sig)].map(b => b.toString(16).padStart(2, '0')).join('').slice(0, 32);
}

export default async function middleware(request) {
  const secret = process.env.PREVIEW_SECRET;
  if (!secret) return; // no secret set: page is open
  const k = new URL(request.url).searchParams.get('k') || '';
  const [exp, sig] = k.split('.');
  const ok = exp && sig && sig === await sign(secret, exp);
  if (!ok) return page('Stateart preview', 'Yeh link sahi nahi hai. This preview link is not valid.');
  if (Date.now() / 1000 > Number(exp)) return page('Link expire ho gaya', 'Yeh preview link ab band hai. This preview link has expired.');
  // valid: fall through to the static page
}
