// node scripts/compare-visual.mjs [--w=1280,390] /path/ … : screenshots the approved draft (:3000) and the WP theme (:8080)
// at the same path and width (light, reduced motion, WebGL off) and writes draft | WP side by side to .local/visual/.
// Plan: docs/superpowers/plans/2026-11-30-wp-visual-match.md (step 2). Uses the global puppeteer.
import { createRequire } from 'node:module';
import { execSync } from 'node:child_process';
import { mkdirSync, readFileSync } from 'node:fs';
import { join, resolve } from 'node:path';
const require = createRequire(join(execSync('npm root -g').toString().trim(), 'noop.js'));
const puppeteer = require('puppeteer');
const args = process.argv.slice(2);
const widths = (args.find((a) => a.startsWith('--w=')) || '--w=1280,390').slice(4).split(',').map(Number);
const paths = args.filter((a) => !a.startsWith('--'));
const out = resolve('.local/visual');
mkdirSync(out, { recursive: true });
const browser = await puppeteer.launch({ headless: true, args: ['--disable-3d-apis', '--disable-gpu'] });
async function shot(base, p, w, file) {
  const page = await browser.newPage();
  await page.setViewport({ width: w, height: 900 });
  await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
  await page.evaluateOnNewDocument(() => { try { localStorage.setItem('hh-theme', 'light'); } catch {} });
  await page.goto(base + p, { waitUntil: 'networkidle2', timeout: 60000 });
  // scroll through once so reveal-on-scroll content is shown, then back to the top
  await page.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 600) { scrollTo(0, y); await new Promise((r) => setTimeout(r, 60)); } scrollTo(0, 0); });
  await new Promise((r) => setTimeout(r, 600));
  await page.screenshot({ path: file, fullPage: true, captureBeyondViewport: false });
  await page.close();
}
for (const p of paths) {
  for (const w of widths) {
    const name = (p.replace(/\W+/g, '_').replace(/^_|_$/g, '') || 'home') + `_${w}`;
    const a = join(out, `${name}_draft.png`), b = join(out, `${name}_wp.png`);
    await shot('http://localhost:3000', p, w, a);
    await shot('http://localhost:8080', p, w, b);
    const page = await browser.newPage();
    await page.setViewport({ width: w * 2 + 24, height: 900 });
    const src = (f) => 'data:image/png;base64,' + readFileSync(f).toString('base64');
    await page.setContent(`<body style="margin:0;display:flex;gap:24px;align-items:flex-start;background:#f0f"><img src="${src(a)}" width="${w}"><img src="${src(b)}" width="${w}"></body>`);
    await page.screenshot({ path: join(out, `${name}_side.png`), fullPage: true });
    await page.close();
    console.log(join(out, `${name}_side.png`));
  }
}
await browser.close();
