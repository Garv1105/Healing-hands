// node scripts/check-local.mjs [--only=/prefix/] [--base=http://localhost:8080]
// Crawls every hhphysio.com path on the LOCAL copy (read-only GETs) and compares title, meta description, canonical and
// H1 count with the expected values: docs/content/<file>.md when the page was rewritten, else original-site/pages/<file>.md.
// Also flags raw page-builder shortcodes, PHP notices and internal links that redirect. Exit 0 = all pass.
// Report: .local/check-report.json. Plan: docs/superpowers/plans/2026-11-30-wp-theme-port.md (Task 1).
import { readFileSync, writeFileSync, existsSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { parse } from 'node-html-parser';

const root = join(dirname(fileURLToPath(import.meta.url)), '..');
const fileOf = (path) => (path === '/' ? 'home.md' : `${path.replace(/^\/|\/$/g, '').replace(/\//g, '__')}.md`);
const meta = (md, key) => (md.match(new RegExp(`^- ${key}: (.*)$`, 'm')) || [])[1]?.trim() || '';
const clean = (s) => s.replace(/\s+/g, ' ').replace(/&amp;/g, '&').replace(/&#0?39;|&#8217;/g, "'").replace(/&#8211;/g, '–').trim();

/** Expected title / description / canonical path for a site path. */
export function expectedFor(path) {
  const copy = join(root, 'docs', 'content', fileOf(path));
  const orig = join(root, 'original-site', 'pages', fileOf(path));
  const file = existsSync(copy) ? copy : existsSync(orig) ? orig : null;
  if (!file) return null;
  const md = readFileSync(file, 'utf8');
  const desc = meta(md, 'Meta description');
  const canon = meta(md, 'Canonical');
  return {
    title: clean(md.match(/^# (.*)$/m)[1]),
    description: desc === '(none)' ? '' : clean(desc),
    canonical: canon ? new URL(canon).pathname : path,
  };
}

/** Problems on one page (without the link check, which needs the network). */
export function problemsOf(html, exp) {
  const doc = parse(html);
  const out = [];
  const h1 = doc.querySelectorAll('h1').length;
  if (h1 !== 1) out.push(`h1Count ${h1}`);
  const text = doc.querySelector('body')?.textContent || html;
  if (/\[(vc_|CP_APP|siteorigin)/.test(text)) out.push('raw shortcode');
  if (/(Deprecated|Warning|Notice|Fatal error): /.test(text)) out.push('php notice');
  if (/(Meta description|Featured image): /.test(text)) out.push('copy-file header leaked into the page');
  if (exp) {
    const title = clean(doc.querySelector('title')?.textContent || '');
    if (title !== exp.title) out.push(`title mismatch: "${title}" ≠ "${exp.title}"`);
    const desc = clean(doc.querySelector('meta[name="description"]')?.getAttribute('content') || '');
    if (desc !== exp.description) out.push('description mismatch');
    // the local copy discourages search engines, so Yoast marks pages noindex and omits the canonical: use og:url there
    const canon = doc.querySelector('link[rel="canonical"]')?.getAttribute('href') || doc.querySelector('meta[property="og:url"]')?.getAttribute('content');
    const hasCanonTag = !!doc.querySelector('link[rel="canonical"]');
    const paged = /\/page\/\d+\/$/.test(exp.canonical); // og:url points at page 1 there, so only a real canonical tag counts
    if ((hasCanonTag || !paged) && (!canon || new URL(canon, 'http://x').pathname !== exp.canonical)) out.push(`canonical mismatch: ${canon}`);
  }
  return out;
}

async function main() {
  const arg = (k, d) => (process.argv.find((a) => a.startsWith(`--${k}=`)) || '').split('=')[1] || d;
  const base = arg('base', 'http://localhost:8080');
  const only = arg('only', '');
  const index = JSON.parse(readFileSync(join(root, 'design', 'ai-studio', 'src', 'data', 'site-index.json'), 'utf8'));
  const paths = ['/', ...index.map((p) => p.path)].filter((p) => p.startsWith(only));
  const links = new Map(); // internal href → status (each checked once)
  const report = [];
  const linkStatus = async (href) => {
    if (!links.has(href)) links.set(href, fetch(base + href, { method: 'HEAD', redirect: 'manual' }).then((r) => r.status, () => 0));
    return links.get(href);
  };
  let i = 0;
  const worker = async () => {
    while (i < paths.length) {
      const path = paths[i++];
      const row = { path, status: 0, problems: [] };
      try {
        const res = await fetch(base + path, { redirect: 'manual' });
        row.status = res.status;
        if (res.status !== 200) row.problems.push(`status ${res.status}`);
        else {
          const html = await res.text();
          row.problems.push(...problemsOf(html, expectedFor(path)));
          const hrefs = new Set(parse(html).querySelectorAll('a[href]').map((a) => a.getAttribute('href'))
            .map((h) => { try { const u = new URL(h, base); return u.origin === new URL(base).origin ? u.pathname : null; } catch { return null; } })
            .filter((h) => h && !/^\/wp-(content|admin|login)/.test(h)));
          for (const h of hrefs) { const s = await linkStatus(h); if (s >= 300 && s < 400) row.problems.push(`internal redirect ${h}`); }
        }
      } catch (e) { row.problems.push(`fetch failed: ${e.message}`); }
      report.push(row);
    }
  };
  await Promise.all(Array.from({ length: 4 }, worker));
  report.sort((a, b) => a.path.localeCompare(b.path));
  writeFileSync(join(root, '.local', 'check-report.json'), JSON.stringify(report, null, 1));
  const bad = report.filter((r) => r.problems.length);
  const kinds = {};
  bad.forEach((r) => r.problems.forEach((p) => { const k = p.split(/[:"]/)[0].replace(/ \/.*$/, '').trim(); kinds[k] = (kinds[k] || 0) + 1; }));
  console.log(`${report.length - bad.length}/${report.length} pages pass`, kinds);
  process.exit(bad.length ? 1 : 0);
}

if (process.argv[1] && fileURLToPath(import.meta.url) === process.argv[1]) main();
