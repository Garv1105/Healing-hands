// Renders the draft's parsed page blocks (design/ai-studio/public/content/<slug>.json, built by build-site.mjs) to the
// HTML that goes into WordPress post_content, and builds the push plan (plan Task 3; HTML contract in
// docs/superpowers/plans/2026-11-30-wp-theme-port.md). No network, no WordPress: wp-push.mjs does the writing.
import { readFileSync, readdirSync, existsSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = join(dirname(fileURLToPath(import.meta.url)), '..');
const CONTENT = join(root, 'design', 'ai-studio', 'public', 'content');
const esc = (s) => String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

/** Site link → site-relative, skipping redirect hops (same rules as hh_fix_url() and the live 301s). */
export function fixHref(url) {
  let u = url.replace(/^https?:\/\/(www\.)?hhphysio\.com/, '');
  if (u.startsWith('/u/')) u = '/wp-content/uploads/' + u.slice(3);
  u = u.replace(/\/physiotherapy-clinic-in-bangalore\/physiotherapy-clinic-in-([a-z-]+)-bangalore\/?/, '/bangalore/best-physiotherapy-clinic-in-$1-bangalore/');
  u = u.replace(/\/bangalore\/physiotherapy-clinic-in-([a-z-]+)-bangalore\/?/, '/bangalore/best-physiotherapy-clinic-in-$1-bangalore/');
  u = u.replace(/^\/services\/physiotherapy-at-home\/?(?=$|[?#])/, '/services/physiotherapy-at-home-near-you-bangalore/');
  u = u.replace(/\/services\/musculoskeletal-orthopa?edic-physiotherapy\/?/, '/services/orthopedic-physiotherapy-bangalore/');
  return u.replace(/^\/blog\/(?!page\/)(?:[^/?#]+\/)+([^/?#]+)\/?(?=$|[?#])/, '/$1/');
}

/** Inline markdown → HTML: [text](url), **bold**, [[FACT:key|neutral wording]] (plain text; key reported). */
export function inline(text, facts = new Set()) {
  return text.split(/(\[\[FACT:[^\]]+\]\]|\[[^\]]+\]\([^)]+\)|\*\*[^*]+\*\*)/g).map((part) => {
    const f = part.match(/^\[\[FACT:([^|\]]+)\|([^\]]*)\]\]$/);
    if (f) { facts.add(f[1]); return esc(f[2]); }
    const l = part.match(/^\[([^\]]+)\]\(([^)]+)\)$/);
    if (l) {
      const href = fixHref(l[2]);
      const ext = /^https?:/.test(href) ? ' target="_blank" rel="noopener"' : '';
      return `<a href="${esc(href)}"${ext}>${esc(l[1])}</a>`;
    }
    const b = part.match(/^\*\*([^*]+)\*\*$/);
    return b ? `<strong>${inline(b[1], facts)}</strong>` : esc(part);
  }).join('');
}

const ytId = (src) => (src.match(/(?:youtu\.be\/|v=|embed\/)([\w-]{11})/) || [])[1];

/** Blocks → post_content HTML. opts.facts collects unresolved [[FACT]] keys. */
export function renderBlocks(blocks, opts = {}) {
  const facts = opts.facts || new Set();
  const I = (t) => inline(t, facts);
  const out = [];
  let faq = false; // inside an H2 about questions/FAQ: each H3 + its answer becomes <details>
  let open = null; // open <details> answer parts
  let steps = null; // open <ol class="hh-steps">
  let cards = null; // open <div class="hh-cards"> (consecutive "Lead: text" paragraphs, a card grid as in the draft)
  const closeFaq = () => { if (open) { out.push(`<details class="hh-faq"><summary>${open.q}</summary><div>${open.a.join('')}</div></details>`); open = null; } };
  const closeSteps = () => { if (steps) { out.push(`<ol class="hh-steps">${steps.join('')}</ol>`); steps = null; } };
  const push = (html) => { if (open) open.a.push(html); else out.push(html); };
  const closeCards = () => { if (cards) { const c = cards; cards = null; push(`<div class="hh-cards">${c.join("")}</div>`); } };
  for (const b of blocks) {
    if (!(b.t === 'p' && b.step)) closeSteps();
    if (!(b.t === 'p' && b.lead && !b.step)) closeCards();
    if (b.t === 'h') {
      closeFaq();
      if (b.level === 2) faq = /questions|faq/i.test(b.text);
      if (faq && b.level === 3) { open = { q: I(b.text), a: [] }; continue; }
      out.push(`<h${b.level}>${I(b.text)}</h${b.level}>`);
    } else if (b.t === 'p' && /^\[CP_APP_HOUR_BOOKING[^\]]*\]$/.test(b.text.trim())) {
      // the removed booking plugin's code: same replacement as on live (28 Nov), a link to the booking page
      push('<p><a class="hh-btn" href="/book-appointment/">Book Appointment</a></p>');
    } else if (b.t === 'p' && b.step) {
      (steps ||= []).push(`<li class="hh-step" data-step="${b.step}"><p class="hh-step__lead">${I(b.lead)}</p><p>${I(b.text)}</p></li>`);
    } else if (b.t === 'p' && b.lead) {
      (cards ||= []).push(`<div class="hh-card"><p class="hh-card__lead">${I(b.lead)}</p><p>${I(b.text)}</p></div>`);
    } else if (b.t === 'p' && /^["“]/.test(b.text)) {
      push(`<blockquote class="hh-quote"><p>${I(b.text)}</p></blockquote>`);
    } else if (b.t === 'p') {
      push(`<p>${I(b.text)}</p>`);
    } else if (b.t === 'ul' || b.t === 'ol') {
      const chips = b.t === 'ul' && b.items.length > 10 && b.items.every((x) => x.length <= 40);
      push(`<${b.t}${chips ? ' class="hh-chips"' : ''}>${b.items.map((x) => `<li>${I(x)}</li>`).join('')}</${b.t}>`);
    } else if (b.t === 'img') {
      const img = `<img src="${esc(fixHref(b.src))}" alt="${esc(b.alt)}" loading="lazy" decoding="async">`;
      push(b.caption ? `<figure>${img}<figcaption>${I(b.caption)}</figcaption></figure>` : `<figure>${img}</figure>`);
    } else if (b.t === 'video') {
      const id = ytId(b.src);
      if (id) push(`<button type="button" class="hh-yt" data-id="${id}" aria-label="Play video"><img src="https://i.ytimg.com/vi/${id}/hqdefault.jpg" alt="" loading="lazy"></button>`);
    } else if (b.t === 'rating') {
      push(`<p class="hh-rating">${esc(b.text)}</p>`);
    } else if (b.t === 'person') {
      push(`<figure class="hh-person"><img src="${esc(fixHref(b.img))}" alt="${esc(b.alt)}" loading="lazy" decoding="async"><figcaption><strong>${esc(b.name)}</strong>${b.lines.map((x) => `<span>${I(x)}</span>`).join('')}</figcaption></figure>`);
    }
  }
  closeSteps();
  closeFaq();
  return out.join('\n');
}

const fileOf = (path) => `${path.replace(/^\/|\/$/g, '').replace(/\//g, '__')}.md`;
const header = (raw) => { const md = raw.replace(/\r\n?/g, '\n'); return { title: (md.match(/^# (.*)$/m) || [])[1]?.trim() || '', desc: (md.match(/^- Meta description: (.*)$/m) || [])[1]?.trim() || '' }; };

/**
 * Push plan: one item per WordPress page/post the draft knows (archives excluded).
 * force = a docs/content copy file exists (always written). Other items are only written by push.php when the
 * live content still depends on WPBakery, SiteOrigin or the removed booking plugin.
 */
export function planPush() {
  const items = [];
  for (const f of readdirSync(CONTENT)) {
    const p = JSON.parse(readFileSync(join(CONTENT, f), 'utf8'));
    if (p.type === 'archive' || p.type === 'home') continue;
    const copyFile = join(root, 'docs', 'content', fileOf(p.path));
    const force = existsSync(copyFile);
    const facts = new Set();
    let html = renderBlocks(p.blocks, { facts });
    // build-site lifts a page's first image out as its hero; put it back for pages (posts use the featured image)
    if (p.image && p.type !== 'post') html = `<figure class="hh-hero-img"><img src="${esc(fixHref(p.image.src))}" alt="${esc(p.image.alt)}" decoding="async"></figure>\n${html}`;
    const item = { path: p.path, force, html, facts: [...facts] };
    if (force) {
      const copy = header(readFileSync(copyFile, 'utf8'));
      const origFile = join(root, 'original-site', 'pages', fileOf(p.path));
      const orig = existsSync(origFile) ? header(readFileSync(origFile, 'utf8')) : { title: '', desc: '' };
      item.h1 = p.title;
      if (!existsSync(origFile)) item.create = { title: p.title, parent: p.path.replace(/[^/]+\/$/, '') }; // new page, no live original
      if (copy.title !== orig.title) item.yoastTitle = copy.title;
      if (copy.desc && copy.desc !== '(none)' && copy.desc !== orig.desc) item.yoastDesc = copy.desc;
    }
    items.push(item);
  }
  // the homepage is theme-built: only its Yoast title and meta come from docs/content/home.md (content untouched)
  const homeCopy = join(root, 'docs', 'content', 'home.md');
  if (existsSync(homeCopy)) {
    const copy = header(readFileSync(homeCopy, 'utf8'));
    const orig = header(readFileSync(join(root, 'original-site', 'pages', 'home.md'), 'utf8'));
    items.push({ path: '/', force: true, html: null, facts: [], ...(copy.title !== orig.title && { yoastTitle: copy.title }), ...(copy.desc !== orig.desc && { yoastDesc: copy.desc }) });
  }
  // owner-retired pages (docs/content/retired.json): unpublished, the theme then 301s them (inc/seo.json)
  const retired = JSON.parse(readFileSync(join(root, 'docs', 'content', 'retired.json'), 'utf8'));
  for (const path of Object.keys(retired)) items.push({ path, retire: true, force: true, html: null, facts: [] });
  return items.sort((a, b) => a.path.localeCompare(b.path));
}
