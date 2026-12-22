/* VLibras: carrega o widget oficial somente por solicitação do visitante. */
(() => {
    'use strict';
    const base = 'https://vlibras.gov.br/app';
    let pending;
    let initialized = false;
    function load() {
        if (pending) return pending;
        pending = new Promise((resolve, reject) => {
            let root = document.querySelector('[vw]');
            if (!root) {
                root = document.createElement('div');
                root.setAttribute('vw', '');
                root.className = 'enabled';
                root.innerHTML = '<div vw-access-button class="active"></div><div vw-plugin-wrapper><div class="vw-plugin-top-wrapper"></div></div>';
                document.body.append(root);
            }
            function start() {
                try {
                    if (!initialized) { new window.VLibras.Widget(base); initialized = true; }
                    resolve(root);
                } catch (error) { reject(error); }
            }
            if (window.VLibras && window.VLibras.Widget) { start(); return; }
            const script = document.createElement('script');
            script.src = base + '/vlibras-plugin.js';
            script.async = true;
            const timer = setTimeout(() => { script.remove(); reject(new Error('Timeout')); }, 20000);
            script.onload = () => { clearTimeout(timer); start(); };
            script.onerror = () => { clearTimeout(timer); script.remove(); reject(new Error('VLibras indisponível')); };
            document.head.append(script);
        }).catch(error => { pending = null; throw error; });
        return pending;
    }
    let busy = false;
    document.addEventListener('click', async event => {
        const button = event.target.closest('[data-conferp-vlibras]');
        if (!button || busy) return;
        busy = true;
        button.setAttribute('aria-busy', 'true');
        try {
            const root = await load();
            // Aguarda a montagem assíncrona do acionador oficial.
            for (let i = 0; i < 100; i++) {
                const trigger = root.querySelector('[vw-access-button]');
                if (trigger && trigger.children.length && trigger.getClientRects().length) {
                    trigger.click();
                    return;
                }
                await new Promise(resolve => setTimeout(resolve, 100));
            }
            // O acionador oficial permanece disponível quando o serviço termina de carregar.
            window.alert('O VLibras está carregando. Utilize o botão oficial quando aparecer na tela.');
        } catch (error) {
            window.alert('Não foi possível carregar o VLibras. Tente novamente em instantes.');
        } finally {
            busy = false;
            button.removeAttribute('aria-busy');
        }
    });
})();
