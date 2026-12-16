const CACHE_PREFIX = 'hotelhub-pwa-';
const STATIC_CACHE = `${CACHE_PREFIX}static-v3`;
const PRECACHE_URLS = [
    '/offline.html',
    '/manifest.json',
    '/favicon.svg',
    '/favicon-16x16.png',
    '/favicon-32x32.png',
    '/apple-touch-icon.png',
    '/brand/hotelhub-pwa.svg',
    '/brand/hotelhub-pwa-maskable.svg',
    '/brand/hotelhub-pwa-192.png',
    '/brand/hotelhub-pwa-512.png',
    '/brand/hotelhub-pwa-maskable-512.png',
    '/brand/apple-touch-icon.png',
    '/images/hotel/hero.jpg',
    '/images/hotel/pool.jpg',
    '/images/hotel/superior-1.jpg',
    '/images/hotel/deluxe-1.jpg',
    '/images/hotel/suite-1.jpg',
];
const LEGACY_CACHES = [
    'hotelhms-v1',
    'hotelhub-static-v2',
    'hotelhub-dynamic-v2',
    'hotelhub-api-v2',
];
const CACHEABLE_PREFIXES = [
    '/build/assets/',
    '/brand/',
    '/marketing/',
    '/images/hotel/',
];
const CACHEABLE_FILES = new Set([
    '/manifest.json',
    '/favicon.svg',
    '/favicon.ico',
    '/favicon-16x16.png',
    '/favicon-32x32.png',
    '/apple-touch-icon.png',
    '/offline.html',
]);

self.addEventListener('install', (event) => {
    event.waitUntil((async () => {
        const cache = await caches.open(STATIC_CACHE);
        await Promise.all(PRECACHE_URLS.map((url) => cache.add(url).catch(() => null)));
        await precacheBuildAssets(cache);
        await self.skipWaiting();
    })());
});

self.addEventListener('activate', (event) => {
    event.waitUntil((async () => {
        const keys = await caches.keys();
        await Promise.all(keys
            .filter((key) => (
                (key.startsWith(CACHE_PREFIX) && key !== STATIC_CACHE)
                || LEGACY_CACHES.includes(key)
            ))
            .map((key) => caches.delete(key)));
        await self.clients.claim();
    })());
});

self.addEventListener('message', (event) => {
    if (event.data?.type === 'SKIP_WAITING') {
        self.skipWaiting();
    }
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);
    if (url.origin !== self.location.origin) {
        return;
    }

    if (request.mode === 'navigate') {
        event.respondWith(networkNavigation(request));
        return;
    }

    if (isPublicStaticAsset(url.pathname)) {
        event.respondWith(cacheFirstPublicAsset(request));
    }
});

async function precacheBuildAssets(cache) {
    try {
        const response = await fetch('/build/manifest.json', { cache: 'no-store' });
        if (!response.ok) {
            return;
        }

        const manifest = await response.json();
        const assets = new Set();
        Object.values(manifest).forEach((entry) => {
            if (entry.file) {
                assets.add(`/build/${entry.file}`);
            }
            (entry.css || []).forEach((file) => assets.add(`/build/${file}`));
        });

        await Promise.all([...assets].map((url) => cache.add(url).catch(() => null)));
    } catch {
        // The app can still install; assets are cached on their first online visit.
    }
}

function isPublicStaticAsset(pathname) {
    return CACHEABLE_FILES.has(pathname)
        || CACHEABLE_PREFIXES.some((prefix) => pathname.startsWith(prefix));
}

async function cacheFirstPublicAsset(request) {
    const cache = await caches.open(STATIC_CACHE);
    const cached = await cache.match(request);
    if (cached) {
        return cached;
    }

    try {
        const response = await fetch(request);
        if (response.ok && response.type === 'basic' && !response.headers.has('Set-Cookie')) {
            await cache.put(request, response.clone());
        }

        return response;
    } catch {
        return new Response('', {
            status: 503,
            statusText: 'Offline',
            headers: { 'Cache-Control': 'no-store' },
        });
    }
}

async function networkNavigation(request) {
    try {
        // Never cache HTML documents. Authenticated, tenant-specific, and guest data
        // must always come from the server; offline navigation gets only a safe shell.
        return await fetch(request);
    } catch {
        const offline = await caches.match('/offline.html');
        if (offline) {
            return offline;
        }

        return new Response('Koneksi terputus. Sambungkan internet lalu coba lagi.', {
            status: 503,
            headers: {
                'Content-Type': 'text/plain; charset=utf-8',
                'Cache-Control': 'no-store',
            },
        });
    }
}
