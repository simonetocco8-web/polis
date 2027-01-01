import { expect, test } from '@playwright/test';
import AxeBuilder from '@axe-core/playwright';
import { readFile } from 'node:fs/promises';

test('La città e la copertina rispettano il movimento ridotto e il cambio di luce', async ({ page }) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    for (const route of ['/', '/citta']) {
        await page.goto(route);
        await expect(page.getByRole('button', { name: 'Riprendi' })).toBeVisible();
        const scene = page.locator('[data-scene]');
        await expect(scene.locator('.sail')).toHaveCSS('animation-play-state', 'paused');
        await page.getByRole('button', { name: /Notte/ }).click();
        await expect(scene).toHaveClass(/night/);
        await expect(page.locator('[data-light="night"]')).toHaveAttribute('aria-pressed', 'true');
        await page.getByRole('button', { name: /Giorno/ }).click();
        await expect(scene).not.toHaveClass(/night/);
        await page.getByRole('button', { name: 'Riprendi' }).click();
        await expect(scene.locator('.sail')).toHaveCSS('animation-play-state', 'running');
        await page.getByRole('button', { name: 'Pausa' }).click();
    }
    await page.locator('[data-picker]').getByText('M120').click();
    await expect(page.locator('#tesoro [data-month]:visible')).toContainText('18.720,36 UM');
    await page.locator('.pin.osservatorio').click();
    await expect(page.locator('#osservatorio [data-month]:visible')).toContainText('M121 – M126');
    await page.getByRole('link', { name: /Segui la storia/ }).click();
    await page.locator('[data-picker]').getByText('M132').click();
    await expect(page.locator('.gap:visible')).toHaveCount(12);
    const download = page.waitForEvent('download');
    await page.locator('[data-forecast]').click();
    const csv = await readFile(await (await download).path(), 'utf8');
    expect(csv.split('\r\n')).toHaveLength(145);
    expect(csv).toContain('demo-W06,132,credit-crisis,control,139,0');
});

test('L’alternanza automatica si interrompe con la pausa', async ({ page }) => {
    await page.clock.install();
    await page.goto('/');
    await page.clock.fastForward(21000);
    await expect(page.locator('[data-light="night"]')).toHaveAttribute('aria-pressed', 'true');
    await page.locator('[data-pause]').click();
    await page.clock.fastForward(21000);
    await expect(page.locator('[data-light="night"]')).toHaveAttribute('aria-pressed', 'true');
});

test('Il quiz è locale, spiega le soluzioni e ricomincia da zero', async ({ page }) => {
    await page.goto('/gioca');
    await page.waitForLoadState('networkidle');
    const requests = [];
    page.on('request', request => requests.push(request.url()));
    for (const [index, answer] of [1, 0, 2].entries()) {
        await page.locator('.option:visible').nth(answer).click();
        await expect(page.locator('[role=status]:visible')).toContainText('Esatto');
        await expect(page.locator('.option:visible').first()).toBeDisabled();
        await page.getByRole('button', { name: index === 2 ? /Vedi punteggio/ : /Prossima/ }).click();
    }
    await expect(page.getByRole('heading', { name: '3 su 3' })).toBeFocused();
    await page.getByRole('button', { name: 'Riprova' }).click();
    await page.locator('.option:visible').first().click();
    await expect(page.locator('[role=status]:visible')).toContainText('Risposta errata');
    expect(requests).toEqual([]);
});

test('Bollettino e selezione dei confronti dimostrativi', async ({ page }) => {
    await page.goto('/bollettino');
    await page.locator('[data-picker]').getByText('M132').click();
    await expect(page.locator('[data-cycle]:visible')).toContainText('7.330,61 UM');
    await page.goto('/storie/credito-di-emergenza');
    await expect(page.locator('tbody tr')).toHaveCount(12);
    await page.getByLabel('Esito a 24 mesi').selectOption('NATIVE_VETO');
    await expect(page.locator('tbody tr')).toHaveCount(2);
    const download = page.waitForEvent('download');
    await page.getByRole('button', { name: /Scarica selezione/ }).click();
    const csv = await readFile(await (await download).path(), 'utf8');
    expect(csv.split('\r\n')).toHaveLength(3);
    expect(csv).toContain('demo-W06,G7-002,12,');
});

test('Percorsi accessibili, collegamenti scientifici e larghezza del dispositivo', async ({ page, request }) => {
    test.setTimeout(90000);
    const errors = [];
    page.on('pageerror', error => errors.push(error.message));
    page.on('console', message => { if (message.type() === 'error') errors.push(message.text()); });
    for (const path of ['/citta', '/storie/crisi-del-credito', '/storie/credito-di-emergenza', '/gioca', '/bollettino', '/stampa', '/ricerca']) {
        await page.goto(path);
        await page.evaluate(() => document.fonts.ready);
        expect(await page.evaluate(() => document.documentElement.scrollWidth), path).toBeLessThanOrEqual(page.viewportSize().width);
        const axe = await new AxeBuilder({ page }).withTags(['wcag2a', 'wcag2aa', 'wcag21aa', 'wcag22aa']).analyze();
        expect.soft(axe.violations.map(v => [v.id, v.nodes.map(n => n.target)]), path).toEqual([]);
    }
    const links = await page.locator('main a').evaluateAll(nodes => nodes.map(n => new URL(n.href))
        .filter(url => url.origin === location.origin && !url.hash).map(url => url.pathname));
    for (const link of links) expect((await request.get(link)).ok(), link).toBeTruthy();
    expect(errors).toEqual([]);
});

test('Senza JavaScript restano leggibili schede, quiz e serie', async ({ browser, baseURL }) => {
    const page = await browser.newPage({ javaScriptEnabled: false, baseURL });
    await page.goto('/citta');
    await expect(page.locator('[data-place]:visible')).toHaveCount(4);
    await page.goto('/gioca');
    await expect(page.getByText('Soluzione')).toHaveCount(3);
    await page.goto('/bollettino');
    await expect(page.locator('[data-cycle]:visible')).toHaveCount(3);
    await page.close();
});
