// node snapshot.mjs <outDir> : static copy of the LOCAL WordPress site (http://localhost:8080) for a shareable preview.
// Every page from the draft's site index + home, plus every local asset they (and their CSS) reference.
// Absolute localhost URLs become root-relative. Pages get noindex; robots.txt blocks crawlers (no duplicate content).
import { mkdirSync, writeFileSync, readFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
const BASE = 'http://localhost:8080';
const out = process.argv[2];
const root = 'D:/Vs Code Projects/Healing Hands';
const index = JSON.parse(readFileSync(join(root, 'design/ai-studio/src/data/site-index.json'), 'utf8'));
const pages = ['/', ...index.map((p) => p.path)];
const assets = new Set();
const done = new Set();
const strip = (t) => t.replaceAll('http://localhost:8080', '').replaceAll('http:\\/\\/localhost:8080', '').replaceAll('//localhost:8080', '');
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
writeFileSync(join(out, 'vercel.json'), JSON.stringify({ cleanUrls: false, trailingSlash: true, headers: [{ source: '/(.*)', headers: [{ key: 'X-Robots-Tag', value: 'noindex, nofollow' }] }] }, null, 1));
writeFileSync(join(out, 'failed.txt'), failed.join('\n'));
console.log('failed total', failed.length);
