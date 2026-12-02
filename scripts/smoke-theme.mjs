// Browser smoke test of the WordPress theme (2 Dec 2026). Usage: node scripts/smoke-theme.mjs [base]  (default http://localhost:8080)
// 25 page types × desktop 1280 / phone 390 × light / dark: JS errors, failed same-origin requests, broken images, sideways
// scroll, H1 count, theme class; then interactions (menu, theme toggle, hero chips, count-up, FAQ tabs, body map, CF7 forms,
// testimonial arrows, blog search, map CID, phone drawer, WhatsApp/tel links). Needs puppeteer installed globally.
import { createRequire } from 'node:module';
import { execSync } from 'node:child_process';
import { join } from 'node:path';
const require = createRequire(join(execSync('npm root -g').toString().trim(), 'x'));
const puppeteer = require('puppeteer');
const base = process.argv[2] || 'http://localhost:8080';
const pages = ['/', '/bodyiq/', '/services/', '/services/sports-physiotherapy/', '/therapies/', '/therapies/dry-needling-therapy/',
  '/symptoms/', '/symptoms/back-pain/', '/bangalore/best-physiotherapy-clinic-in-jp-nagar-bangalore/',
  '/bangalore/best-physiotherapy-clinic-in-jayanagar-bangalore/', '/bangalore/best-physiotherapy-clinic-in-btm-layout-bangalore/',
  '/blog/', '/heat-or-ice/', '/category/back-pain/', '/testimonial/jyoti-bhaskar/', '/contact-us/', '/book-appointment/', '/about-us/',
  '/our-team/', '/faq-page/', '/home-physiotherapy/', '/careers/', '/privacy-policy/', '/thank-you/', '/this-does-not-exist/'];
const views = [['desk', 1280, 800, false], ['phone', 390, 844, true]];
const issues = [];
const add = (...a) => { issues.push(a.join(' | ')); };
const browser = await puppeteer.launch({ headless: 'new' });

for (const [vn, w, h, mob] of views) for (const theme of ['light', 'dark']) {
  const page = await browser.newPage();
  await page.setViewport({ width: w, height: h, isMobile: mob, hasTouch: mob });
  await page.evaluateOnNewDocument((t) => localStorage.setItem('hh-theme', t), theme);
  let cur = '';
  page.on('pageerror', (e) => add('JSERR', vn, theme, cur, e.message.slice(0, 160)));
  page.on('console', (m) => { if (m.type() === 'error' && !/youtube|google|net::ERR_BLOCKED|Failed to load resource/i.test(m.text())) add('CONSOLE', vn, theme, cur, m.text().slice(0, 160)); });
  page.on('response', (r) => { const u = r.url(); if (u.startsWith(base) && r.status() >= 400 && !(cur === '/this-does-not-exist/' && u.endsWith(cur))) add('HTTP' + r.status(), vn, theme, cur, u.replace(base, '')); });
  for (const p of pages) {
    cur = p;
    try { await page.goto(base + p, { waitUntil: 'networkidle2', timeout: 45000 }); } catch (e) { add('LOAD', vn, theme, p, e.message.slice(0, 80)); continue; }
    await page.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 700) { scrollTo(0, y); await new Promise((r) => setTimeout(r, 60)); } scrollTo(0, 0); });
    await new Promise((r) => setTimeout(r, 400));
    const r = await page.evaluate(() => {
      const vw = document.documentElement.clientWidth;
      const over = [...document.querySelectorAll('body *')].filter((e) => {
        const b = e.getBoundingClientRect(); const cs = getComputedStyle(e);
        if (!b.width || cs.position === 'fixed' || cs.visibility === 'hidden') return false;
        for (let a = e.parentElement; a; a = a.parentElement) { const o = getComputedStyle(a).overflowX; if (o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') return false; }
        return b.right > vw + 2 || b.left < -2;
      }).slice(0, 3).map((e) => `${e.tagName.toLowerCase()}.${String(e.className).slice(0, 40)}`);
      return {
        h1: document.querySelectorAll('h1').length,
        scrollX: document.documentElement.scrollWidth - vw,
        over,
        broken: [...document.images].filter((i) => i.complete && i.naturalWidth === 0 && i.src && !i.src.startsWith('data:')).map((i) => i.src.slice(-60)),
        noalt: [...document.images].filter((i) => !i.hasAttribute('alt')).length,
        dark: document.documentElement.classList.contains('dark'),
      };
    });
    if (r.h1 !== 1) add('H1', vn, theme, p, r.h1);
    if (r.scrollX > 1) add('HSCROLL', vn, theme, p, r.scrollX + 'px', r.over.join(', '));
    if (r.broken.length) add('IMG', vn, theme, p, r.broken.join(', '));
    if (r.noalt) add('NOALT', vn, theme, p, r.noalt);
    if (r.dark !== (theme === 'dark')) add('THEME', vn, theme, p, 'dark class=' + r.dark);
  }
  await page.close();
}

process.on('exit', () => { console.log('\n' + issues.length + ' issues'); console.log(issues.join('\n')); });
// Interactions
const page = await browser.newPage();
page.on('pageerror', (e) => add('JSERR', 'interact', e.message.slice(0, 160)));
const ok = (name, cond, extra = '') => { if (!cond) add('FAIL', name, extra); else console.log('ok', name); };
await page.setViewport({ width: 1280, height: 800 });
await page.goto(base + '/', { waitUntil: 'networkidle2' });
// theme toggle
const t0 = await page.evaluate(() => document.documentElement.classList.contains('dark'));
const toggle = await page.$('[data-theme-toggle], [aria-label*="theme" i], [aria-label*="dark" i]');
if (toggle) { await toggle.click(); await new Promise((r) => setTimeout(r, 300)); ok('theme toggle flips', t0 !== await page.evaluate(() => document.documentElement.classList.contains('dark'))); await toggle.click(); } else add('FAIL', 'theme toggle not found');
// services mega menu opens on hover/click
const menuBtn = await page.$('[data-menu="services"]');
if (menuBtn) { await menuBtn.click(); await new Promise((r) => setTimeout(r, 400)); ok('desktop menu opens', await page.evaluate(() => !!document.querySelector('[data-panel="services"].is-open')));
 await page.keyboard.press('Escape'); await page.mouse.move(640, 700); await new Promise((r) => setTimeout(r, 400)); }
// intent chips
const chips = await page.$$('[data-intent]');
if (chips.length > 1) { await chips[1].click(); await new Promise((r) => setTimeout(r, 300)); ok('intent chip switches panel', await page.evaluate(() => { const v = [...document.querySelectorAll('[data-intent-panel]')].filter((p) => !p.hidden && getComputedStyle(p).display !== 'none'); return v.length === 2 && v.every((p) => p.dataset.intentPanel === '1'); })); }
// count-up lands on the real figures
await page.evaluate(() => document.querySelector('[data-count]')?.scrollIntoView()); await new Promise((r) => setTimeout(r, 2500));
ok('count-up ends at real figures', await page.evaluate(() => [...document.querySelectorAll('[data-count]')].every((s) => s.textContent.replace(/,/g, '') === s.dataset.count)), await page.evaluate(() => [...document.querySelectorAll('[data-count]')].map((s) => s.textContent + '/' + s.dataset.count).join(' ')));
// FAQ tabs
const tabs = await page.$$('#faqs [role=tab]');
if (tabs.length > 2) { await tabs[2].click(); await new Promise((r) => setTimeout(r, 300)); ok('FAQ tab selects', await page.evaluate(() => document.querySelectorAll('#faqs [role=tab]')[2].getAttribute('aria-selected') === 'true')); }
// symptom regions
const regs = await page.$$('#symptoms [data-region-btn]');
if (regs.length > 2) { await regs[2].click(); await new Promise((r) => setTimeout(r, 300)); ok('symptom region switch', await page.evaluate(() => [...document.querySelectorAll('#symptoms [data-region-panel]')].filter((p) => !p.hidden).length === 1)); }
// CF7 forms present
for (const p of ['/', '/bodyiq/', '/book-appointment/']) { await page.goto(base + p, { waitUntil: 'networkidle2' }); ok('CF7 form on ' + p, await page.evaluate(() => !!document.querySelector('form.wpcf7-form'))); }
ok('bodyiq waitlist anchor', await page.evaluate(() => 1) && (await (await page.goto(base + '/bodyiq/', { waitUntil: 'networkidle2' })).ok()) && await page.evaluate(() => !!document.getElementById('waitlist')));
// testimonials arrows
await page.goto(base + '/testimonial/jyoti-bhaskar/', { waitUntil: 'networkidle2' });
const before = await page.evaluate(() => document.querySelector('[data-slide-count]').textContent);
const arrow = await page.$('.hh-qarrow[data-dir="1"]');
if (arrow) { await arrow.click(); await new Promise((r) => setTimeout(r, 700)); const after = await page.evaluate(() => document.querySelector('[data-slide-count]').textContent); ok('testimonial next arrow changes slide', before !== after, `${before} -> ${after}`); } else add('FAIL', 'testimonial arrow missing');
// blog search
await page.goto(base + '/blog/', { waitUntil: 'networkidle2' });
const si = await page.$('[data-post-search] input');
if (si) { await si.type('knee'); await new Promise((r) => setTimeout(r, 600)); ok('blog search shows results', await page.evaluate(() => { const r = document.querySelector('[data-post-results]'); return r && !r.hidden && r.querySelectorAll('a').length > 0; })); } else add('FAIL', 'blog search input missing');
// map links use CIDs
await page.goto(base + '/bangalore/best-physiotherapy-clinic-in-jp-nagar-bangalore/', { waitUntil: 'networkidle2' });
ok('branch map uses CID', await page.evaluate(() => [...document.querySelectorAll('a[href*="google.com/maps"], iframe[src*="maps"]')].some((e) => /cid=10625877126051294922/.test(e.href || e.src))));
// mobile drawer
await page.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
await page.goto(base + '/', { waitUntil: 'networkidle2' });
const burger = await page.$('[data-drawer-btn]');
if (burger) { await burger.click(); await new Promise((r) => setTimeout(r, 500)); ok('mobile drawer opens', await page.evaluate(() => !document.getElementById('mobile-navigation-drawer').hidden)); } else add('FAIL', 'mobile menu button not found');
// WhatsApp + tel links
ok('WhatsApp + tel links sane', await page.evaluate(() => [...document.querySelectorAll('a[href*="wa.me"], a[href*="whatsapp"]')].length > 0 && [...document.querySelectorAll('a[href^="tel:"]')].every((a) => /^tel:\+?91?\s?\d/.test(a.getAttribute('href').replace(/[\s-]/g, '')))));
await browser.close();
