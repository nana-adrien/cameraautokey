/*
 * Formulaire de demande CAMER AUTO KEY (accueil).
 * - états visuels des cartes (sélection, interrupteurs)
 * - 3 étapes avec validation par section
 * - récapitulatif « Vos sélections »
 * - brouillon conservé dans le navigateur (bouton « Effacer mes informations »)
 * - géolocalisation + autocomplétion d'adresse limitée au Cameroun (Photon / OpenStreetMap)
 * Le prix est calculé côté serveur uniquement (App\Services\PriceCalculator).
 */
(function () {
    const form = document.getElementById('order-form');
    if (!form) return;

    const P = window.PRICING || {};
    // Textes traduits fournis par la page (lang/{locale}/home.php → js) ; le français sert de secours.
    const I18N = window.ORDER_I18N || {};
    const t = (key, fallback, vars = {}) => Object.entries(vars).reduce((s, [k, v]) => s.replace(`:${k}`, v), I18N[key] || fallback);
    const LANG = (document.documentElement.lang || 'fr').slice(0, 2);
    const DRAFT_KEY = 'cak-order-draft';
    const panels = form.querySelectorAll('.step-panel');
    const tabs = document.querySelectorAll('.step-bar .step-tab');
    const btnNext = document.getElementById('btn-next');
    const btnBack = document.getElementById('btn-back');
    const labels = { 1: t('next_1', 'Continuer vers la localisation →'), 2: t('next_2', 'Vérifier ma demande →'), 3: t('next_3', 'Envoyer ma demande ✓') };
    let current = parseInt(form.dataset.startStep || '1', 10);
    let trackedStart = false;
    let trackedSubmit = false;
    let trackedAbandon = false;
    const track = (event, data) => {
        if (typeof window.cakTrack === 'function') window.cakTrack(event, data);
    };
    const trackStart = () => {
        if (trackedStart) return;
        trackedStart = true;
        track('form_start', { form: 'order' });
    };

    const $ = (sel, root = form) => root.querySelector(sel);
    const val = (name) => {
        const el = $(`[name="${name}"]:checked`) || $(`[name="${name}"]:not([type=radio]):not([type=checkbox])`);
        return el ? el.value.trim() : '';
    };
    const checked = (name) => !!$(`[name="${name}"]:checked`);
    const label = (group, key) => (P[group] && P[group][key] ? P[group][key].label : '');

    /* ---------- États visuels ---------- */
    function syncSelection() {
        form.querySelectorAll('[data-group]').forEach((card) => {
            card.classList.toggle('sel', card.querySelector('input').checked);
        });
        form.querySelectorAll('[data-toggle]').forEach((row) => {
            row.classList.toggle('on', row.querySelector('input').checked);
        });
    }

    /* ---------- Récapitulatif ---------- */
    function recapItems() {
        const items = [];
        const add = (l, v) => v && items.push([l, v]);
        add(t('vehicle', 'Véhicule'), label('vehicle_types', val('vehicle_type')));
        add(t('need', 'Besoin'), label('needs', val('need')));
        add(t('key_type', 'Type de clé'), label('key_types', val('key_type')));
        add(t('desired_key', 'Clé souhaitée'), label('desired_keys', val('desired_key')));
        add(t('quantity', 'Quantité'), val('quantity') === '2' ? t('qty_two', '2 clés (2ᵉ clé −:discount %)', { discount: Math.round((P.second_key_discount || 0.3) * 100) }) : (val('quantity') ? t('qty_one', '1 clé') : ''));
        if (checked('warranty_extension')) add(t('protection', 'Protection'), t('warranty_extension', 'Extension de garantie 1 an'));
        if (checked('emergency')) add(t('option', 'Option'), t('emergency', 'Intervention d’urgence'));
        const veh = [val('brand_model'), val('year'), val('plate').toUpperCase()].filter(Boolean).join(' · ');
        add(t('vehicle_info', 'Véhicule renseigné'), veh);
        const addr = [val('address'), val('district'), val('city')].filter(Boolean).join(', ');
        add(t('address', 'Adresse'), addr);
        return items;
    }

    function renderRecap() {
        const items = recapItems();
        const box = document.getElementById('recap');
        document.getElementById('rc-count').textContent = items.length;
        box.innerHTML = '';
        if (!items.length) {
            box.innerHTML = '<div class="recap-empty"><span class="recap-empty-icon">🔑</span>' + t('recap_empty', 'Sélectionnez vos options<br>pour voir votre récapitulatif') + '</div>';
            return;
        }
        items.forEach(([l, v]) => {
            const row = document.createElement('div');
            row.className = 'ri';
            const a = document.createElement('div'); a.className = 'ri-l'; a.textContent = l;
            const b = document.createElement('div'); b.className = 'ri-v'; b.textContent = v;
            row.append(a, b);
            box.appendChild(row);
        });
    }

    function renderValidation() {
        const fill = (id, rows) => {
            const grid = document.getElementById(id);
            grid.innerHTML = '';
            rows.forEach(([l, v, full, plate]) => {
                const cell = document.createElement('div');
                if (full) cell.className = 'vinfo-full';
                const a = document.createElement('div'); a.className = 'vinfo-lbl'; a.textContent = l;
                const b = document.createElement('div'); b.className = 'vinfo-val';
                if (plate) { const s = document.createElement('span'); s.className = 'vinfo-plate'; s.textContent = v; b.appendChild(s); } else { b.textContent = v || '—'; }
                cell.append(a, b);
                grid.appendChild(cell);
            });
        };
        fill('vinfo-vehicle', [
            [t('plate', 'Plaque'), val('plate').toUpperCase(), false, true],
            [t('brand_model', 'Marque / modèle'), `${val('brand_model')} (${val('year')})`],
            [t('vehicle_type', 'Type de véhicule'), label('vehicle_types', val('vehicle_type'))],
            [t('need', 'Besoin'), label('needs', val('need'))],
            [t('key_type', 'Type de clé'), label('key_types', val('key_type'))],
            [t('desired_key', 'Clé souhaitée'), `${label('desired_keys', val('desired_key'))} × ${val('quantity') || 1}`],
            [t('options', 'Options'), [checked('warranty_extension') && t('warranty_short', 'Garantie 1 an'), checked('emergency') && t('emergency_short', 'Urgence')].filter(Boolean).join(' · ') || t('none', 'Aucune'), true],
        ]);
        fill('vinfo-contact', [
            [t('address', 'Adresse'), `${val('address')}, ${val('district')}, ${val('city')}`, true],
            [t('name', 'Nom'), val('customer_name')],
            [t('phone', 'Téléphone'), val('customer_phone')],
            [t('email', 'E-mail'), val('customer_email'), true],
            [t('notes', 'Précisions'), val('notes'), true],
        ]);
    }

    /* ---------- Validation par section ---------- */
    const rules = {
        1: [
            ['vehicle_type', () => !!val('vehicle_type'), t('err_vehicle_type', 'Choisissez le type de véhicule.')],
            ['need', () => !!val('need'), t('err_need', 'Indiquez votre besoin.')],
            ['key_type', () => !!val('key_type'), t('err_key_type', 'Choisissez le type de clé de votre véhicule.')],
            ['vehicle_info', () => val('plate') && val('brand_model') && /^\d{4}$/.test(val('year')), t('err_vehicle_info', 'Renseignez la plaque, la marque / le modèle et l’année (4 chiffres).')],
        ],
        2: [
            ['address', () => val('address') && val('district') && val('city'), t('err_address', 'Renseignez l’adresse ou un repère, le quartier et la ville.')],
            ['contact', () => val('customer_name') && val('customer_phone') && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val('customer_email')), t('err_contact', 'Renseignez votre nom, votre téléphone et un e-mail valide.')],
        ],
    };

    function validate(step) {
        let firstError = null;
        (rules[step] || []).forEach(([section, ok, msg]) => {
            const sc = form.querySelector(`[data-section="${section}"]`);
            const err = sc.querySelector('.section-error');
            const valid = !!ok();
            sc.classList.toggle('has-error', !valid);
            err.textContent = valid ? '' : msg;
            err.classList.toggle('show', !valid);
            if (!valid && !firstError) firstError = sc;
        });
        const terms = document.getElementById('terms-box');
        const termsOk = checked('accept_terms');
        terms.classList.toggle('err', !termsOk);
        if (!termsOk && !firstError) firstError = terms;
        if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return !firstError;
    }

    /* ---------- Navigation entre étapes ---------- */
    function show(step, scroll = true) {
        current = step;
        panels.forEach((p) => p.classList.toggle('vis', +p.dataset.step === step));
        tabs.forEach((tab) => {
            const n = +tab.dataset.tab;
            tab.classList.toggle('active', n === step);
            tab.classList.toggle('done', n < step);
            tab.classList.toggle('step-future', n > step);
        });
        btnNext.textContent = labels[step];
        btnBack.hidden = step === 1;
        if (step === 3) renderValidation();
        if (scroll) document.getElementById('commande').scrollIntoView({ behavior: 'smooth' });
    }

    btnNext.addEventListener('click', () => {
        if (current < 3) {
            if (validate(current)) {
                track('form_step', { form: 'order', step: current + 1 });
                show(current + 1);
            }
            return;
        }
        if (validate(1) && validate(2)) {
            trackedSubmit = true;
            track('form_submit', { form: 'order', step: 3 });
            btnNext.disabled = true;
            btnNext.textContent = t('sending', 'Envoi en cours…');
            try { localStorage.removeItem(DRAFT_KEY); } catch (e) {}
            form.submit();
        }
    });
    btnBack.addEventListener('click', () => {
        track('form_step', { form: 'order', step: current - 1 });
        show(current - 1);
    });
    tabs.forEach((tab) => tab.addEventListener('click', () => {
        if (tab.classList.contains('done')) {
            track('form_step', { form: 'order', step: +tab.dataset.tab });
            show(+tab.dataset.tab);
        }
    }));
    form.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && e.target.tagName === 'INPUT') { e.preventDefault(); btnNext.click(); }
    });

    /* ---------- Brouillon ---------- */
    function saveDraft() {
        const data = {};
        new FormData(form).forEach((v, k) => { if (k !== '_token') data[k] = v; });
        try { localStorage.setItem(DRAFT_KEY, JSON.stringify(data)); } catch (e) {}
    }
    function restoreDraft() {
        if (form.querySelector('.flash-error')) return; // les valeurs du serveur priment
        let data;
        try { data = JSON.parse(localStorage.getItem(DRAFT_KEY) || 'null'); } catch (e) { data = null; }
        if (!data) return;
        Object.entries(data).forEach(([k, v]) => {
            form.querySelectorAll(`[name="${k}"]`).forEach((el) => {
                if (el.type === 'radio' || el.type === 'checkbox') el.checked = el.value === v;
                else el.value = v;
            });
        });
    }
    document.getElementById('btn-clear').addEventListener('click', () => {
        try { localStorage.removeItem(DRAFT_KEY); } catch (e) {}
        form.querySelectorAll('input:not([type=hidden]), textarea').forEach((el) => {
            if (el.type === 'radio' || el.type === 'checkbox') el.checked = el.defaultChecked && el.name === 'quantity';
            else el.value = '';
        });
        form.querySelector('[name="desired_key"][value="generic"]').checked = true;
        form.querySelector('[name="quantity"][value="1"]').checked = true;
        form.querySelectorAll('.has-error').forEach((s) => s.classList.remove('has-error'));
        form.querySelectorAll('.section-error').forEach((s) => s.classList.remove('show'));
        refresh();
        show(1);
    });

    /* ---------- Adresse : géolocalisation + autocomplétion ---------- */
    const gpsMsg = document.getElementById('gps-msg');
    // Photon (OpenStreetMap) : recherche limitée au Cameroun (boîte englobante + code pays).
    const PHOTON = 'https://photon.komoot.io';
    const CM_BBOX = '8.4,1.6,16.2,13.1';
    const isCameroon = (p) => (p.countrycode || '').toUpperCase() === 'CM';
    const streetOf = (p) => [p.housenumber, p.street].filter(Boolean).join(' ') || p.name || '';
    const districtOf = (p) => p.district || p.locality || p.suburb || '';
    const cityOf = (p) => p.city || p.town || p.village || p.county || '';
    const setAddress = (p) => {
        form.address.value = streetOf(p);
        if (districtOf(p)) form.district.value = districtOf(p);
        if (cityOf(p)) form.city.value = cityOf(p);
        refresh(); saveDraft();
    };

    document.getElementById('geo-btn').addEventListener('click', () => {
        gpsMsg.className = 'gps-status-msg';
        if (!navigator.geolocation) { gpsMsg.textContent = t('gps_unavailable', 'La géolocalisation n’est pas disponible sur cet appareil.'); gpsMsg.classList.add('err'); return; }
        gpsMsg.textContent = 'Recherche de votre position…'; gpsMsg.classList.add('ok');
        navigator.geolocation.getCurrentPosition(async (pos) => {
            const { latitude, longitude } = pos.coords;
            form.notes.value = [form.notes.value.trim(), `${t('gps_note', 'Position GPS :')} https://maps.google.com/?q=${latitude.toFixed(6)},${longitude.toFixed(6)}`].filter(Boolean).join('\n');
            try {
                const r = await fetch(`${PHOTON}/reverse?lon=${longitude}&lat=${latitude}&lang=${LANG}`);
                const f = ((await r.json()).features || [])[0];
                if (!f || !isCameroon(f.properties)) throw new Error();
                setAddress(f.properties);
                gpsMsg.textContent = t('gps_found', '✓ Position détectée et ajoutée aux précisions. Vérifiez la rue, le quartier et la ville.');
            } catch (e) {
                refresh(); saveDraft();
                gpsMsg.textContent = t('gps_added', '✓ Position GPS ajoutée aux précisions. Complétez la rue ou un repère, le quartier et la ville.');
            }
        }, () => {
            gpsMsg.className = 'gps-status-msg err';
            gpsMsg.textContent = t('gps_denied', 'Position refusée ou indisponible. Merci de saisir l’adresse ci-dessous.');
        }, { timeout: 10000 });
    });

    const acList = document.getElementById('ac-list');
    let acTimer;
    form.address.addEventListener('input', () => {
        clearTimeout(acTimer);
        const q = form.address.value.trim();
        if (q.length < 4) { acList.classList.remove('open'); return; }
        acTimer = setTimeout(async () => {
            try {
                const r = await fetch(`${PHOTON}/api/?q=${encodeURIComponent(q)}&limit=6&lang=${LANG}&bbox=${CM_BBOX}`);
                const features = ((await r.json()).features || []).filter((f) => isCameroon(f.properties)).slice(0, 5);
                acList.innerHTML = '';
                features.forEach((f) => {
                    const p = f.properties;
                    const item = document.createElement('div');
                    item.className = 'ac-item';
                    item.textContent = streetOf(p);
                    const small = document.createElement('small');
                    small.textContent = [districtOf(p), cityOf(p)].filter(Boolean).join(', ');
                    item.appendChild(small);
                    item.addEventListener('mousedown', (e) => { e.preventDefault(); setAddress(p); acList.classList.remove('open'); });
                    acList.appendChild(item);
                });
                acList.classList.toggle('open', features.length > 0);
            } catch (e) { acList.classList.remove('open'); }
        }, 300);
    });
    form.address.addEventListener('blur', () => acList.classList.remove('open'));

    /* ---------- Initialisation ---------- */
    function refresh() { syncSelection(); renderRecap(); }
    form.addEventListener('change', () => { trackStart(); refresh(); saveDraft(); });
    form.addEventListener('input', () => { trackStart(); renderRecap(); saveDraft(); });

    window.addEventListener('pagehide', () => {
        if (!trackedStart || trackedSubmit || trackedAbandon) return;
        trackedAbandon = true;
        track('form_abandon', { form: 'order', step: current });
    });

    restoreDraft();
    refresh();
    show(current, current !== 1);
})();
