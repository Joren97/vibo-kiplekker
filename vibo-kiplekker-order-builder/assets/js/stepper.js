(() => {
    'use strict';
    let busy = false;
    const selector = '[data-vibo-stepper]';
    function lock(root, value) {
        root.setAttribute('aria-busy', String(value));
        root.querySelectorAll('button, input').forEach(el => {
            if (value) { el.dataset.viboDisabled = String(el.disabled); el.disabled = true; }
            else if ('viboDisabled' in el.dataset) { el.disabled = el.dataset.viboDisabled === 'true'; delete el.dataset.viboDisabled; }
        });
    }
    function enhance(root) {
        if (!root) return;
        root.querySelectorAll('input[type=number]').forEach(input => {
            if (input.parentElement.classList.contains('vibo-ob__quantity')) return;
            const wrapper = document.createElement('span'); wrapper.className = 'vibo-ob__quantity';
            input.before(wrapper); wrapper.append(input);
            for (const delta of [-1, 1]) {
                const button = document.createElement('button'); button.type = 'button';
                button.textContent = delta < 0 ? '−' : '+';
                button.setAttribute('aria-label', delta < 0 ? 'Aantal verminderen' : 'Aantal verhogen');
                button.addEventListener('click', () => { if (!busy) { if (delta < 0) input.stepDown(); else input.stepUp(); } });
                if (delta < 0) wrapper.prepend(button); else wrapper.append(button);
            }
        });
        root.querySelectorAll('.vibo-ob__option').forEach(card => {
            const form = card.querySelector('form');
            if (form && form.querySelector('[name=vibo_action][value=select_menu]')) {
                card.addEventListener('click', e => { if (!busy && !e.target.closest('button,a,input,label')) form.requestSubmit(); });
            }
        });
    }
    document.addEventListener('submit', async event => {
        const form = event.target;
        const root = form.closest(selector);
        if (!root) return;
        if (busy) { event.preventDefault(); return; }
        const data = new FormData(form);
        const action = data.get('vibo_action');
        if (action === 'checkout') { busy = true; lock(root, true); /* hidden inputs must remain successful controls */ root.querySelectorAll('input[type=hidden]').forEach(el => {el.disabled = false;}); return; }
        if (!window.fetch || !window.DOMParser) return;
        event.preventDefault(); busy = true;
        const feedback = root.querySelector('.vibo-ob__feedback');
        feedback.textContent = 'Even geduld…'; lock(root, true);
        try {
            const response = await fetch(form.action, {method:'POST', body:data, credentials:'same-origin', redirect:'follow', cache:'no-store'});
            if (!response.ok) throw new Error('Request failed');
            const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
            const next = doc.querySelector(selector);
            if (!next) throw new Error('Missing stepper');
            // Replace all forms together so every form receives the rotated session token.
            root.replaceWith(next); enhance(next);
            const heading = next.querySelector('h3') || next.querySelector('h2');
            if (heading) { heading.tabIndex = -1; heading.focus({preventScroll:true}); }
            if (root.dataset.stage !== next.dataset.stage) next.scrollIntoView({block:'start', behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth'});
            const status = next.querySelector('.vibo-ob__feedback');
            if (!next.querySelector('.woocommerce-error, .wc-block-components-notice-banner.is-error')) status.textContent = action === 'add_menu' || action === 'add_dessert' ? 'Toegevoegd aan je winkelmandje.' : action === 'remove' || action === 'decrement' ? 'Winkelmandje bijgewerkt.' : '';
        } catch (error) {
            // Never replay a mutation after an uncertain network result. Reload to reconcile.
            feedback.textContent = 'De verbinding werd onderbroken. Vernieuw de pagina om je bestelling te controleren.';
            const reload = document.createElement('button'); reload.type='button'; reload.textContent='Pagina vernieuwen'; reload.addEventListener('click',()=>location.reload()); feedback.append(' ',reload);
            return;
        } finally { if (!root.isConnected) busy = false; }
    });
    window.addEventListener('pageshow', () => { busy = false; document.querySelectorAll(selector).forEach(root=>lock(root,false)); });
    document.querySelectorAll(selector).forEach(enhance);
})();
