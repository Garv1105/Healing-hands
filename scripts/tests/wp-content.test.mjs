import { test } from 'node:test';
import assert from 'node:assert/strict';
import { renderBlocks, fixHref, planPush } from '../wp-content.mjs';

test('lead card, steps, quote, chips', () => {
  const h = renderBlocks([
    { t: 'p', lead: 'Cost', text: 'Consultation fees start at ₹500.' },
    { t: 'p', lead: 'Listen', step: 1, text: 'We listen first.' },
    { t: 'p', lead: 'Assess', step: 2, text: 'Then we assess.' },
    { t: 'p', text: '"Great clinic." Kiran' },
    { t: 'ul', items: Array.from({ length: 11 }, (_, i) => `Item ${i}`) },
  ]);
  assert.match(h, /<div class="hh-card"><p class="hh-card__lead">Cost<\/p>/);
  assert.match(h, /<ol class="hh-steps"><li class="hh-step" data-step="1">.*data-step="2".*<\/ol>/s);
  assert.match(h, /<blockquote class="hh-quote">/);
  assert.match(h, /<ul class="hh-chips">/);
});

test('FAQ H3s under a questions H2 become <details>', () => {
  const h = renderBlocks([
    { t: 'h', level: 2, text: 'Questions about knee pain' },
    { t: 'h', level: 3, text: 'Is walking good?' },
    { t: 'p', text: 'Usually, yes.' },
    { t: 'h', level: 2, text: 'Next' },
  ]);
  assert.match(h, /<details class="hh-faq"><summary>Is walking good\?<\/summary><div><p>Usually, yes.<\/p><\/div><\/details>\n<h2>Next<\/h2>/);
});

test('FACT slots render as plain text and are reported', () => {
  const facts = new Set();
  const h = renderBlocks([{ t: 'p', text: 'See [[FACT:rating|4.9★]] now.' }], { facts });
  assert.equal(h, '<p>See 4.9★ now.</p>');
  assert.deepEqual([...facts], ['rating']);
});

test('links: site-relative, legacy /blog/ and old branch URLs skip redirects, uploads mapped back', () => {
  assert.equal(fixHref('https://hhphysio.com/blog/physiotherapy/osteoarthritis/stages-of-osteoarthritis/'), '/stages-of-osteoarthritis/');
  assert.equal(fixHref('https://hhphysio.com/blog/'), '/blog/');
  assert.equal(fixHref('https://hhphysio.com/blog/page/2/'), '/blog/page/2/');
  assert.equal(fixHref('/physiotherapy-clinic-in-bangalore/physiotherapy-clinic-in-jayanagar-bangalore/'), '/bangalore/best-physiotherapy-clinic-in-jayanagar-bangalore/');
  assert.equal(fixHref('/u/2021/06/a.webp'), '/wp-content/uploads/2021/06/a.webp');
  assert.equal(fixHref('https://www.cdc.gov/x'), 'https://www.cdc.gov/x');
});

test('video becomes a click-to-load poster', () => {
  assert.match(renderBlocks([{ t: 'video', src: 'https://www.youtube.com/watch?v=abcdefghijk' }]), /class="hh-yt" data-id="abcdefghijk"/);
});

test('plan: Yoast title only where the copy changed it; copy pages forced', () => {
  const plan = planPush();
  const pm = plan.find((p) => p.path === '/services/pain-management/');
  assert.ok(pm.force && pm.h1 && !pm.yoastTitle && pm.yoastDesc);
  const wad = plan.find((p) => p.path === '/world-arthritis-day-2021-arthritis-causes-prevention-treatment/');
  assert.equal(wad.yoastTitle, 'World Arthritis Day: Arthritis – Causes, Prevention & Treatment');
  assert.ok(!plan.some((p) => p.path.startsWith('/category/')));
  const home = plan.find((p) => p.path === '/');
  assert.ok(home && home.html === null && home.yoastTitle === 'Physiotherapy Clinic in Bangalore | Healing Hands Physio', 'homepage: Yoast fields only');
  assert.ok(!plan.some((p) => /\[\[FACT|\]\(http/.test(p.html || '')), 'no raw markdown left');
});

test('removed booking-plugin code becomes the Book Appointment link (as on live)', () => {
  assert.equal(renderBlocks([{ t: 'p', text: '[CP_APP_HOUR_BOOKING id="5"]' }]), '<p><a class="hh-btn" href="/book-appointment/">Book Appointment</a></p>');
});
