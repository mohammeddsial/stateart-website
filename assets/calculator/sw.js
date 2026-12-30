const cachePrefix = self.registration.scope.endsWith('/urdu/estimator/') ? 'stateart-estimator-ur-v' : 'stateart-estimator-v';
const cacheName = cachePrefix + '28';
const files = ['./','tracking.js','app.js','app.css','wordmark.svg','services.js','print-catalog.js','print-products.js','print-products.css','manifest.webmanifest','stateart-wordmark-white.svg',
  'icons/icon-192.png','icons/icon-512.png','icons/maskable-512.png',
  'icons/favicon.svg','icons/apple-touch-icon.png'];
self.addEventListener('install', event => event.waitUntil(
  caches.open(cacheName).then(cache => cache.addAll(files)).then(() => self.skipWaiting())
));
self.addEventListener('activate', event => event.waitUntil(Promise.all([
  self.clients.claim(),
  ...[1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26].map(version => caches.delete(cachePrefix + version))
])));
self.addEventListener('fetch', event => {
  const request = event.request;
  const scope = self.registration.scope;
  if (request.method !== 'GET' || !request.url.startsWith(scope)) return;
  const path = request.url.slice(scope.length).split('?')[0];
  const key = path === '' || path === 'index.html' ? './' : path;
  if (!files.includes(key)) return;
  event.respondWith(fetch(request).catch(async () => (await caches.open(cacheName)).match(key)));
});
