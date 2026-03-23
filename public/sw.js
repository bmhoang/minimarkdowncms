const CACHE_VERSION = 'minicms-v2';

const STATIC_ASSETS = [
    './assets/style.css',
    './assets/icon.svg',
    './assets/icon-192.png',
    './manifest.json'
];

function isStaticAsset(url) {
    const p = url.pathname;
    if (/\.(css|js|svg|png|jpg|jpeg|gif|webp|woff2?|ttf|ico)$/i.test(p)) {
        return true;
    }
    if (p.endsWith('manifest.json')) {
        return true;
    }
    return false;
}

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_VERSION).then((cache) => cache.addAll(STATIC_ASSETS))
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(keys.filter((k) => k !== CACHE_VERSION).map((k) => caches.delete(k)))
        )
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    const url = new URL(event.request.url);

    if (event.request.method !== 'GET') return;

    if (isStaticAsset(url)) {
        event.respondWith(
            caches.match(event.request).then((cached) =>
                cached || fetch(event.request).then((response) => {
                    if (response.ok) {
                        const clone = response.clone();
                        caches.open(CACHE_VERSION).then((cache) => cache.put(event.request, clone));
                    }
                    return response;
                })
            )
        );
        return;
    }

    // HTML and API: always network-first; do not cache HTML (avoids stale home/listings)
    event.respondWith(
        fetch(event.request)
            .then((response) => response)
            .catch(() =>
                caches.match(event.request).then((cached) =>
                    cached || new Response('<h1>Offline</h1><p>Please check your connection.</p>', {
                        headers: { 'Content-Type': 'text/html; charset=utf-8' }
                    })
                )
            )
    );
});
