/**
 * Service worker PWA micron: если сети нет, вместо страницы ошибки браузера показываем /offline.
 * Регистрируется в tpl/_dev/pwa.php (только не на локальном окружении), состояние запросов показывает
 * компонент _dev/network_status через window.updateNetworkStatus().
 */
const CACHE_NAME = 'micron-offline-v1';
const OFFLINE_URL = new URL('offline', self.registration.scope).toString();

const notifyClients = async status => {
    const clients = await self.clients.matchAll({type: 'window'});
    clients.forEach(client => client.postMessage({status}));
};

self.addEventListener('install', event => {
    event.waitUntil((async () => {
        const cache = await caches.open(CACHE_NAME);
        try {
            // cache: 'reload' - кладём в кеш свежую страницу, а не то, что уже лежит в кеше браузера
            await cache.add(new Request(OFFLINE_URL, {cache: 'reload'}));
        } catch (e) {
            console.warn('Offline page was not cached', e);
        }
        await self.skipWaiting();
    })());
});

self.addEventListener('activate', event => {
    event.waitUntil((async () => {
        const names = await caches.keys();
        await Promise.all(names.filter(name => name !== CACHE_NAME).map(name => caches.delete(name)));
        await self.clients.claim();
    })());
});

self.addEventListener('fetch', event => {
    const request = event.request;
    // Перехватываем только переходы по страницам сайта: статика, картинки и AJAX идут как обычно
    if (request.method !== 'GET' || request.mode !== 'navigate') {
        return;
    }
    const url = new URL(request.url);
    if (url.origin !== self.location.origin) {
        return;
    }

    event.respondWith((async () => {
        try {
            const response = await fetch(request);
            if ([500, 502, 503, 504].includes(response.status)) {
                throw new Error('Server error ' + response.status);
            }
            notifyClients('REQUEST_SUCCESSFUL');
            return response;
        } catch (e) {
            notifyClients('REQUEST_FAILED');
            const cache = await caches.open(CACHE_NAME);
            return (await cache.match(OFFLINE_URL)) || new Response('Нет интернета', {
                status: 503,
                headers: {'Content-Type': 'text/plain; charset=utf-8'},
            });
        }
    })());
});
