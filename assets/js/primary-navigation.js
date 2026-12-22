/** Accessible desktop disclosure navigation. */
(() => {
    'use strict';
    const menu = document.querySelector('#site-navigation #primary-menu');
    if (!menu) return;
    const entries = [];
    const close = entry => {
        entry.item.classList.remove('is-dropdown-open');
        entry.button.setAttribute('aria-expanded', 'false');
    };
    const open = entry => {
        entries.forEach(other => { if (other !== entry) close(other); });
        entry.item.classList.add('is-dropdown-open');
        entry.button.setAttribute('aria-expanded', 'true');
    };
    Array.from(menu.children).forEach((item, index) => {
        const link = item.querySelector(':scope > a');
        const submenu = item.querySelector(':scope > .sub-menu');
        if (!link || !submenu) return;
        submenu.id = submenu.id || `conferp-primary-submenu-${index + 1}`;
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'primary-navigation__dropdown-toggle';
        button.setAttribute('aria-label', `Submenu: ${link.textContent.trim()}`);
        button.setAttribute('aria-controls', submenu.id);
        button.setAttribute('aria-expanded', 'false');
        item.insertBefore(button, submenu);
        const entry = { item, button, submenu };
        entries.push(entry);
        button.addEventListener('click', () => {
            if (button.getAttribute('aria-expanded') === 'true') close(entry);
            else open(entry);
        });
        item.addEventListener('pointerenter', event => {
            if (event.pointerType === 'mouse' && !entries.some(other => other !== entry && other.submenu.contains(document.activeElement))) open(entry);
        });
        item.addEventListener('pointerleave', event => {
            if (event.pointerType === 'mouse' && !item.contains(document.activeElement)) close(entry);
        });
        item.addEventListener('focusout', event => {
            if (!item.contains(event.relatedTarget)) close(entry);
        });
        item.addEventListener('keydown', event => {
            if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
                event.preventDefault();
                event.stopPropagation();
                close(entry);
                button.focus();
            }
        });
    });
    menu.classList.add('has-disclosure-navigation');
    document.addEventListener('pointerdown', event => {
        entries.forEach(entry => { if (!entry.item.contains(event.target)) close(entry); });
    });
})();
