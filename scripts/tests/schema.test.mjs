// Needs the local site running (http://localhost:8080). Plan Task 9.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { parse } from 'node-html-parser';

const nodes = async (path) => {
  const doc = parse(await (await fetch(`http://localhost:8080${path}`)).text());
  const html = doc.toString();
  const graph = doc.querySelectorAll('script[type="application/ld+json"]').flatMap((s) => { const j = JSON.parse(s.textContent); return j['@graph'] || [j]; });
  return { html, graph };
};

test('homepage: 3 valid MedicalClinic nodes linked to the Organization, no Kivihealth', async () => {
  const { html, graph } = await nodes('/');
  const clinics = graph.filter((n) => n['@type'] === 'MedicalClinic');
  assert.equal(clinics.length, 3);
  for (const c of clinics) {
    assert.equal(c.foundingDate, '2017');
    assert.match(c.parentOrganization['@id'], /\/#organization$/);
    assert.equal(c.address.addressLocality, 'Bengaluru');
  }
  assert.ok(!/kivihealth/i.test(html));
});

for (const [slug, zip] of [['jp-nagar', '560078'], ['jayanagar', '560011'], ['btm-layout', '560076']]) {
  test(`${slug} branch page describes its own clinic`, async () => {
    const { graph } = await nodes(`/bangalore/best-physiotherapy-clinic-in-${slug}-bangalore/`);
    const clinics = graph.filter((n) => n['@type'] === 'MedicalClinic');
    assert.equal(clinics.length, 1);
    assert.equal(clinics[0].address.postalCode, zip);
    assert.ok(clinics[0].mainEntityOfPage);
  });
}

test('Organization carries phone and founding year on every page', async () => {
  const { graph } = await nodes('/heat-or-ice/');
  const org = graph.find((n) => n['@type'] === 'Organization');
  assert.equal(org.foundingDate, '2017');
  assert.equal(org.telephone, '+91-888-444-7808');
});
