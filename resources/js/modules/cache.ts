export async function getCachedData(cacheName: string, url: string) {
    const cacheStorage = await caches.open(cacheName);
    const cachedResponse = await cacheStorage.match(url);

    if (!cachedResponse || !cachedResponse.ok) {
        return false;
    }

    return await cachedResponse.json();
}

export async function deleteOldCaches(currentCache: string|null = null) {
    const keys = await caches.keys();

    for (const key of keys) {
        const isOurCache = key.startsWith("_navigation-");
        if (currentCache === key || !isOurCache) {
            continue;
        }
        caches.delete(key);
    }
}
