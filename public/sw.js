const CACHE_VERSION = 'homeocare-static-v2';
const OFFLINE_URL = '/offline';

const PRECACHE_ASSETS = [
  OFFLINE_URL,
  '/manifest.webmanifest',
  '/icons/icon-192x192.png',
  '/icons/icon-512x512.png',
  '/images/hero-consultation.jpg',
  '/images/patient-care.jpg',
  '/images/homeopathic-remedies.jpg',
];

const SENSITIVE_PATH_PREFIXES = [
  '/admin',
  '/doctor',
  '/patient',
  '/login',
  '/register',
  '/logout',
  '/forgot-password',
  '/reset-password',
  '/livewire',
  '/verification-documents',
  '/payment-proofs',
  '/prescriptions',
  '/clinic-receipts',
  '/register-doctor',
  '/api',
];

const STATIC_ASSET_PREFIXES = [
  '/build/',
  '/images/',
  '/icons/',
  '/manifest.webmanifest',
  '/offline',
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_VERSION)
      .then((cache) => cache.addAll(PRECACHE_ASSETS))
      .then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(
        keys
          .filter((key) => key !== CACHE_VERSION)
          .map((key) => caches.delete(key))
      )
    ).then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (event) => {
  const { request } = event;

  if (request.method !== 'GET') {
    return;
  }

  const url = new URL(request.url);
  if (url.origin !== self.location.origin) {
    return;
  }

  const isSensitive = SENSITIVE_PATH_PREFIXES.some((prefix) => url.pathname.startsWith(prefix)) || url.search.length > 0;

  // Never cache authenticated, clinical, financial, receipt, or Livewire requests.
  // For offline navigation to sensitive routes, show the generic offline page without caching anything.
  if (isSensitive) {
    if (request.mode === 'navigate') {
      event.respondWith(
        fetch(request).catch(() => caches.match(OFFLINE_URL))
      );
    }
    return;
  }

  // Cache-first for static build assets, icons, and images
  if (STATIC_ASSET_PREFIXES.some((prefix) => url.pathname.startsWith(prefix))) {
    event.respondWith(
      caches.match(request).then((cached) => {
        if (cached) {
          return cached;
        }
        return fetch(request).then((response) => {
          const cacheControl = response.headers.get('Cache-Control') || '';
          if (
            response &&
            response.status === 200 &&
            response.type === 'basic' &&
            !cacheControl.includes('no-store') &&
            !cacheControl.includes('private')
          ) {
            const clone = response.clone();
            caches.open(CACHE_VERSION).then((cache) => cache.put(request, clone));
          }
          return response;
        });
      })
    );
    return;
  }

  // Network-first for public HTML navigation with offline fallback
  if (request.mode === 'navigate') {
    event.respondWith(
      fetch(request).catch(() => caches.match(OFFLINE_URL))
    );
  }
});
