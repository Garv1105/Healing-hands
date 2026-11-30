// node check-static.mjs <base> : end-to-end check of the deployed snapshot. Every page from the site index + home:
// status 200, exactly one <h1>, no "localhost" left, no PHP error text; every internal link and asset it references
// must answer 200 (redirects to a 200 count as fine). Prints a summary and the problems.
import { readFileSync } from 'node:fs';
const base = process.argv[2].replace(/\/$/, '');
const index = JSON.parse(readFileSync('D:/Vs Code Projects/Healing Hands/design/ai-studio/src/data/site-index.json', 'utf8'));
const pages = ['/', ...index.map((p) => p.path)];
const status = new Map();
const check = (u) => {
  if (!status.has(u)) status.set(u, fetch(base + u, { method: 'GET', redirect: 'follow' }).then((r) => { r.body?.cancel(); return r.status; }, () => 0));
  return status.get(u);
};
const problems = [];
const refs = new Map(); // url -> first page that uses it
let i = 0, ok = 0;
async function worker() {
  while (i < pages.length) {
    const p = pages[i++];
    const r = await fetch(base + p).catch(() => null);
    if (!r || r.status !== 200) { problems.push(`PAGE ${p} → ${r ? r.status : 'fetch failed'}`); continue; }
    const html = await r.text();
    const h1 = (html.match(/<h1[\s>]/g) || []).length;
    if (h1 !== 1) problems.push(`H1 ${p} has ${h1}`);
    if (/localhost/.test(html)) problems.push(`LOCALHOST left in ${p}`);
    if (/(Fatal error|Warning|Deprecated|Notice):\s/.test(html.replace(/<script[\s\S]*?<\/script>/g, ''))) problems.push(`PHP text in ${p}`);
    for (const m of html.matchAll(/(?:href|src)=["']([^"'#]+)["']|srcset=["']([^"']+)["']/g)) {
      const vals = m[2] ? m[2].split(',').map((s) => s.trim().split(/\s+/)[0]) : [m[1]];
      for (const v of vals) {
        let u; try { u = new URL(v.replace(/&amp;/g, '&'), base + p); } catch { continue; }
        if (u.origin !== new URL(base).origin) continue;
        if (/^\/(wp-json|xmlrpc|wp-admin|wp-login|feed|comments\/feed)|\/feed\/$|\?/.test(u.pathname + u.search)) continue; // dynamic WP endpoints, not part of a static copy
        if (!refs.has(u.pathname)) refs.set(u.pathname, p);
      }
    }
    ok++;
  }
}
await Promise.all(Array.from({ length: 8 }, worker));
const list = [...refs.keys()];
let j = 0;
await Promise.all(Array.from({ length: 16 }, async () => { while (j < list.length) { const u = list[j++]; const s = await check(u); if (s !== 200) problems.push(`BROKEN ${u} (${s}) used on ${refs.get(u)}`); } }));
console.log(`${ok}/${pages.length} pages OK, ${list.length} internal links/assets checked, ${problems.length} problems`);
const kinds = {};
problems.forEach((x) => { const k = x.split(' ')[0]; kinds[k] = (kinds[k] || 0) + 1; });
console.log(kinds);
console.log(problems.slice(0, 60).join('\n'));
