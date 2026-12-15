const CACHE_NAME = 'mercado-inteligente-v1.0';
const OFFLINE_URL = '/mercado_inteligente/public/offline.html';

const STATIC_ASSETS = [
    '/mercado_inteligente/public/manifest.json',
    '/mercado_inteligente/public/offline.html',
    '/mercado_inteligente/public/assets/css/app.css',
    '/mercado_inteligente/public/assets/icons/icon-192.svg',
    '/mercado_inteligente/public/assets/icons/icon-512.svg'
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_ASSETS))
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys.filter((key) => key !== CACHE_NAME).map((key) => caches.delete(key))
            )
        )
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    const req = event.request;

    // Nunca cachear peticiones POST (formularios, compras, logins, CSRF)
    if (req.method !== 'GET') {
        return;
    }

    // Navegación HTML: Network-First con respaldo en caché o offline.html
    if (req.mode === 'navigate') {
        event.respondWith(
            fetch(req)
                .then((networkRes) => {
                    const copy = networkRes.clone();
                    caches.open(CACHE_NAME).then((cache) => cache.put(req, copy));
                    return networkRes;
                })
                .catch(async () => {
                    const cachedPage = await caches.match(req);
                    return cachedPage || caches.match(OFFLINE_URL);
                })
        );
        return;
    }

    // Recursos estáticos (CSS, JS, iconos, imágenes): Cache-First con actualización en segundo plano
    event.respondWith(
        caches.match(req).then((cached) => {
            const fetchPromise = fetch(req)
                .then((networkRes) => {
                    if (networkRes && networkRes.status === 200) {
                        const copy = networkRes.clone();
                        caches.open(CACHE_NAME).then((cache) => cache.put(req, copy));
                    }
                    return networkRes;
                })
                .catch(() => cached);

            return cached || fetchPromise;
        })
    );
});
