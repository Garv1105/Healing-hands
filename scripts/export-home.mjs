// node scripts/export-home.mjs
// Copies the homepage content of the approved draft (design/ai-studio/src/data/clinicData.ts: FAQs, symptom map
// regions, services, clinics, testimonials, team) into wp-theme/healing-hands/inc/home.json, so the PHP homepage uses
// the same words (plan Task 7). Rerun after editing clinicData.ts.
import { readFileSync, writeFileSync } from 'node:fs';
import { join, dirname } from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';
import { transformSync } from '../design/ai-studio/node_modules/esbuild/lib/main.js';

const root = join(dirname(fileURLToPath(import.meta.url)), '..');
const ts = readFileSync(join(root, 'design/ai-studio/src/data/clinicData.ts'), 'utf8');
const tmp = join(root, '.local', 'clinicData.mjs');
writeFileSync(tmp, transformSync(ts, { loader: 'ts', format: 'esm' }).code);
const d = await import(pathToFileURL(tmp).href);
const out = { faqs: d.FAQS, regions: d.SYMPTOM_REGIONS, services: d.SERVICES, clinics: d.CLINIC_LOCATIONS, testimonials: d.HH_TESTIMONIALS, team: d.HH_TEAM, conditions: d.CONDITIONS, stiffness: d.MUSCLE_STIFFNESS };
writeFileSync(join(root, 'wp-theme/healing-hands/inc/home.json'), JSON.stringify(out));
console.log(Object.fromEntries(Object.entries(out).map(([k, v]) => [k, v?.length])));

// Header menus (design/ai-studio/src/data/siteNav.ts) → inc/nav.json (visual match step 3)
const navTs = readFileSync(join(root, 'design/ai-studio/src/data/siteNav.ts'), 'utf8')
  .replace(/from '\.\/site-index\.json';/, `from '${pathToFileURL(join(root, 'design/ai-studio/src/data/site-index.json')).href}' with { type: 'json' };`);
const navTmp = join(root, '.local', 'siteNav.mjs');
writeFileSync(navTmp, transformSync(navTs, { loader: 'ts', format: 'esm' }).code);
const nav = await import(pathToFileURL(navTmp).href);
writeFileSync(join(root, 'wp-theme/healing-hands/inc/nav.json'), JSON.stringify({ groups: nav.NAV_GROUPS, blog: nav.NAV_BLOG }));

// Every lucide icon the draft's components import → inc/icons.json { kebab-name: inner SVG } for hh_lucide()
import { readdirSync } from 'node:fs';
const used = new Set();
for (const dir of ['components', 'pages']) {
  const d2 = join(root, 'design/ai-studio/src', dir);
  for (const f of readdirSync(d2).filter((x) => x.endsWith('.tsx'))) {
    const m = readFileSync(join(d2, f), 'utf8').match(/import \{([^}]+)\} from 'lucide-react'/);
    if (m) m[1].split(',').map((s) => s.trim().split(/\s+as\s+/)[0]).filter(Boolean).forEach((n) => n !== 'type' && used.add(n));
  }
}
// icons used only by the PHP templates (homepage treatments + services, 30 Nov 2026)
['Hand', 'Dumbbell', 'Sparkles', 'Zap', 'HeartPulse', 'PersonStanding', 'Armchair', 'Shield'].forEach((n) => used.add(n));
const icons = {};
for (const n of used) {
  const kebab = n.replace(/([a-z0-9])([A-Z])/g, '$1-$2').replace(/([A-Za-z])(\d)/g, '$1-$2').toLowerCase();
  let src;
  const dir = join(root, 'design/ai-studio/node_modules/lucide-react/dist/esm/icons');
  try { src = readFileSync(join(dir, `${kebab}.js`), 'utf8'); const alias = src.match(/from '\.\/([\w-]+)\.js'/); if (!src.includes('__iconNode = ') && alias) src = readFileSync(join(dir, `${alias[1]}.js`), 'utf8'); } catch { console.warn('icon not found', n); continue; }
  const node = Function(`return ${src.match(/const __iconNode = (\[[\s\S]*?\]);\n/)[1]}`)();
  icons[kebab] = node.map(([tag, attrs]) => `<${tag} ${Object.entries(attrs).filter(([k]) => k !== 'key').map(([k, v]) => `${k}="${v}"`).join(' ')}/>`).join('');
}
writeFileSync(join(root, 'wp-theme/healing-hands/inc/icons.json'), JSON.stringify(icons));
console.log('nav groups', nav.NAV_GROUPS.length, 'icons', Object.keys(icons).length);

// Service diagrams (ServiceDiagrams.tsx) rendered once to static SVG → inc/diagrams.json (className slot: __CLS__)
const { buildSync } = await import('../design/ai-studio/node_modules/esbuild/lib/main.js');
const dgOut = join(root, '.local', 'diagrams.mjs');
buildSync({ entryPoints: [join(root, 'design/ai-studio/src/components/ServiceDiagrams.tsx')], bundle: true, format: 'esm', platform: 'node', jsx: 'automatic', outfile: dgOut, nodePaths: [join(root, 'design/ai-studio/node_modules')] });
const React = (await import(pathToFileURL(join(root, 'design/ai-studio/node_modules/react/index.js')).href)).default;
const { renderToStaticMarkup } = (await import(pathToFileURL(join(root, 'design/ai-studio/node_modules/react-dom/server.node.js')).href)).default;
const dg = await import(pathToFileURL(dgOut).href);
const diagrams = Object.fromEntries(Object.entries(dg).map(([k, C]) => [k, renderToStaticMarkup(React.createElement(C, { className: '__CLS__' }))]));
writeFileSync(join(root, 'wp-theme/healing-hands/inc/diagrams.json'), JSON.stringify(diagrams));
console.log('diagrams', Object.keys(diagrams).join(' '));
