// node scripts/export-seo.mjs
// The SEO audit's per-URL decisions (hhphysio.com-audit/findings/url-verdicts.json) → wp-theme/healing-hands/inc/seo.json,
// read by inc/seo.php: noindex paths (kept live, out of the sitemap) and one-hop 301s for the broken old URLs.
import { readFileSync, writeFileSync } from 'node:fs';
const v = JSON.parse(readFileSync('hhphysio.com-audit/findings/url-verdicts.json', 'utf8'));
const noindex = v.filter((x) => x.verdict === 'noindex').map((x) => x.path).sort();
const redirects = Object.fromEntries(v.filter((x) => x.verdict === 'fix-404' && x.target && x.target !== x.path).map((x) => [x.path, x.target]));
// owner-retired pages (docs/content/retired.json): unpublished, so their URLs 404 and get a one-hop 301
Object.assign(redirects, JSON.parse(readFileSync('docs/content/retired.json', 'utf8')));
for (const [k, to] of Object.entries(redirects)) if (redirects[to]) redirects[k] = redirects[to]; // never chain two hops
writeFileSync('wp-theme/healing-hands/inc/seo.json', JSON.stringify({ noindex, redirects }, null, 1));
console.log({ noindex: noindex.length, redirects: Object.keys(redirects).length });
