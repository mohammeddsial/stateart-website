const prefix='stateart-estimator-';
const cacheName=prefix+version;
self.addEventListener('install', event=>event.waitUntil((async()=>{
  const cache=await caches.open(cacheName);
  await cache.addAll(files.map(file=>new Request(file,{cache:'reload'})));
  await self.skipWaiting();
})()));
self.addEventListener('activate',event=>event.waitUntil((async()=>{
  for(const key of await caches.keys()){
    if(key.startsWith(prefix) && key!==cacheName) await caches.delete(key);
  }
  await self.clients.claim();
})()));
// Cache only the public static export. Never cache forms, API responses or query strings.
self.addEventListener('fetch',event=>{
  const {request}=event;
  const scope=self.registration.scope;
  if(request.method!=='GET' || !request.url.startsWith(scope))return;
  const path=request.url.slice(scope.length).split('?')[0];
  const file=!path || path==='index.html'?'./':path;
  if(!files.includes(file))return;
  event.respondWith(fetch(request).catch(async()=> (await caches.open(cacheName)).match(file)));
});
