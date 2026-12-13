/* ============================================================================
   ARK RPG — Service Worker v3
   - Assets estáticos (build, css, js, imagens, fontes): cache-first
   - Google Fonts: stale-while-revalidate
   - Páginas HTML: network-first com fallback offline + navigation preload
   - Mídia de usuário (/media/): cache-first com limite de itens
   - Rotas sensíveis: nunca em cache
   - Mensagens: SKIP_WAITING, CLEAR_PAGES (ao sair da conta)
   ============================================================================ */

const CACHE_VERSION = 'ark-rpg-v3';
const STATIC_CACHE  = `${CACHE_VERSION}-static`;
const PAGES_CACHE   = `${CACHE_VERSION}-pages`;
const MEDIA_CACHE   = `${CACHE_VERSION}-media`;
const FONT_CACHE    = `${CACHE_VERSION}-fonts`;

const MAX_PAGES = 40;
const MAX_MEDIA = 150;

const PRECACHE_URLS = [
  '/offline',
  '/manifest.webmanifest',
  '/images/Icone_ark_v4_sum_fundo.png',
  '/css/ark-core.css?v=300',
  '/js/ark-core.js?v=300',
];

const NEVER_CACHE = [
  /^\/sessao\//,
  /^\/mestre\//,
  /^\/dino-record/,
  /^\/rolagens\/(save|arma|char)/,
  /^\/profile/,
  /^\/logout/,
  /^\/login/,
  /^\/register/,
  /^\/ping/,
  /^\/limpar-cache/,
  /^\/criar-link-storage/,
  /^\/fichas\/\d+\/(share|pin)/,
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(STATIC_CACHE)
      .then((cache) => Promise.allSettled(PRECACHE_URLS.map((u) => cache.add(u))))
      .then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil((async () => {
    const keys = await caches.keys();
    await Promise.all(keys.filter((k) => !k.startsWith(CACHE_VERSION)).map((k) => caches.delete(k)));
    if (self.registration.navigationPreload) {
      try { await self.registration.navigationPreload.enable(); } catch (e) {}
    }
    await self.clients.claim();
  })());
});

self.addEventListener('fetch', (event) => {
  const { request } = event;
  if (request.method !== 'GET') return;

  const url = new URL(request.url);

  // Google Fonts
  if (url.hostname === 'fonts.googleapis.com' || url.hostname === 'fonts.gstatic.com') {
    event.respondWith(staleWhileRevalidate(request, FONT_CACHE));
    return;
  }

  if (url.origin !== self.location.origin) return;
  if (NEVER_CACHE.some((re) => re.test(url.pathname))) return;
  if ((request.headers.get('accept') || '').includes('text/event-stream')) return;

  if (url.pathname.startsWith('/media/')) {
    event.respondWith(cacheFirst(request, MEDIA_CACHE, MAX_MEDIA));
    return;
  }

  if (
    url.pathname.startsWith('/build/') ||
    url.pathname.startsWith('/images/') ||
    url.pathname.startsWith('/icons/') ||
    url.pathname.startsWith('/css/') ||
    url.pathname.startsWith('/js/') ||
    /\.(css|js|png|jpg|jpeg|webp|gif|svg|woff2?|ttf|ico|mp3)$/i.test(url.pathname)
  ) {
    event.respondWith(cacheFirst(request, STATIC_CACHE));
    return;
  }

  if (request.mode === 'navigate' || (request.headers.get('accept') || '').includes('text/html')) {
    event.respondWith(networkFirstHTML(event));
  }
});

async function trim(cacheName, max) {
  const cache = await caches.open(cacheName);
  const keys = await cache.keys();
  for (let i = 0; i < keys.length - max; i++) await cache.delete(keys[i]);
}

async function cacheFirst(request, cacheName, max) {
  const cache = await caches.open(cacheName);
  const cached = await cache.match(request);
  if (cached) return cached;

  try {
    const fresh = await fetch(request);
    if (fresh && fresh.ok && fresh.type === 'basic') {
      cache.put(request, fresh.clone());
      if (max) trim(cacheName, max);
    }
    return fresh;
  } catch (err) {
    return cached || Response.error();
  }
}

async function staleWhileRevalidate(request, cacheName) {
  const cache = await caches.open(cacheName);
  const cached = await cache.match(request);
  const network = fetch(request).then((res) => {
    if (res && (res.ok || res.type === 'opaque')) cache.put(request, res.clone());
    return res;
  }).catch(() => cached);
  return cached || network;
}

async function networkFirstHTML(event) {
  const { request } = event;
  const cache = await caches.open(PAGES_CACHE);

  try {
    const preloaded = event.preloadResponse ? await event.preloadResponse : null;
    const fresh = preloaded || await fetch(request);
    if (fresh && fresh.ok && !fresh.redirected) {
      cache.put(request, fresh.clone());
      trim(PAGES_CACHE, MAX_PAGES);
    }
    return fresh;
  } catch (err) {
    const cached = await cache.match(request);
    if (cached) return cached;
    const offline = await caches.match('/offline');
    return offline || new Response('Offline', { status: 503, headers: { 'Content-Type': 'text/plain; charset=utf-8' } });
  }
}

self.addEventListener('message', (event) => {
  if (event.data === 'SKIP_WAITING') self.skipWaiting();
  if (event.data === 'CLEAR_PAGES') caches.delete(PAGES_CACHE);
});
