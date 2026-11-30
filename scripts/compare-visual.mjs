// node scripts/compare-visual.mjs [--w=1280,390] /path/ … : screenshots the approved draft (:3000) and the WP theme (:8080)
// section by section (every section[id] found in both, plus header and footer), light, reduced motion, WebGL off, and
// writes draft | WP side by side to .local/visual/<page>_<w>_<section>.png. (Full-page captures were unreliable with
// sticky/pinned sections.) Plan: docs/superpowers/plans/2026-11-30-wp-visual-match.md (step 2). Uses the global puppeteer.
import { createRequire } from 'node:module';
import { execSync } from 'node:child_process';
import { mkdirSync } from 'node:fs';
import { join, resolve } from 'node:path';
const require = createRequire(join(execSync('npm root -g').toString().trim(), 'noop.js'));
const puppeteer = require('puppeteer');
const args = process.argv.slice(2);
const widths = (args.find((a) => a.startsWith('--w=')) || '--w=1280,390').slice(4).split(',').map(Number);
const only = (args.find((a) => a.startsWith('--s=')) || '').slice(4).split(',').filter(Boolean);
const paths = args.filter((a) => !a.startsWith('--'));
const out = resolve('.local/visual');
mkdirSync(out, { recursive: true });
const browser = await puppeteer.launch({ headless: true, args: ['--disable-3d-apis', '--disable-gpu'] });
async function open(base, p, w) {
  const page = await browser.newPage();
  await page.setViewport({ width: w, height: 900 });
  await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
  await page.evaluateOnNewDocument(() => { try { localStorage.setItem('hh-theme', 'light'); } catch {} });
  await page.goto(base + p, { waitUntil: 'networkidle2', timeout: 60000 });
  await page.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 600) { scrollTo(0, y); await new Promise((r) => setTimeout(r, 50)); } scrollTo(0, 0); });
  await page.addStyleTag({ content: 'header.sticky,[data-nav]{position:relative!important} .fixed{display:none!important}' });
  return page;
}
const ids = (page) => page.$$eval('main section[id]', (s) => s.map((x) => x.id));
for (const p of paths) {
  for (const w of widths) {
    const name = (p.replace(/\W+/g, '_').replace(/^_|_$/g, '') || 'home') + `_${w}`;
    const a = await open('http://localhost:3000', p, w), b = await open('http://localhost:8080', p, w);
    const both = (await ids(a)).filter(async () => true);
    const wpIds = new Set(await ids(b));
    const list = ['header', ...both.filter((id) => wpIds.has(id)).map((id) => `#${id}`), 'footer'].filter((s) => !only.length || only.includes(s.replace('#', '')));
    for (const sel of list) {
      const shots = [];
      for (const page of [a, b]) {
        const el = await page.$(sel);
        // element screenshots can stall on pinned/sticky sections: give up after 20 s and mark it missing
        const shot = el ? el.screenshot({ encoding: 'base64' }).catch(() => null) : null;
        shots.push(await Promise.race([shot, new Promise((r) => setTimeout(() => r(null), 20000))]));
      }
      const v = await browser.newPage();
      await v.setViewport({ width: w * 2 + 24, height: 400 });
      await v.setContent(`<body style="margin:0;display:flex;gap:24px;align-items:flex-start;background:#f0f">${shots.map((s) => (s ? `<img src="data:image/png;base64,${s}" width="${w}">` : `<div style="width:${w}px;height:80px;background:#fff">missing</div>`)).join('')}</body>`);
      const file = join(out, `${name}_${sel.replace(/\W/g, '')}.png`);
      await v.screenshot({ path: file, fullPage: true });
      await v.close();
      console.log(file);
    }
    console.log('draft-only sections:', both.filter((id) => !wpIds.has(id)).join(' ') || 'none', '| wp-only:', [...wpIds].filter((id) => !both.includes(id)).join(' ') || 'none');
    await a.close(); await b.close();
  }
}
await browser.close();
