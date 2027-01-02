function setupScene(scene) {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const pause = scene.querySelector('[data-pause]');
    const lights = scene.querySelectorAll('[data-light]');
    let automatic = true;
    let timer;

    function light(night) {
        scene.classList.toggle('night', night);
        for (const button of lights) {
            button.setAttribute('aria-pressed', String(night === (button.dataset.light === 'night')));
        }
    }

    function sync() {
        clearInterval(timer);
        const paused = scene.classList.contains('paused');
        pause.textContent = paused ? 'Riprendi' : 'Pausa';
        if (!paused && automatic && !document.hidden) {
            timer = setInterval(() => light(!scene.classList.contains('night')), 20000);
        }
    }

    for (const button of lights) {
        button.addEventListener('click', () => {
            automatic = false;
            light(button.dataset.light === 'night');
            sync();
        });
    }
    pause.addEventListener('click', () => {
        scene.classList.toggle('paused');
        sync();
    });
    function motion() {
        scene.classList.toggle('paused', reduced.matches);
        sync();
    }
    reduced.addEventListener('change', motion);
    document.addEventListener('visibilitychange', sync);
    motion();
    scene.querySelector('[data-controls]').hidden = false;
    scene.classList.add('animated');
}

// Senza JavaScript le ancore rimandano alle schede complete.
function selectPanel(root, links, panels, update) {
    const select = id => {
        for (const link of links) link.setAttribute('aria-current', String(link.hash === '#' + id));
        for (const panel of panels) panel.hidden = panel.id !== id;
        update?.(id);
    };
    for (const link of links) {
        link.addEventListener('click', event => {
            event.preventDefault();
            select(link.hash.slice(1));
        });
    }
    const current = [...links].find(link => link.hash === location.hash)
        ?? root.querySelector('a[aria-current="true"]');
    select(current.hash.slice(1));
}

const scene = document.querySelector('[data-scene]');
if (scene) setupScene(scene);
const cycles = document.querySelector('[data-cycles]');
if (cycles) {
    selectPanel(cycles.querySelector('[data-picker]'), cycles.querySelectorAll('[data-picker] a'),
        cycles.querySelectorAll('[data-cycle]'), id => {
            for (const item of cycles.querySelectorAll('[data-month]')) item.hidden = item.dataset.month !== id;
        });
}
const island = document.querySelector('.island');
if (island) selectPanel(island, island.querySelectorAll('[data-spot]'), document.querySelectorAll('[data-place]'));

function trends(root) {
    const rows = JSON.parse(root.dataset.trends);
    const demo = root.hasAttribute('data-example');
    const slider = root.querySelector('input');
    const back = root.querySelector('[data-prev]');
    const next = root.querySelector('[data-next]');
    const last = rows.length - 1;
    slider.max = last;
    slider.value = last;
    slider.disabled = !last;
    const series = [
        ['population', 'Popolazione', 'abitanti', [100000, 100340, 100210]],
        ['mortality', 'Mortalità', 'decessi per 1.000 abitanti', [8.4, 8.1, 8.7]],
        ['wellbeing', 'Benessere', 'punti su 100', [67, 71, 69]],
        ['cash_cent', 'Cassa', 'UM'],
        ['debt_cent', 'Debito', 'UM'],
        demo ? ['balance_cent', 'Saldo annuale', 'UM'] : ['employed', 'Occupazione', 'persone occupate'],
    ];
    const svg = (tag, attributes) => {
        const node = document.createElementNS('http://www.w3.org/2000/svg', tag);
        for (const [k,v] of Object.entries(attributes)) node.setAttribute(k, v);
        return node;
    };
    const x = i => last ? 9 + 282 * i / last : 150;
    const plots = series.map(([key, title, unit, example]) => {
        const mock = demo && example;
        const values = mock || rows.map(r => r[key] == null ? null : r[key] / (unit === 'UM' ? 100 : 1));
        const present = values.filter(v => v != null);
        const low = Math.min(...present);
        const span = Math.max(...present) - low;
        const y = v => span ? 61 - 50 * (v - low) / span : 36;
        const card = document.createElement('div');
        card.className = 'plot';
        const label = document.createElement('strong');
        label.textContent = title + (mock ? ' · Esempio' : '');
        const value = document.createElement('b');
        const detail = document.createElement('small');
        detail.textContent = unit;
        const graph = svg('svg', {viewBox:'0 0 300 72','aria-hidden':'true'});
        const line = values.map((v,i) => v == null ? '' : (values[i-1] == null ? 'M' : 'L') + x(i) + ' ' + y(v)).join(' ');
        graph.append(svg('path', {d:line,fill:'none',stroke:'currentColor','stroke-width':3}));
        values.forEach((v,i) => {
            if (v != null && (last < 40 || values[i-1] == null || values[i+1] == null))
                graph.append(svg('circle',{cx:x(i),cy:y(v),r:3,fill:'currentColor'}));
        });
        const dot = svg('circle',{r:6,fill:'#b53b22',stroke:'white','stroke-width':2});
        graph.append(dot);
        graph.addEventListener('click', event => {
            const box = graph.getBoundingClientRect();
            slider.value = Math.round(((event.clientX-box.left)/box.width*300-9)*last/282);
            paint();
        });
        const ends = document.createElement('small');
        ends.textContent = present.length ? 'M' + rows[0].month + (last ? ' → M' + rows[last].month : '') : 'Serie non disponibile';
        card.append(label,value,detail,graph,ends);
        root.querySelector('.plots').append(card);
        const format = new Intl.NumberFormat('it-IT',{minimumFractionDigits:unit === 'UM' ? 2 : 0, maximumFractionDigits:2});
        return index => {
            const n = values[index];
            value.textContent = n == null ? 'n.d.' : format.format(n);
            dot.setAttribute('cx',x(index));
            dot.setAttribute('cy',n == null ? -20 : y(n));
        };
    });
    function paint() {
        const i = Number(slider.value);
        const month = rows[i].month;
        const text = 'Anno ' + month/12 + ' · M' + month;
        root.querySelector('output').textContent = text;
        slider.setAttribute('aria-valuetext',text);
        back.disabled = i === 0;
        next.disabled = i === last;
        plots.forEach(update => update(i));
    }
    slider.addEventListener('input',paint);
    back.onclick = () => { slider.stepDown(); paint(); };
    next.onclick = () => { slider.stepUp(); paint(); };
    paint();
    root.querySelector('[data-dashboard]').hidden = false;
}
document.querySelectorAll('[data-trends]').forEach(trends);
if (island && document.querySelector('[data-trends][data-example]')) {
    const range = document.querySelector('[data-trends] input');
    const links = [...cycles.querySelectorAll('[data-picker] a')];
    links.forEach((link, index) => link.addEventListener('click', () => {
        range.value = index;
        range.dispatchEvent(new Event('input'));
    }));
    const syncMap = () => {
        const link = links[Number(range.value)];
        if (link.getAttribute('aria-current') !== 'true') link.click();
    };
    range.addEventListener('input', syncMap);
    for (const button of document.querySelectorAll('.scrub button')) button.addEventListener('click', syncMap);
    range.value = links.findIndex(link => link.getAttribute('aria-current') === 'true');
    range.dispatchEvent(new Event('input'));
}
