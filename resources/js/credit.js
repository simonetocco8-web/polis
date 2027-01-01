function downloadCsv(filename, rows) {
    const link = document.createElement('a');
    link.href = URL.createObjectURL(new Blob([rows.join('\r\n')], { type: 'text/csv;charset=utf-8' }));
    link.download = filename;
    link.click();
    setTimeout(() => URL.revokeObjectURL(link.href), 1000);
}

const forecast = document.querySelector('[data-forecast]');
if (forecast) {
    forecast.hidden = false;
    forecast.addEventListener('click', () => {
        const rows = ['edition,cycle,scenario,branch,forecast_month,poverty_percent_undefined'];
        for (const group of document.querySelectorAll('[data-branch]')) {
            const { start, branch } = group.dataset;
            [...group.children].forEach((cell, index) => {
                rows.push(['demo-W06', start, 'credit-crisis', branch, Number(start) + index + 1,
                    Number(cell.classList.contains('gap'))].join(','));
            });
        }
        downloadCsv('polis-previsioni-demo-W06.csv', rows);
    });
}

function drawBars(container, series) {
    const scale = Math.max(1, ...series.map(([, value]) => Math.abs(value)));
    container.replaceChildren();
    for (const [id, value] of series) {
        const row = document.createElement('div');
        const chart = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        chart.setAttribute('viewBox', '0 0 200 8');
        chart.setAttribute('preserveAspectRatio', 'none');
        const bar = document.createElementNS(chart.namespaceURI, 'rect');
        const width = Math.abs(value) * 100 / scale;
        bar.setAttribute('width', width);
        bar.setAttribute('height', 8);
        bar.setAttribute('x', value < 0 ? 100 - width : 100);
        bar.setAttribute('fill', value < 0 ? '#217365' : '#ac422a');
        chart.append(bar);
        row.append(id, chart, value.toLocaleString('it-IT', { signDisplay: 'exceptZero' }));
        container.append(row);
    }
}

async function setupCredit(panel) {
    const message = document.querySelector('[data-loading]');
    let data;
    try {
        const response = await fetch(document.querySelector('[data-cases]').href);
        if (!response.ok) throw new Error();
        data = await response.json();
    } catch {
        message.textContent = 'Confronti dimostrativi temporaneamente non disponibili.';
        return;
    }
    const amount = new Intl.NumberFormat('it-IT', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const body = panel.querySelector('tbody');
    const value = name => panel.querySelector('[name=' + name + ']').value;
    const csv = ['edition,sample,duration,case,period,disposition,missing_24m,unmet_delta,service_delta_cent,debt_end_delta_cent'];
    function render() {
        const period = Number(value('period'));
        const outcome = value('outcome');
        const cases = data.cases.filter(row => row.source === value('sample')
            && row.duration === Number(value('duration')) && (!outcome || row.disposition === outcome));
        const series = [];
        csv.length = 1;
        body.replaceChildren();
        for (const row of cases) {
            const delta = key => period >= 0 ? row.delta[key][period]
                : row.delta[key].reduce((sum, n) => sum + n, 0);
            const debt = row.delta.debt_end_cent[period >= 0 ? period : 2];
            const service = delta('service_cent');
            const needs = delta('unmet');
            const result = row.disposition === 'NATIVE_VETO' ? 'Veto' : 'Incompleto';
            series.push([row.id, needs]);
            const tr = body.insertRow();
            for (const item of [row.id, result, row.missing, needs, amount.format(service / 100), amount.format(debt / 100)]) {
                tr.insertCell().textContent = item;
            }
            csv.push(['demo-W06', row.source, row.duration, row.id, data.periods[period] ?? '1-24',
                row.disposition, row.missing, needs, service, debt].join(','));
        }
        drawBars(panel.querySelector('[data-bars]'), series);
        panel.querySelector('h2').textContent = cases.length + ' casi selezionati';
    }
    panel.addEventListener('change', render);
    panel.querySelector('[data-export]').addEventListener('click', () => {
        downloadCsv('polis-credito-demo-W06.csv', csv);
    });
    render();
    panel.hidden = false;
    message.hidden = true;
}

const credit = document.querySelector('[data-credit]');
if (credit) setupCredit(credit);
