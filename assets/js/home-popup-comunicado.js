(() => {
  'use strict';
  const init = () => {
    const root = document.getElementById('conferp-home-popup');
    if (!root || !window.bootstrap?.Modal) return;
    const key = 'conferp_home_comunicado_v1';
    try { if (sessionStorage.getItem(key) === '1') return; } catch (_) {}
    const banner = document.getElementById('conferp-cookie-consent');
    let timer, shown = false, previousFocus;
    const modal = bootstrap.Modal.getOrCreateInstance(root, { keyboard: true, backdrop: true });
    const blocked = () => banner && !banner.hidden;
    const schedule = () => {
      clearTimeout(timer);
      if (shown || blocked()) return;
      timer = setTimeout(() => {
        if (shown || blocked() || document.querySelector('.modal.show')) return;
        previousFocus = document.activeElement;
        modal.show();
      }, 3000);
    };
    const observer = banner ? new MutationObserver(schedule) : null;
    if (observer) observer.observe(banner, { attributes: true, attributeFilter: ['hidden'] });
    window.addEventListener('conferp:consent-change', schedule);
    root.addEventListener('shown.bs.modal', () => {
      shown = true;
      try { sessionStorage.setItem(key, '1'); } catch (_) {}
      observer?.disconnect();
      window.removeEventListener('conferp:consent-change', schedule);
      root.querySelector('.btn-close')?.focus();
    });
    root.addEventListener('hidden.bs.modal', () => {
      if (previousFocus instanceof HTMLElement && previousFocus.isConnected) previousFocus.focus();
    });
    schedule();
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
  else init();
})();
