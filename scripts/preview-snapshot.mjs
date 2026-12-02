// node scripts/preview-snapshot.mjs <outDir>, then in <outDir>: vercel deploy --prod; then node scripts/check-preview.mjs <url>
// Static copy of the LOCAL WordPress site (http://localhost:8080) for a shareable preview.
// Every page from the draft's site index + home, plus every local asset they (and their CSS) reference.
// Absolute localhost URLs become root-relative. Pages get noindex; robots.txt blocks crawlers (no duplicate content).
import { mkdirSync, writeFileSync, readFileSync, readdirSync } from 'node:fs';
import { dirname, join } from 'node:path';
const BASE = 'http://localhost:8080';
const out = process.argv[2];
const root = 'D:/Vs Code Projects/Healing Hands';
const index = JSON.parse(readFileSync(join(root, 'design/ai-studio/src/data/site-index.json'), 'utf8'));
// pages the theme added after the draft's index was made (2 Dec: /bodyiq/)
const pages = ['/', '/bodyiq/', ...index.map((p) => p.path)];
const assets = new Set();
const done = new Set();
const strip = (t) => t.replaceAll('http://localhost:8080', '').replaceAll('http:\\/\\/localhost:8080', '').replaceAll('//localhost:8080', '')
  .replaceAll('http://localhost/', '/').replaceAll('http:\\/\\/localhost\\/', '\\/'); // old og:image URLs saved without the port
const save = (path, data) => { const f = join(out, decodeURI(path)); mkdirSync(dirname(f), { recursive: true }); writeFileSync(f, data); };
const collect = (text, from) => {
  const re = /(?:src|href|content|poster)=["']([^"']+)["']|srcset=["']([^"']+)["']|url\(\s*['"]?([^'")]+)['"]?\s*\)/g;
  for (const m of text.matchAll(re)) {
    const vals = m[2] ? m[2].split(',').map((s) => s.trim().split(/\s+/)[0]) : [m[1] || m[3]];
    for (const v of vals) {
      if (!v || v.startsWith('data:') || v.startsWith('#')) continue;
      let u; try { u = new URL(v.replace(/&amp;/g, '&'), BASE + from); } catch { continue; }
      if (u.origin !== BASE) continue;
      if (/^\/(wp-content|wp-includes)\//.test(u.pathname) && /\.\w{2,5}$/.test(u.pathname)) assets.add(u.pathname);
    }
  }
};
let i = 0, failed = [];
async function worker() {
  while (i < pages.length) {
    const p = pages[i++];
    try {
      const r = await fetch(BASE + p, { redirect: 'manual' });
      if (r.status !== 200) { failed.push(`${p} ${r.status}`); continue; }
      let html = await r.text();
      collect(html, p);
      html = strip(html);
      if (!/name=["']robots["']/.test(html)) html = html.replace('<head>', '<head><meta name="robots" content="noindex, nofollow">');
      save(p.endsWith('/') ? p + 'index.html' : p, html);
    } catch (e) { failed.push(`${p} ${e.message}`); }
  }
}
await Promise.all(Array.from({ length: 4 }, worker));
console.log('pages', pages.length - failed.length, 'failed', failed.length);
// desktop 3D (assets/js/main.js imports these at runtime, so no page references them)
for (const d of ['assets/js/3d', 'assets/3d']) for (const f of readdirSync(join(root, 'wp-theme/healing-hands', d))) assets.add(`/wp-content/themes/healing-hands/${d}/${f}`);
// assets (CSS adds fonts/images found inside it)
const queue = [...assets];
while (queue.length) {
  const a = queue.shift();
  if (done.has(a)) continue;
  done.add(a);
  try {
    const r = await fetch(BASE + a);
    if (r.status !== 200) { failed.push(`${a} ${r.status}`); continue; }
    if (/\.(css|js)$/.test(a)) {
      let t = await r.text();
      if (a.endsWith('.css')) { const before = assets.size; collect(t, a); for (const x of assets) if (!done.has(x)) queue.push(x); }
      save(a, strip(t));
    } else save(a, Buffer.from(await r.arrayBuffer()));
  } catch (e) { failed.push(`${a} ${e.message}`); }
}
console.log('assets', done.size);
writeFileSync(join(out, 'robots.txt'), 'User-agent: *\nDisallow: /\n');
// Static files for the existing Vercel project (its own settings build the React draft), search engines kept out.
// Pages that exist only on live go to hhphysio.com; the SEO audit's one-hop 301s (inc/seo.json) are mirrored.
const live = ['back-neck-pain-physiotherapy-bangalore', 'knee-pain-physiotherapy-bangalore', 'physiotherapist-near-me-bangalore', 'post-surgery-physiotherapy-bangalore', 'sports-injury-physiotherapy-bangalore', 'dos-and-donts-for-home-quarantine'].map((s) => `/${s}/`);
const seo = JSON.parse(readFileSync(join(root, 'wp-theme/healing-hands/inc/seo.json'), 'utf8'));
const redirects = [
  ...live.map((source) => ({ source, destination: `https://hhphysio.com${source}`, permanent: false })),
  ...Object.entries(seo.redirects).filter(([from]) => !live.includes(from)).map(([source, destination]) => ({ source, destination, permanent: true })),
];
writeFileSync(join(out, 'vercel.json'), JSON.stringify({ framework: null, installCommand: '', buildCommand: '', outputDirectory: '.', trailingSlash: true, redirects, headers: [{ source: '/(.*)', headers: [{ key: 'X-Robots-Tag', value: 'noindex, nofollow' }] }] }, null, 1));
mkdirSync(join(out, '.vercel'), { recursive: true });
writeFileSync(join(out, '.vercel', 'project.json'), readFileSync(join(root, 'design/ai-studio/.vercel/project.json')));
console.log(failed.join('\n'));
console.log('failed total', failed.length);
