// node scripts/export-hubs.mjs → wp-theme/healing-hands/inc/hubs.json
// Each post's topic hub, from the SEO audit's cluster plan (hhphysio.com-audit/findings/cluster-plan.json):
// the theme's "Part of" box on posts links every spoke to its hub (audit finding CA-1: no post linked to any
// service, therapy or symptom page). The shoulder hub doesn't exist yet and its category is noindex, so shoulder
// posts point at orthopaedic physiotherapy until /symptoms/shoulder-pain/ is written.
import { readFileSync, writeFileSync } from 'node:fs';

const plan = JSON.parse(readFileSync('hhphysio.com-audit/findings/cluster-plan.json', 'utf8'));
// anchor text per hub (the hub keyword, in plain words)
const LABEL = {
  '/symptoms/back-pain/': 'Back pain physiotherapy in Bangalore',
  '/symptoms/neck-pain/': 'Neck pain physiotherapy in Bangalore',
  '/symptoms/knee-pain/': 'Knee pain physiotherapy in Bangalore',
  '/symptoms/muscle-stiffness/': 'Muscle stiffness treatment',
  '/services/sports-physiotherapy/': 'Sports injury physiotherapy',
  '/services/ergonomics-posture-correction/': 'Posture correction physiotherapy',
  '/services/physiotherapy-at-home-near-you-bangalore/': 'Physiotherapy at home in Bangalore',
  '/services/pre-post-surgical-rehabilitation/': 'Physiotherapy before and after surgery',
  '/services/orthopedic-physiotherapy-bangalore/': 'Orthopaedic physiotherapy in Bangalore',
  '/services/pain-management/': 'Pain management physiotherapy',
  '/services/strength-and-conditioning/': 'Strength and conditioning',
};
const SUB = { '/symptoms/shoulder-pain/': '/services/orthopedic-physiotherapy-bangalore/' }; // planned, not written

const out = {};
for (const h of plan.hubs) {
  const hub = SUB[h.pillar.url] || h.pillar.url;
  for (const c of h.clusters) for (const p of c.posts) if (p.status !== 'planned') out[p.url] = hub;
}
const un = plan.unclustered;
for (const u of un.womens_health.posts) out[u] = un.womens_health.link_to;
for (const [u, to] of Object.entries(un.wellness_lifestyle.posts)) if (LABEL[to]) out[u] ??= to; // only links to hubs

const missing = [...new Set(Object.values(out))].filter((u) => !LABEL[u]);
if (missing.length) throw new Error('no label for ' + missing.join(', '));
const hubs = Object.fromEntries(Object.entries(out).map(([u, to]) => [u, { url: to, label: LABEL[to] }]));
writeFileSync('wp-theme/healing-hands/inc/hubs.json', JSON.stringify(hubs, null, 1) + '\n');
console.log(Object.keys(hubs).length, 'posts mapped');
