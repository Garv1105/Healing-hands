// node scripts/derive-copy.mjs <slug-file> [...]: start a docs/content copy file from the live scrape
// (original-site/pages/<file>.md): the header and the post body, minus the comment form, "Share it…" lines and the
// scraped JSON-LD, with old /blog/<category>/<post>/ links (404s, SEO audit) pointed at /<post>/. Never overwrites.
import { readFileSync, writeFileSync, existsSync } from 'node:fs';

for (const f of process.argv.slice(2)) {
  const out = `docs/content/${f}.md`;
  if (existsSync(out)) { console.log('exists, skipped:', out); continue; }
  const src = readFileSync(`original-site/pages/${f}.md`, 'utf8').replace(/\r\n/g, '\n');
  const [head, rest] = src.split(/\n---\n/);
  let body = rest.split(/\n### Leave a Reply|\n## \d+ comments?\b/)[0];
  body = body
    .replace(/https:\/\/hhphysio\.com\/blog\/(?!page\/)(?:[^/\s)]+\/)+([^/\s)]+)\//g, 'https://hhphysio.com/$1/')
    .split('\n').filter((l) => l.trim() && !/^Share it with others/.test(l) && !/^#\s/.test(l)).join('\n'); // the scrape repeats the H1 in the body
  writeFileSync(out, head.split('\n').filter((l) => l.trim()).join('\n') + '\n---\n' + body + '\n');
  console.log('written:', out);
}
