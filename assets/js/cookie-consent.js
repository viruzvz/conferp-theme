(() => {
    'use strict';
    const key = 'conferp_cookie_consent';
    const version = 1;
    const duration = 180 * 86400000;
    const defaults = () => ({ analytics: false, external: false });
    function read() {
        try {
            const v = JSON.parse(localStorage.getItem(key));
            if (v && v.version === version && v.expires > Date.now() && typeof v.analytics === 'boolean' && typeof v.external === 'boolean') return v;
        } catch (_) {}
        return null;
    }
    let consent = read();
    const allowed = category => ['analytics', 'external'].includes(category) && consent?.[category] === true && consent.expires > Date.now();
    window.conferpConsent = { allows: allowed };
    function activate() {
        document.querySelectorAll('script[type="text/plain"][data-conferp-consent]').forEach(source => {
            if (!allowed(source.dataset.conferpConsent) || source.dataset.activated) return;
            source.dataset.activated = 'true';
            const script = document.createElement('script');
            for (const attr of source.attributes) {
                if (!['type','data-conferp-consent','data-activated','data-src'].includes(attr.name)) script.setAttribute(attr.name, attr.value);
            }
            if (source.dataset.src) script.src = source.dataset.src;
            script.async = false;
            script.textContent = source.textContent;
            source.after(script);
        });
    }
    function init() {
        const banner = document.getElementById('conferp-cookie-consent');
        if (!banner) return;
        const panel = document.getElementById('conferp-cookie-preferences');
        const toggle = banner.querySelector('[data-consent-action="settings"]');
        const analytics = banner.querySelector('[name="analytics"]');
        const external = banner.querySelector('[name="external"]');
        let trigger = null;
        function showSettings(open) {
            panel.hidden = !open;
            toggle.setAttribute('aria-expanded', String(open));
        }
        function open(button) {
            trigger = button;
            analytics.checked = allowed('analytics');
            external.checked = allowed('external');
            banner.hidden = false;
            showSettings(true);
            banner.querySelector('h2').focus();
        }
        function save(values) {
            const revoked = ['analytics','external'].some(c => allowed(c) && !values[c]);
            consent = { ...values, version, expires: Date.now() + duration };
            let persisted = false;
            try { localStorage.setItem(key, JSON.stringify(consent)); persisted = true; } catch (_) {}
            banner.hidden = true;
            if (trigger && trigger.isConnected && !trigger.hidden) trigger.focus();
            window.dispatchEvent(new CustomEvent('conferp:consent-change', { detail: {...values} }));
            if (revoked && persisted) { location.reload(); return; }
            activate();
        }
        banner.hidden = !!consent;
        banner.addEventListener('click', event => {
            const action = event.target.closest('[data-consent-action]')?.dataset.consentAction;
            if (action === 'settings') showSettings(panel.hidden);
            if (action === 'reject') save(defaults());
            if (action === 'accept') save({analytics:true, external:true});
            if (action === 'save') save({analytics:analytics.checked, external:external.checked});
        });
        document.addEventListener('click', event => {
            const button = event.target.closest('[data-conferp-cookie-settings], .conferp-cookie-settings');
            if (button) { event.preventDefault(); open(event.target.closest('button, a') || button); }
        });
        activate();
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
