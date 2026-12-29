/*
 * Graphiques de l'administration, sans bibliothèque.
 * - [data-chart] : évolution dans le temps, en barres ou en courbe.
 * - [data-donut] : répartition, en diagramme circulaire ou en barres.
 * Le type choisi est mémorisé dans le navigateur, graphique par graphique.
 */
(function () {
    const NS = 'http://www.w3.org/2000/svg';
    const locale = document.documentElement.lang || 'fr';
    const full = new Intl.NumberFormat(locale);
    const compact = new Intl.NumberFormat(locale, { notation: 'compact', maximumFractionDigits: 1 });
    const saved = (id) => { try { return localStorage.getItem('cak-viz-' + id); } catch (e) { return null; } };
    const save = (id, type) => { try { localStorage.setItem('cak-viz-' + id, type); } catch (e) {} };

    const tip = document.createElement('div');
    tip.className = 'viz-tip';
    tip.hidden = true;
    const tipValue = document.createElement('b');
    const tipLabel = document.createElement('span');
    tip.append(tipValue, tipLabel);
    document.body.append(tip);
    const showTip = (x, y, value, label) => {
        tipValue.textContent = value;
        tipLabel.textContent = label;
        tip.hidden = false;
        const half = tip.offsetWidth / 2;
        tip.style.left = Math.min(Math.max(x, half + 8), window.innerWidth - half - 8) + 'px';
        tip.style.top = Math.max(y, tip.offsetHeight + 8) + 'px';
    };
    const hideTip = () => { tip.hidden = true; };

    const make = (parent, tag, attributes, text) => {
        const node = document.createElementNS(NS, tag);
        Object.entries(attributes).forEach(([key, value]) => node.setAttribute(key, value));
        if (text !== undefined) node.textContent = text;
        parent.append(node);
        return node;
    };

    /** Pas de graduation « rond » (1, 2, 5 × puissance de 10), jamais inférieur à 1. */
    const niceStep = (max) => {
        const raw = Math.max(1, max / 4);
        const power = 10 ** Math.floor(Math.log10(raw));
        return [1, 2, 5, 10].map((n) => n * power).find((step) => step >= raw);
    };

    const draw = (box, type) => {
        const points = box.points;
        const width = box.clientWidth;
        if (!width) return;
        const height = 250, top = 22, bottom = 26;
        const max = Math.max(...points.map((p) => p.value));
        const step = niceStep(max);
        const ceiling = Math.ceil(max / step) * step;
        const tick = (value) => (ceiling >= 10000 ? compact : full).format(value);
        const left = Math.max(...[0, ceiling].map((v) => tick(v).length)) * 7 + 12;
        const right = 8;
        const band = (width - left - right) / points.length;
        const x = (i) => left + band * (i + 0.5);
        const y = (value) => top + (height - top - bottom) * (1 - value / ceiling);
        const base = y(0);

        const svg = document.createElementNS(NS, 'svg');
        svg.setAttribute('width', width);
        svg.setAttribute('height', height);
        svg.setAttribute('aria-hidden', 'true');
        for (let value = 0; value <= ceiling; value += step) {
            make(svg, 'line', { x1: left, x2: width - right, y1: y(value), y2: y(value), class: value ? 'grid' : 'axis' });
            make(svg, 'text', { x: left - 8, y: y(value) + 4, 'text-anchor': 'end' }, tick(value));
        }
        const longest = Math.max(...points.map((p) => p.label.length)) * 7 + 14;
        const every = Math.max(1, Math.ceil(longest / band));
        points.forEach((point, i) => {
            if (i % every === 0) make(svg, 'text', { x: Math.min(Math.max(x(i), left + 10), width - right - 14), y: height - 6, 'text-anchor': 'middle' }, point.label);
        });

        const marks = [];
        const hair = make(svg, 'line', { y1: top, y2: base, class: 'hair', visibility: 'hidden' });
        if (type === 'line') {
            const path = points.map((p, i) => `${i ? 'L' : 'M'}${x(i)},${y(p.value)}`).join('');
            make(svg, 'path', { d: `${path}L${x(points.length - 1)},${base}L${x(0)},${base}Z`, class: 'area' });
            make(svg, 'path', { d: path, class: 'line', pathLength: 1 });
        } else {
            const w = Math.max(1, Math.min(24, band - 2));
            points.forEach((point, i) => {
                const h = base - y(point.value);
                const r = Math.min(4, w / 2, h);
                marks.push(h > 0 ? make(svg, 'path', { d: `M${x(i) - w / 2},${base}v${r - h}q0,${-r} ${r},${-r}h${w - 2 * r}q${r},0 ${r},${r}v${h - r}Z`, class: 'bar', style: `animation-delay: ${Math.round(i / points.length * 350)}ms` }) : null);
            });
        }
        // Seul le plus haut point porte sa valeur ; les autres se lisent au survol ou dans le tableau.
        const best = points.findIndex((p) => p.value === max);
        const anchor = best < points.length * 0.1 ? 'start' : best > points.length * 0.9 ? 'end' : 'middle';
        make(svg, 'text', { x: x(best), y: y(max) - 8, 'text-anchor': anchor, class: 'peak' }, full.format(max));
        const dot = make(svg, 'circle', { r: 5, class: 'dot', visibility: 'hidden' });
        box.replaceChildren(svg);

        let active = -1;
        const select = (i) => {
            active = Math.min(points.length - 1, Math.max(0, i));
            const point = points[active];
            marks.forEach((mark, n) => mark && mark.classList.toggle('dim', n !== active));
            if (type === 'line') {
                hair.setAttribute('x1', x(active)); hair.setAttribute('x2', x(active)); hair.setAttribute('visibility', 'visible');
                dot.setAttribute('cx', x(active)); dot.setAttribute('cy', y(point.value)); dot.setAttribute('visibility', 'visible');
            }
            const area = box.getBoundingClientRect();
            showTip(area.left + x(active), area.top + y(point.value) - 12, `${full.format(point.value)} ${box.dataset.unit}`.trim(), point.full);
        };
        const clear = () => {
            active = -1;
            marks.forEach((mark) => mark && mark.classList.remove('dim'));
            hair.setAttribute('visibility', 'hidden');
            dot.setAttribute('visibility', 'hidden');
            hideTip();
        };
        box.onpointermove = (event) => select(Math.floor((event.clientX - box.getBoundingClientRect().left - left) / band));
        box.onpointerleave = clear;
        box.onblur = clear;
        box.onkeydown = (event) => {
            const move = { ArrowLeft: -1, ArrowRight: 1 }[event.key];
            if (event.key === 'Escape') clear();
            if (!move) return;
            event.preventDefault();
            select(active < 0 ? (move > 0 ? 0 : points.length - 1) : active + move);
        };
    };

    const press = (card, type) => card.querySelectorAll('[data-viz-type]').forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.vizType === type)));

    const wire = (node, id, initial, apply) => {
        const card = node.closest('.viz');
        const types = [...card.querySelectorAll('[data-viz-type]')].map((button) => button.dataset.vizType);
        const set = (type) => { node.type = type; press(card, type); apply(type); };
        card.addEventListener('click', (event) => {
            const button = event.target.closest('[data-viz-type]');
            if (!button) return;
            save(id, button.dataset.vizType);
            set(button.dataset.vizType);
        });
        set(types.includes(saved(id)) ? saved(id) : initial);
    };

    document.querySelectorAll('[data-chart]').forEach((box) => {
        box.points = JSON.parse(box.dataset.points);
        wire(box, box.dataset.chart, 'line', (type) => { box.classList.add('anim'); draw(box, type); });
        let width = box.clientWidth;
        new ResizeObserver(() => {
            if (box.clientWidth === width) return;
            width = box.clientWidth;
            box.classList.remove('anim');
            draw(box, box.type);
        }).observe(box);
    });

    // L'animation attend que le diagramme soit visible à l'écran.
    const seen = new IntersectionObserver((entries) => entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('in');
        seen.unobserve(entry.target);
    }), { threshold: 0.2 });
    document.querySelectorAll('.viz').forEach((card) => seen.observe(card));

    document.querySelectorAll('[data-donut]').forEach((donut) => {
        wire(donut, donut.dataset.donut, 'donut', (type) => donut.classList.toggle('as-bars', type === 'bar'));
        donut.querySelectorAll('circle').forEach((slice) => {
            slice.addEventListener('pointermove', (event) => showTip(event.clientX, event.clientY - 14, slice.dataset.tipValue, slice.dataset.tip));
            slice.addEventListener('pointerleave', hideTip);
        });
    });
})();
