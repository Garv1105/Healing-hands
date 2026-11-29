// node scripts/export-related.mjs
// Precomputes, with the draft's own rules (design/ai-studio/src/data/related.ts), which patient reviews and which blog
// posts each page shows, and writes them to wp-theme/healing-hands/inc/related.json for the PHP templates (plan Task 4).
// Rerun after changing related.ts or adding posts. Quotes stay word for word: they are copied, never edited.
import { readFileSync, writeFileSync, mkdirSync } from 'node:fs';
import { join, dirname } from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';
import { transformSync } from '../design/ai-studio/node_modules/esbuild/lib/main.js';

const root = join(dirname(fileURLToPath(import.meta.url)), '..');
const ts = readFileSync(join(root, 'design/ai-studio/src/data/related.ts'), 'utf8');
mkdirSync(join(root, '.local'), { recursive: true });
const tmp = join(root, '.local', 'related.mjs');
writeFileSync(tmp, transformSync(ts, { loader: 'ts', format: 'esm' }).code);
const { reviewsFor, postTopicRes } = await import(pathToFileURL(tmp).href);
const index = JSON.parse(readFileSync(join(root, 'design/ai-studio/src/data/site-index.json'), 'utf8'));
const posts = index.filter((p) => p.type === 'post').sort((a, b) => (b.date || '').localeCompare(a.date || ''));

// same as relatedPosts() / topicPosts() in design/ai-studio/src/pages/shared.tsx
const STOP = new Set(['physiotherapy', 'physical', 'therapy', 'therapies', 'treatment', 'bangalore', 'bengaluru', 'clinic', 'best', 'healing', 'hands', 'advanced', 'near', 'with', 'your', 'and', 'the', 'for', 'pain']);
function relatedPosts(title, n, exclude = '') {
  const words = title.toLowerCase().split(/[^a-z]+/).filter((w) => w.length > 3 && !STOP.has(w)).map((w) => w.replace(/s$/, ''));
  const all = posts.filter((p) => p.path !== exclude);
  if (!words.length) return all.slice(0, n);
  const score = (p) => words.reduce((s, w) => s + (p.title.toLowerCase().includes(w) ? 3 : 0) + ((p.excerpt || '').toLowerCase().includes(w) ? 1 : 0), 0);
  const hits = all.map((p) => [score(p), p]).filter(([s]) => s > 0).sort((a, b) => b[0] - a[0]).map(([, p]) => p);
  return [...hits, ...all.filter((p) => !hits.includes(p))].slice(0, n);
}
function topicPosts(path, title, n = 3) {
  const res = postTopicRes(path);
  if (!res.length) return relatedPosts(title, n);
  const score = (p) => { const t = `${p.title} ${p.excerpt || ''}`.toLowerCase(); return res.reduce((s, re, i) => s + (re.test(t) ? res.length - i : 0), 0); };
  const hits = posts.map((p) => [score(p), p]).filter(([s]) => s > 0).sort((a, b) => b[0] - a[0]).map(([, p]) => p);
  return hits.length >= n ? hits.slice(0, n) : [...hits, ...relatedPosts(title, n).filter((p) => !hits.includes(p))].slice(0, n);
}

const out = {};
for (const p of index) {
  if (['service', 'therapy', 'symptom', 'landing', 'branch'].includes(p.type)) {
    out[p.path] = { reviews: reviewsFor(p.path, 3, p.title), posts: p.type === 'branch' ? [] : topicPosts(p.path, p.title).map((x) => x.path) };
  } else if (p.type === 'post') {
    out[p.path] = { reviews: reviewsFor(p.path, 2, p.title), posts: relatedPosts(p.title, 3, p.path).map((x) => x.path) };
  }
}
writeFileSync(join(root, 'wp-theme/healing-hands/inc/related.json'), JSON.stringify(out));
console.log(`${Object.keys(out).length} pages, ${Object.values(out).filter((v) => v.reviews.length).length} with reviews`);
