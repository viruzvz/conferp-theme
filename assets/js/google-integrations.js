(() => {
    'use strict';
    const config = window.conferpGoogleConfig;
    if (!config || !window.conferpConsent || window.conferpGoogleInitialized) return;
    window.conferpGoogleInitialized = true;
    const disableKey = 'ga-disable-' + config.measurementId;
    let loaded = false;
    let previousAllowed = false;
    window.dataLayer = window.dataLayer || [];
    function gtag() { window.dataLayer.push(arguments); }
    const state = analytics => ({
        analytics_storage: analytics ? 'granted' : 'denied',
        ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied'
    });
    gtag('consent', 'default', state(false));
    function clearAnalyticsCookies() {
        const names = document.cookie.split(';').map(c => c.trim().split('=')[0])
            .filter(n => n === '_ga' || n.startsWith('_ga_'));
        const paths = new Set(['/']);
        const parts = location.pathname.split('/').filter(Boolean);
        for (let i = 1; i <= parts.length; i++) paths.add('/' + parts.slice(0, i).join('/'));
        for (const name of names) for (const path of paths) {
            const expired = name + '=; Max-Age=0; path=' + path;
            document.cookie = expired;
            document.cookie = expired + '; domain=' + location.hostname;
            const labels = location.hostname.split('.');
            for (let i = 1; i < labels.length - 1; i++) {
                document.cookie = expired + '; domain=' + labels.slice(i).join('.');
            }
        }
    }
    function sync() {
        const allowed = window.conferpConsent.allows('analytics');
        window[disableKey] = !allowed;
        if (!allowed) {
            if (loaded && previousAllowed) gtag('consent', 'update', state(false));
            previousAllowed = false;
            clearAnalyticsCookies();
            return;
        }
        if (!previousAllowed) gtag('consent', 'update', state(true));
        previousAllowed = true;
        if (loaded) return;
        loaded = true;
        window.dataLayer.push({'gtm.start': Date.now(), event: 'gtm.js'});
        const script = document.createElement('script');
        script.async = true;
        script.src = 'https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent(config.containerId);
        document.head.appendChild(script);
    }
    window.addEventListener('conferp:consent-change', sync);
    sync();
})();
