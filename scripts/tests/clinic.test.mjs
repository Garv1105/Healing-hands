// Needs the local site running (http://localhost:8080). Plan Task 5.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { parse } from 'node-html-parser';

const raw = async (p) => (await fetch(`http://localhost:8080${p}`)).text();

test('book page keeps the CF7 "Get a Call Back" form; the thank-you redirect runs from main.js without jQuery', async () => {
  const html = await raw('/book-appointment/');
  assert.ok(parse(html).querySelector('form.wpcf7-form.hh-form'));
  assert.doesNotMatch(html, /jquery(\.min)?\.js|wpcf7-redirect\/build\/assets\/frontend-script\.js/);
  const js = await (await fetch(html.match(/src="([^"]*assets\/js\/main\.js[^"]*)"/)[1])).text();
  assert.match(js, /wpcf7mailsent[\s\S]{0,300}redirect_url/);
});

for (const [slug, town] of [['jp-nagar', 'Sarakki'], ['jayanagar', '7th B Main'], ['btm-layout', 'BTM 2nd Stage']]) {
  test(`branch page ${slug} shows its own address and the clinic phone`, async () => {
    const doc = parse(await raw(`/bangalore/best-physiotherapy-clinic-in-${slug}-bangalore/`));
    assert.match(doc.querySelector('address').textContent, new RegExp(town));
    assert.ok(doc.querySelector('a[href="tel:+918884447808"]'));
  });
}

test('FAQ page: at least 20 accordion questions and a search box', async () => {
  const doc = parse(await raw('/faq-page/'));
  assert.ok(doc.querySelectorAll('[data-faq-list] details.hh-faq').length >= 20);
  assert.ok(doc.querySelector('input[data-faq-search]'));
});

test('team page lists the roster names word for word', async () => {
  const text = parse(await raw('/our-team/')).textContent;
  for (const n of ['Dr Vinayak Jyoti', 'Dr Sreelakshmi Subash', 'Dr Anindya Deb', 'Dr Mitali Baruah', 'Dr Jane Caryn Lobo', 'Dr KARTHIK VASAN', 'Dr Baijnath Agrawal']) assert.ok(text.includes(n), n);
});
