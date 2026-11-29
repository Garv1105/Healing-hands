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
const out = { faqs: d.FAQS, regions: d.SYMPTOM_REGIONS, services: d.SERVICES, clinics: d.CLINIC_LOCATIONS, testimonials: d.HH_TESTIMONIALS, team: d.HH_TEAM, conditions: d.CONDITIONS };
writeFileSync(join(root, 'wp-theme/healing-hands/inc/home.json'), JSON.stringify(out));
console.log(Object.fromEntries(Object.entries(out).map(([k, v]) => [k, v?.length])));
