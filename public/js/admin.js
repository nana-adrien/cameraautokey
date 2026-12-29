/*
 * Administration CAMER AUTO KEY.
 * - [data-drawer-open="id"] ouvre le panneau <dialog id="id">.
 * - a[data-drawer-link] charge le formulaire de la page liée dans le panneau commun (sinon, la page s'ouvre normalement).
 * - Un formulaire de panneau est envoyé sans quitter la page : erreurs sous les champs, rechargement si tout va bien.
 * - form[data-confirm] demande confirmation avant l'envoi.
 */
(function () {
    const texts = document.body.dataset;

    const showErrors = (form, errors) => {
        form.querySelectorAll('.err').forEach((node) => node.remove());
        let first = null;
        Object.entries(errors).forEach(([key, messages]) => {
            const name = key.split('.').map((part, i) => (i ? `[${part}]` : part)).join('');
            const input = [...form.elements].find((el) => el.name === name && el.type !== 'hidden');
            const node = document.createElement('div');
            node.className = 'err';
            node.setAttribute('role', 'alert');
            node.textContent = messages[0];
            const field = input && input.closest('.field');
            if (field) field.append(node); else form.prepend(node);
            first = first || input || node;
        });
        form.dispatchEvent(new CustomEvent('steps:error'));
        if (first && first.focus) first.focus();
        if (first) first.scrollIntoView({ block: 'center' });
    };

    const open = (drawer) => { drawer.dataset.dirty = ''; drawer.showModal(); };
    const close = (drawer) => {
        if (drawer.dataset.dirty && !window.confirm(drawer.dataset.discard)) return;
        drawer.querySelectorAll('form').forEach((form) => form.reset());
        drawer.querySelectorAll('.err').forEach((node) => node.remove());
        drawer.dataset.dirty = '';
        drawer.close();
    };

    const openLink = async (link) => {
        const drawer = document.getElementById('drawer-remote');
        const body = drawer.querySelector('.drawer-body');
        drawer.querySelector('h2').textContent = link.dataset.drawerTitle || link.textContent.trim();
        body.textContent = texts.loading;
        open(drawer);
        try {
            const response = await fetch(link.href, { credentials: 'same-origin' });
            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const form = page.querySelector('form[data-drawer-form]');
            if (!response.ok || !form) throw new Error();
            const title = page.querySelector('.page-head h1');
            if (title) drawer.querySelector('h2').textContent = title.textContent.trim();
            form.classList.remove('card');
            body.replaceChildren(document.adoptNode(form));
            if (form.dataset.steps) window.initSteps(form);
            const field = form.querySelector('input:not([type=hidden]), select, textarea');
            if (field) field.focus();
        } catch (e) {
            window.location.href = link.href;
        }
    };

    document.addEventListener('click', (event) => {
        const opener = event.target.closest('[data-drawer-open]');
        if (opener) return open(document.getElementById(opener.dataset.drawerOpen));

        const link = event.target.closest('a[data-drawer-link]');
        if (link && !event.metaKey && !event.ctrlKey && !event.shiftKey) {
            event.preventDefault();
            return openLink(link);
        }

        const drawer = event.target.closest('dialog.drawer');
        if (drawer && (event.target === drawer || event.target.closest('[data-drawer-close]'))) {
            event.preventDefault();
            close(drawer);
        }
    });

    document.querySelectorAll('dialog.drawer').forEach((drawer) => {
        drawer.addEventListener('cancel', (event) => { event.preventDefault(); close(drawer); });
        drawer.addEventListener('input', () => { drawer.dataset.dirty = '1'; });
    });

    document.addEventListener('submit', async (event) => {
        const form = event.target;
        if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) return event.preventDefault();
        if (!form.closest('dialog.drawer')) return;

        event.preventDefault();
        const button = form.querySelector('button:not([type=button])');
        if (button) button.disabled = true;
        try {
            // « manual » : le message de réussite reste en session et s'affiche au rechargement.
            const response = await fetch(form.action, {
                method: 'POST', body: new FormData(form), credentials: 'same-origin', redirect: 'manual', headers: { Accept: 'application/json' },
            });
            if (response.type === 'opaqueredirect' || response.ok) return window.location.reload();
            if (response.status === 422) showErrors(form, (await response.json()).errors);
            else showErrors(form, { '': [response.status === 401 || response.status === 419 ? texts.expired : texts.failed] });
        } catch (e) {
            showErrors(form, { '': [texts.failed] });
        }
        if (button) button.disabled = false;
    });
})();
