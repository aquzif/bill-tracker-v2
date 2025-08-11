// service-worker.js

// Skip the caching part
self.addEventListener('install', (event) => {
    self.skipWaiting();  // Force the service worker to become active immediately
});

// Activate event
self.addEventListener('activate', (event) => {
    event.waitUntil(self.clients.claim());  // Take control of all clients (pages) immediately
});

// Fetch event (don't cache anything, just allow the default network request)
self.addEventListener('fetch', (event) => {
    event.respondWith(fetch(event.request));  // Always fetch from the network
});
