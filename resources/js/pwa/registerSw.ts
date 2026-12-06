export function registerPublicServiceWorker(): void {
    if (typeof window === 'undefined' || !('serviceWorker' in navigator)) {
        return;
    }

    if (window.location.pathname.startsWith('/admin')) {
        return;
    }

    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(() => {
            // Silently ignore registration failures in restricted browser environments.
        });
    });
}
