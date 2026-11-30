import { test } from 'node:test';
import assert from 'node:assert/strict';
import { expectedFor, problemsOf } from '../check-local.mjs';

test('expected values come from the copy file when one exists', () => {
  const e = expectedFor('/services/pain-management/');
  assert.match(e.description, /^Pain management physiotherapy|physiotherapy/i);
  assert.equal(e.canonical, '/services/pain-management/');
});

test('expected values fall back to the scrape', () => {
  const e = expectedFor('/heat-or-ice/');
  assert.ok(e.title.length > 5);
});

test('problemsOf flags H1s, shortcodes, notices and title mismatch', () => {
  const exp = { title: 'A', description: '', canonical: '/x/' };
  const html = '<html><head><title>B</title><link rel="canonical" href="http://localhost:8080/x/"></head><body><h1>1</h1><h1>2</h1>[vc_row] Deprecated: thing</body></html>';
  const p = problemsOf(html, exp);
  assert.ok(p.includes('h1Count 2'));
  assert.ok(p.includes('raw shortcode'));
  assert.ok(p.includes('php notice'));
  assert.ok(p.some((x) => x.startsWith('title mismatch')));
  assert.ok(!p.some((x) => x.startsWith('canonical')));
});

test('problemsOf flags a copy-file header leaking into the page', () => {
  const p = problemsOf('<html><head><title>A</title></head><body><h1>x</h1><ul><li>Meta description: leak</li></ul></body></html>', null);
  assert.ok(p.includes('copy-file header leaked into the page'));
});
