const filesToCache = [
    '/offline'
];

const preLoad = function () {
    return caches.open('my-app-cache').then(function (cache) {
        // caching index and important routes
        return cache.addAll(filesToCache);
    });
}

self.addEventListener('install', function (event) {
    event.waitUntil(preLoad());
});

const checkResponse = function (request) {
    return new Promise(function (fulfill, reject) {
        fetch(request).then(function (response) {
            if (response.status !== 404) {
                console.log(`Caching: ${request.url}`); // Log successful caching
                fulfill(response);
            } else {
                console.error(`Failed to fetch: ${request.url}`); // Log fetch failure
                reject();
            }
        }, reject);
    });
}

const addToCache = function (request) {
    return caches.open('my-app-cache').then(function (cache) {
        return fetch(request).then(function (response) {
            console.log(`Cached: ${request.url}`); // Log successful cache addition
            return cache.put(request, response);
        });
    });
}

const returnFromCache = function (request) {
    return caches.open('my-app-cache').then(function (cache) {
        return cache.match(request).then(function (matching) {
            if (!matching || matching.status === 404) {
                return cache.match('/offline');
            } else {
                return matching;
            }
        });
    });
}

self.addEventListener('fetch', function (event) {
    event.respondWith(
        checkResponse(event.request).catch(function () {
            return returnFromCache(event.request);
        })
    );
    if (!event.request.url.startsWith('http')) {
        event.waitUntil(addToCache(event.request));
    }
});

self.addEventListener("push", event => {
    if (!event.data) return;

    const data = event.data.json().notification;

    self.registration.showNotification(data.title, {
        body: data.body,
        icon: data.icon,
        data: data.data,
    });
});

self.addEventListener("notificationclick", event => {
    event.notification.close();

    const url = event.notification.data.url;

    event.waitUntil(
        clients.matchAll({ type: "window", includeUncontrolled: true }).then(clientList => {
            for (const client of clientList) {
                if (client.url === url && "focus" in client) return client.focus();
            }
            if (clients.openWindow) return clients.openWindow(url);
        })
    );
});
