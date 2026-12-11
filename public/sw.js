/**
 * Cognitia service worker.
 *
 * It keeps only public things: site files (styles, scripts, fonts, images), the offline page and
 * Learning Hub pages a reader chose to save. Saved pages are fetched without cookies, so they are
 * the public version. Every other page and every POST request goes straight to the network and is
 * never stored, so child profiles, screenings, observations, appointments, reports and account
 * pages never reach a cache.
 */

const VERSION = 'v1';
const STATIC_CACHE = `cognitia-static-${VERSION}`;
const SAVED_PAGES_CACHE = `cognitia-saved-pages-${VERSION}`;
const OFFLINE_CACHE = `cognitia-offline-${VERSION}`;
const OFFLINE_URL = '/offline';
const KEEP = [STATIC_CACHE, SAVED_PAGES_CACHE, OFFLINE_CACHE];

const isStaticFile = (url) => /^\/(build|images|fonts)\//.test(url.pathname) || /^\/(favicon\.(ico|svg)|apple-touch-icon\.png|manifest\.webmanifest|icons\/)/.test(url.pathname);

const assetsIn = (html) => {
    const urls = new Set();
    const pattern = /(?:href|src)="([^"]+)"/g;
    let match;

    while ((match = pattern.exec(html)) !== null) {
        try {
            const url = new URL(match[1].replace(/&amp;/g, '&'), self.location.origin);

            if (url.origin === self.location.origin && isStaticFile(url)) {
                urls.add(url.href);
            }
        } catch (error) {
            // Not a URL.
        }
    }

    return [...urls];
};

self.addEventListener('install', (event) => {
    event.waitUntil((async () => {
        try {
            const response = await fetch(OFFLINE_URL, { credentials: 'omit' });

            if (response.ok) {
                const html = await response.clone().text();
                await (await caches.open(OFFLINE_CACHE)).put(OFFLINE_URL, response);
                const statics = await caches.open(STATIC_CACHE);
                await Promise.all(assetsIn(html).map((url) => statics.add(url).catch(() => {})));
            }
        } catch (error) {
            // Installed without the offline page; it is fetched again next time.
        }

        await self.skipWaiting();
    })());
});

self.addEventListener('activate', (event) => {
    event.waitUntil((async () => {
        const names = await caches.keys();
        await Promise.all(names.filter((name) => name.startsWith('cognitia-') && ! KEEP.includes(name)).map((name) => caches.delete(name)));
        await self.clients.claim();
    })());
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);

    if (request.method !== 'GET' || url.origin !== self.location.origin) {
        return;
    }

    // Site files: from the cache when present, otherwise from the network (and kept).
    if (isStaticFile(url)) {
        event.respondWith((async () => {
            const cached = await caches.match(request);

            if (cached) {
                return cached;
            }

            const response = await fetch(request);

            if (response.ok && response.type === 'basic') {
                (await caches.open(STATIC_CACHE)).put(request, response.clone());
            }

            return response;
        })());

        return;
    }

    // Pages: always the network. Offline, a saved Learning Hub page or the offline page instead.
    if (request.mode === 'navigate') {
        event.respondWith((async () => {
            try {
                return await fetch(request);
            } catch (error) {
                if (url.pathname.startsWith('/learn')) {
                    const saved = await (await caches.open(SAVED_PAGES_CACHE)).match(url.origin + url.pathname, { ignoreSearch: true });

                    if (saved) {
                        return saved;
                    }
                }

                return (await caches.match(OFFLINE_URL)) ?? new Response('Offline', { status: 503, headers: { 'Content-Type': 'text/plain' } });
            }
        })());
    }
});

self.addEventListener('message', (event) => {
    // On sign-out, drop any cache that is not one of the public ones above.
    if (event.data?.type === 'signed-out') {
        event.waitUntil((async () => {
            const names = await caches.keys();
            await Promise.all(names.filter((name) => ! KEEP.includes(name)).map((name) => caches.delete(name)));
        })());
    }
});
