/*
 * Thème clair / sombre CAMER AUTO KEY (site et administration).
 * Par défaut, le thème suit le réglage du système ; un clic sur
 * [data-theme-toggle] bascule et mémorise le choix dans le navigateur.
 */
(function () {
    const root = document.documentElement;
    const media = window.matchMedia('(prefers-color-scheme: dark)');
    const current = () => root.getAttribute('data-theme') || (media.matches ? 'dark' : 'light');

    const sync = () => {
        const dark = current() === 'dark';
        document.querySelectorAll('[data-theme-toggle]').forEach((button) => button.setAttribute('aria-pressed', String(dark)));
        const meta = document.querySelector('meta[name="theme-color"]');
        if (meta) {
            meta.dataset.light = meta.dataset.light || meta.content;
            meta.content = dark ? '#0e1424' : meta.dataset.light;
        }
    };

    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-theme-toggle]');
        if (!button) return;
        const next = current() === 'dark' ? 'light' : 'dark';
        root.setAttribute('data-theme', next);
        try { localStorage.setItem('cak-theme', next); } catch (e) {}
        sync();
    });

    media.addEventListener('change', sync);
    sync();
})();
