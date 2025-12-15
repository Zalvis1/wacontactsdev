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

// // Push notification event listener
// self.addEventListener('push', function(event) {
//     let data = {};
//     if (event.data) {
//         data = event.data.json();
//     }

//     const title = data.title || 'Wacontacts Notification';
//     const options = {
//         body: data.body || 'You have a new notification.',
//         icon: 'assets/images/logo_mow.png',
//         badge: 'assets/images/logo_mow.png',
//         data: data.url || '/',
//         actions: [
//             {action: 'open', title: 'Open App'}
//         ]
//     };

//     event.waitUntil(
//         self.registration.showNotification(title, options)
//     );
// });

// self.addEventListener('notificationclick', function(event) {
//     event.notification.close();

//     event.waitUntil(
//         clients.matchAll({type: 'window'}).then(function(clientList) {
//             for (const client of clientList) {
//                 if (client.url === event.notification.data && 'focus' in client) {
//                     return client.focus();
//                 }
//             }
//             if (clients.openWindow) {
//                 return clients.openWindow(event.notification.data);
//             }
//         })
//     );
// });

self.addEventListener('push', function(event) {
    let data = {};
    if (event.data) {
        data = event.data.json();
    }

    const payload = {
        title: data.title || 'Wacontacts Notification',
        body: data.body || 'You have a new notification.',
        icon: 'assets/images/logo_mow.png',
        url: data.url || '/'
    };

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function(clientList) {
            if (clientList.length > 0) {
                clientList.forEach(client => client.postMessage(payload));
            } else {
                self.registration.showNotification(payload.title, {
                    body: payload.body,
                    icon: payload.icon,
                    data: payload.url
                });
            }
        })
    );
});

self.addEventListener('notificationclick', function(event) {
    event.notification.close();
    event.waitUntil(
        clients.matchAll({ type: 'window' }).then(function(clientList) {
            for (const client of clientList) {
                if (client.url === event.notification.data && 'focus' in client) {
                    return client.focus();
                }
            }
            if (clients.openWindow) {
                return clients.openWindow(event.notification.data);
            }
        })
    );
});


