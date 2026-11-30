// Needs the local site running (http://localhost:8080). Plan Task 7.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { parse } from 'node-html-parser';

const html = await (await fetch('http://localhost:8080/')).text();
const doc = parse(html);

test('one H1, the draft headline', () => {
  assert.equal(doc.querySelectorAll('h1').length, 1);
  assert.equal(doc.querySelector('h1').textContent.replace(/\s+/g, ' ').trim(), 'Physiotherapy in Bangalore that starts with what you want back.');
});

test('10 symptom regions, 10 FAQs, 3 clinics with their real photos, the CF7 form', () => {
  assert.equal(doc.querySelectorAll('#symptoms [data-region-panel]').length, 10);
  assert.equal(doc.querySelectorAll('#faqs [role=tabpanel]').length, 10);
  const clinics = doc.querySelectorAll('#clinics [data-clinic-layer] img').map((i) => i.getAttribute('src'));
  assert.equal(clinics.length, 3);
  for (const s of clinics) assert.match(s, /\/wp-content\/uploads\/2021\/0[67]\/.*Branch/);
  assert.ok(doc.querySelector('#book form.wpcf7-form'));
});

test('no React, three.js or GSAP; theme JS stays small', async () => {
  const srcs = doc.querySelectorAll('script[src]').map((s) => s.getAttribute('src'));
  assert.ok(!srcs.some((s) => /react|three|gsap/i.test(s)), srcs.join('\n'));
  let bytes = 0;
  for (const s of srcs.filter((x) => x.includes('/themes/healing-hands/'))) bytes += (await (await fetch(s)).arrayBuffer()).byteLength;
  assert.ok(bytes < 60_000, `theme JS ${bytes} bytes`);
});

test('trust figures are not shown until verified', () => {
  assert.ok(!/4\.9★|980\+|12,000\+/.test(doc.querySelector('#top').textContent));
  assert.match(doc.querySelector('#top').textContent, /Since 2017/);
});

test('wave background: small script, no canvas in the server HTML (no layout shift)', async () => {
  const { gzipSync } = await import('node:zlib');
  const { readFileSync } = await import('node:fs');
  assert.ok(gzipSync(readFileSync('wp-theme/healing-hands/assets/js/wave.js')).length < 4096);
  assert.ok(doc.querySelectorAll('script[src*="wave.js"]').length === 1);
  assert.ok(!doc.querySelector('canvas'));
});
