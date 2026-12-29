/* Scripts communs aux deux sites (clés + garage). */
(function () {
    /* Menu mobile plein écran */
    const btn = document.getElementById('menu-btn'), nav = document.getElementById('nav-links');
    if (btn && nav) {
        const toggle = (open) => {
            nav.classList.toggle('show', open); btn.classList.toggle('active', open);
            document.body.classList.toggle('nav-open', open); btn.setAttribute('aria-expanded', open);
        };
        btn.addEventListener('click', () => toggle(!nav.classList.contains('show')));
        const close = nav.querySelector('[data-close-menu]');
        if (close) close.addEventListener('click', () => toggle(false));
        nav.querySelectorAll('.has-sub > a').forEach((a) => a.addEventListener('click', (e) => {
            if (window.innerWidth > 900) return;
            e.preventDefault(); a.parentElement.classList.toggle('active-mobile');
        }));
        nav.querySelectorAll('li:not(.has-sub) > a[href*="#"], .sub-menu a[href*="#"]').forEach((a) => a.addEventListener('click', () => toggle(false)));
    }

    /* Logo de l'en-tête : bascule vers l'autre entreprise quand sa section passe au milieu de l'écran. */
    const zone = document.querySelector('[data-brand-switch]');
    const roll = document.querySelector('.brand-roll');
    if (zone && roll && 'IntersectionObserver' in window) {
        const faces = roll.querySelectorAll('.brand-face');
        new IntersectionObserver(([entry]) => {
            const garage = entry.isIntersecting === (zone.dataset.brandSwitch === 'garage');
            document.body.classList.toggle('brand-garage', garage);
            faces[0].setAttribute('aria-hidden', garage ? 'true' : 'false');
            faces[1].setAttribute('aria-hidden', garage ? 'false' : 'true');
        }, { rootMargin: '-45% 0px -45% 0px' }).observe(zone);
    }

    /* Carrousels de photos (.hero-slider) : fondu toutes les 6 s */
    document.querySelectorAll('.hero-slider').forEach((slider) => {
        const slides = slider.querySelectorAll('.hero-slide');
        if (slides.length < 2) return;
        let i = [...slides].findIndex((s) => s.classList.contains('active'));
        if (i < 0) { i = 0; slides[0].classList.add('active'); }
        setInterval(async () => {
            if (document.hidden) return;
            const previous = slides[i];
            const next = slides[(i + 1) % slides.length];
            // Photo décodée avant d'apparaître : aucun à-coup pendant le fondu.
            try { await next.querySelector('img').decode(); } catch (e) { return; }
            i = (i + 1) % slides.length;
            previous.classList.replace('active', 'leaving');
            next.classList.add('active');
            setTimeout(() => previous.classList.remove('leaving'), 1500);
        }, 6000);
    });
})();

// Menus déroulants larges : centrés sous leur onglet, recalés pour ne jamais sortir de l'écran.
document.querySelectorAll('.nav-links li.has-mega').forEach(function (li) {
    var menu = li.querySelector('.mega-menu');
    if (!menu) return;
    function place() {
        if (window.innerWidth <= 980) return;
        menu.style.setProperty('--mega-shift', '0px');
        var r = menu.getBoundingClientRect(), margin = 16, shift = 0;
        if (r.right > window.innerWidth - margin) shift = window.innerWidth - margin - r.right;
        if (r.left + shift < margin) shift = margin - r.left;
        menu.style.setProperty('--mega-shift', Math.round(shift) + 'px');
    }
    li.addEventListener('mouseenter', place);
    li.addEventListener('focusin', place);
});

// Ouvert / Fermé (barre du haut) : bascule à l'heure dite si la page reste ouverte.
(function () {
    const hours = document.querySelector('.tb-hours[data-change-in]');
    const delay = hours ? Number(hours.dataset.changeIn) * 1000 : 0;
    if (!delay) return;
    const loadedAt = Date.now();
    const timer = setInterval(() => {
        if (Date.now() - loadedAt < delay) return;
        clearInterval(timer);
        hours.classList.toggle('is-open');
        hours.classList.toggle('is-closed');
        hours.querySelector('.tb-status').textContent = hours.dataset.otherStatus;
    }, 15000);
})();
