const cacheName = self.registration.scope.endsWith('/urdu/calculator/') ? 'stateart-calculator-ur-v6' : 'stateart-calculator-v6';
const files = ['./','tracking.js','services.js','manifest.webmanifest','stateart-wordmark-white.svg',
  'icons/icon-192.png','icons/icon-512.png','icons/maskable-512.png',
  'icons/favicon.svg','icons/apple-touch-icon.png'];
self.addEventListener('install', event => event.waitUntil(
  caches.open(cacheName).then(cache => cache.addAll(files)).then(() => self.skipWaiting())
));
self.addEventListener('activate', event => event.waitUntil(Promise.all([self.clients.claim(), caches.delete('stateart-calculator-ur-v5'), caches.delete('stateart-calculator-v5'), caches.delete('stateart-calculator-v4'), caches.delete('stateart-calculator-v1'), caches.delete('stateart-calculator-v2'), caches.delete('stateart-calculator-v3')])));
self.addEventListener('fetch', event => {
  const request = event.request;
  const scope = self.registration.scope;
  if (request.method !== 'GET' || !request.url.startsWith(scope)) return;
  const path = request.url.slice(scope.length).split('?')[0];
  const key = path === '' || path === 'index.html' ? './' : path;
  if (!files.includes(key)) return;
  event.respondWith(fetch(request).catch(async () => (await caches.open(cacheName)).match(key)));
});
