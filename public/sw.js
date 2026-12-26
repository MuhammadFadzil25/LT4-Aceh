const CACHE_NAME = 'lt4-static-v3';
const STATIC_ASSETS = [
  '/manifest.webmanifest',
  '/images/logos/logo-kwarda-aceh.webp',
  '/images/logos/logo-gerakan-pramuka-tunas-kelapa.svg',
  '/images/logos/logo-kwarnas-pramuka.webp',
  '/images/logos/logo-lt4.webp',
  '/images/logos/logo-wosm-scout-2024.svg'
];

const NETWORK_ONLY_PREFIXES = [
  '/live-score',
  '/tv-mode',
  '/klasemen',
  '/dashboard',
  '/admin',
  '/kwarda',
  '/kwarcab',
  '/juri',
  '/dokumen',
  '/cetak',
  '/login',
  '/logout',
  '/profil',
  '/verifikasi',
  '/arsip'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_ASSETS).catch(() => {}))
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', (event) => {
  if (event.request.method !== 'GET') return;

  const url = new URL(event.request.url);
  if (url.origin !== self.location.origin) return;

  const acceptHeader = event.request.headers.get('accept') || '';
  const isNetworkOnlyPath = NETWORK_ONLY_PREFIXES.some((prefix) => url.pathname.startsWith(prefix));

  // Network-only untuk feed live score, API JSON, dokumen privat, dan dashboard terautentikasi
  if (isNetworkOnlyPath || acceptHeader.includes('application/json')) {
    event.respondWith(fetch(event.request, { cache: 'no-store' }));
    return;
  }

  // Network-first untuk halaman publik HTML agar jadwal & berita selalu sinkron
  if (acceptHeader.includes('text/html')) {
    event.respondWith(
      fetch(event.request)
        .then((res) => {
          if (res.ok) {
            const copy = res.clone();
            caches.open(CACHE_NAME).then((cache) => cache.put(event.request, copy));
          }
          return res;
        })
        .catch(() => caches.match(event.request).then((cached) => cached || caches.match('/')))
    );
    return;
  }

  // Cache-first hanya untuk aset statis (/build/, /images/, manifest)
  if (url.pathname.startsWith('/build/') || url.pathname.startsWith('/images/') || url.pathname === '/manifest.webmanifest') {
    event.respondWith(
      caches.match(event.request).then((cached) => {
        if (cached) return cached;
        return fetch(event.request).then((res) => {
          if (res.ok) {
            const copy = res.clone();
            caches.open(CACHE_NAME).then((cache) => cache.put(event.request, copy));
          }
          return res;
        });
      })
    );
  }
});
