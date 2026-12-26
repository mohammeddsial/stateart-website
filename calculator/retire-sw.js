// Replaces the old calculator's worker, which kept old files (and would keep old prices).
// The current estimator registers its own worker under /estimator/.
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', event => event.waitUntil((async () => {
  const names = await caches.keys();
  await Promise.all(names.filter(name => !name.startsWith('stateart-estimator')).map(name => caches.delete(name)));
  await self.registration.unregister();
})()));
