/*
 * Longs formulaires en plusieurs étapes : form[data-steps] contenant des fieldset[data-step="Titre"].
 * Sans JavaScript, toutes les étapes restent affichées à la suite.
 * Avec [data-steps-free] (modification), on va directement à l'étape voulue et on enregistre à tout moment.
 */
window.initSteps = function (form) {
    if (form.dataset.stepsReady) return;
    form.dataset.stepsReady = '1';
    const text = JSON.parse(form.dataset.steps);
    const free = 'stepsFree' in form.dataset;
    const steps = [...form.querySelectorAll('fieldset[data-step]')];
    const submit = form.querySelector('button:not([type=button])');
    const node = (tag, className, content) => {
        const el = document.createElement(tag);
        if (className) el.className = className;
        if (content) el.textContent = content;
        return el;
    };
    let current = 0;

    const head = node('div', 'steps-head');
    const count = node('span', 'steps-count');
    const title = node('b', 'steps-title');
    title.tabIndex = -1;
    const bar = node('div', 'steps-bar');
    const tabs = steps.map((step, i) => {
        const tab = node('button');
        tab.type = 'button';
        tab.title = step.dataset.step;
        tab.setAttribute('aria-label', `${i + 1}. ${step.dataset.step}`);
        tab.addEventListener('click', () => (i <= current || free ? show(i) : advance(i)));
        bar.append(tab);
        return tab;
    });
    head.append(count, title, bar);
    steps[0].before(head);

    const nav = node('div', 'steps-nav');
    const back = node('button', 'steps-back', text.back);
    const next = node('button', 'steps-next', text.next);
    back.type = next.type = 'button';
    back.addEventListener('click', () => show(current - 1));
    next.addEventListener('click', () => advance(current + 1));
    steps[steps.length - 1].after(nav);
    nav.append(back, next);

    const show = (i, focus = true) => {
        current = i;
        steps.forEach((step, n) => { step.hidden = n !== i; });
        tabs.forEach((tab, n) => {
            tab.classList.toggle('done', n <= i);
            if (n === i) tab.setAttribute('aria-current', 'step'); else tab.removeAttribute('aria-current');
        });
        count.textContent = text.progress.replace(':current', i + 1).replace(':total', steps.length);
        title.textContent = steps[i].dataset.step;
        back.hidden = i === 0;
        next.hidden = i === steps.length - 1;
        submit.hidden = !free && i !== steps.length - 1;
        if (focus) {
            title.focus({ preventScroll: true });
            if (head.getBoundingClientRect().top < 70) head.scrollIntoView({ block: 'center' });
        }
    };

    /** Première étape, avant la limite, dont un champ est à corriger. */
    const invalidBefore = (limit) => steps.findIndex((step, i) => i < limit && [...step.elements].some((el) => !el.checkValidity()));
    const advance = (target) => {
        const wrong = invalidBefore(target);
        show(wrong < 0 ? target : wrong);
        if (wrong >= 0) [...steps[wrong].elements].find((el) => !el.checkValidity()).reportValidity();
        return wrong < 0;
    };

    const showError = () => {
        const i = steps.findIndex((step) => step.querySelector('.err, .inp-err'));
        if (i >= 0) show(i, false);
    };

    // Le navigateur ne peut pas signaler un champ masqué : la vérification se fait ici, étape par étape.
    form.noValidate = true;
    form.addEventListener('submit', (event) => {
        const last = steps.length - 1;
        const isReady = free || current === last ? invalidBefore(steps.length) < 0 : false;
        if (isReady) return;
        event.preventDefault();
        event.stopImmediatePropagation();
        advance(free || current === last ? steps.length : current + 1);
    }, true);
    form.addEventListener('reset', () => show(0, false));
    form.addEventListener('steps:error', showError);

    show(0, false);
    showError();
};
document.querySelectorAll('form[data-steps]').forEach(window.initSteps);
