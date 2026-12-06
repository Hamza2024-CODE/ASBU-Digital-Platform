/* ASBU Digital Platform Service Worker — Strict Public/Admin Cache Isolation */
const STATIC_CACHE = 'asbu-static-v1';
const PUBLIC_PAGE_CACHE = 'asbu-public-pages-v1';

const PRECACHE_URLS = [
    '/offline',
    '/manifest.webmanifest',
    '/images/brand/asbu-emblem.png',
    '/icons/icon-192x192.png',
    '/icons/icon-512x512.png',
];

const EXCLUDED_PREFIXES = ['/admin', '/login', '/logout', '/mfa', '/sanctum', '/api/'];

function isExcludedRequest(request, url) {
    if (request.method !== 'GET') return true;
    if (url.origin !== self.location.origin) return true;
    return EXCLUDED_PREFIXES.some((prefix) => url.pathname.startsWith(prefix));
}

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches
            .open(STATIC_CACHE)
            .then((cache) => cache.addAll(PRECACHE_URLS))
            .then(() => self.skipWaiting()),
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((keys) =>
                Promise.all(
                    keys
                        .filter((k) => k !== STATIC_CACHE && k !== PUBLIC_PAGE_CACHE)
                        .map((k) => caches.delete(k)),
                ),
            )
            .then(() => self.clients.claim()),
    );
});

self.addEventListener('fetch', (event) => {
    const url = new URL(event.request.url);
    if (isExcludedRequest(event.request, url)) {
        return;
    }

    if (
        url.pathname.startsWith('/build/') ||
        url.pathname.startsWith('/images/') ||
        url.pathname.startsWith('/icons/')
    ) {
        event.respondWith(
            caches.match(event.request).then(
                (cached) =>
                    cached ||
                    fetch(event.request).then((response) => {
                        if (response.ok) {
                            const copy = response.clone();
                            caches.open(STATIC_CACHE).then((c) => c.put(event.request, copy));
                        }
                        return response;
                    }),
            ),
        );
        return;
    }

    if (event.request.mode === 'navigate') {
        event.respondWith(
            fetch(event.request)
                .then((response) => {
                    if (response.ok && /^\/(ar|en|fr)(\/|$)/.test(url.pathname)) {
                        const copy = response.clone();
                        caches.open(PUBLIC_PAGE_CACHE).then((c) => c.put(event.request, copy));
                    }
                    return response;
                })
                .catch(async () => {
                    const cached = await caches.match(event.request);
                    return cached || caches.match('/offline');
                }),
        );
    }
});

self.addEventListener('push', (event) => {
    const payload = event.data ? event.data.json() : {};
    const title = payload.title || 'ASBU Digital Platform';
    const options = {
        body: payload.body || 'New institutional announcement available.',
        icon: '/icons/icon-192x192.png',
        badge: '/images/brand/asbu-emblem.png',
        data: { url: payload.url || '/ar' },
    };
    event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const targetUrl = event.notification.data?.url || '/ar';
    event.waitUntil(self.clients.openWindow(targetUrl));
});
