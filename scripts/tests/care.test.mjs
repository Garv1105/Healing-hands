// Needs the local site running (http://localhost:8080). Plan Task 4.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { parse } from 'node-html-parser';

const related = JSON.parse(readFileSync('wp-theme/healing-hands/inc/related.json', 'utf8'));
const get = async (p) => parse(await (await fetch(`http://localhost:8080${p}`)).text());

for (const [path, topic] of [['/symptoms/back-pain/', /back|sciatica/], ['/services/sports-physiotherapy/', /sports|ankle|knee|run/]]) {
  test(`${path}: one H1 and only on-topic reviews`, async () => {
    const doc = await get(path);
    assert.equal(doc.querySelectorAll('h1').length, 1);
    const names = doc.querySelectorAll('li.hh-card:has(blockquote.hh-quote)').map((li) => li.querySelector('p a, p')?.textContent.trim().split('\n')[0]);
    assert.ok(names.length > 0, 'has reviews');
    for (const r of related[path].reviews) assert.match(r.topics.join(' '), topic, `${r.name} is on topic`);
  });
}

test('service page lifts its steps into the sapphire band', async () => {
  const doc = await get('/services/sports-physiotherapy/');
  assert.ok(doc.querySelector('.hh-sapphire .hh-band-steps .hh-step'), 'steps inside the band');
  assert.ok(!doc.querySelector('.hh-article .hh-steps'), 'not repeated in the article');
});

test('therapy page has the switcher with the current therapy marked', async () => {
  const doc = await get('/therapies/dry-needling-therapy/');
  assert.equal(doc.querySelectorAll('nav[aria-label="All therapies"] a').length, 10);
  assert.ok(doc.querySelector('nav[aria-label="All therapies"] a[aria-current="page"]'));
});
