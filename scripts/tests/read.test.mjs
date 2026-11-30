// Needs the local site running (http://localhost:8080). Plan Task 6.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { parse } from 'node-html-parser';

const get = async (p) => { const r = await fetch(`http://localhost:8080${p}`); return { status: r.status, doc: parse(await r.text()) }; };

test('post: one H1, byline with date, at most 2 reviews, related posts', async () => {
  const { doc } = await get('/stages-of-osteoarthritis-how-physiotherapy-helps-in-osteoarthritis/');
  assert.equal(doc.querySelectorAll('h1').length, 1);
  assert.ok(doc.querySelector('main time[datetime]'));
  assert.ok(doc.querySelectorAll('.hh-review').length <= 2);
  assert.ok(doc.querySelectorAll('main a[href]').length > 10);
});

test('blog pagination and archives list posts', async () => {
  for (const p of ['/blog/page/2/', '/category/back-pain/']) {
    const { status, doc } = await get(p);
    assert.equal(status, 200, p);
    assert.ok(doc.querySelectorAll('main a.hh-card-link').length > 0, p);
    assert.equal(doc.querySelectorAll('h1').length, 1, p);
  }
});

test('unknown URL gets the designed 404 page', async () => {
  const { status, doc } = await get('/no-such-page/');
  assert.equal(status, 404);
  assert.match(doc.querySelector('h1').textContent, /couldn.t find/);
});

test('testimonial page shows the patient name as its H1', async () => {
  const { doc } = await get('/testimonial/vivek-kumar/');
  assert.equal(doc.querySelector('h1').textContent.trim(), 'Vivek Kumar');
  assert.ok(doc.querySelector('blockquote.hh-quote'));
});
