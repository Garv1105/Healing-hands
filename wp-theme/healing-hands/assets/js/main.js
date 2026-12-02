// Healing Hands theme: small progressive enhancements. Everything works without JS.

// Header (header.php, copied from the draft Navbar): progress bar, compact glass pill after 36px, mega menus, drawer.
const bar = document.getElementById("scroll-progress-bar");
const navBar = document.querySelector("[data-nav-bar]");
const navSurface = document.querySelector("[data-nav-surface]");
const BAR = { top: "max-w-[1320px] px-5 sm:px-8 lg:px-12 pt-3 sm:pt-4", scrolled: "max-w-[1260px] px-3 sm:px-5 pt-2 sm:pt-2.5" };
const SURF = { top: "bg-[#FBF9F5]/80 backdrop-blur-md border border-white/70 shadow-[inset_0_1px_0_rgba(255,255,255,0.9)] rounded-full px-2 py-2.5", scrolled: "glass-nav-surface rounded-full px-5 sm:px-7 py-2.5 sm:py-3" };
let scrolled = null;
const onScroll = () => {
  const el = document.documentElement;
  const max = el.scrollHeight - el.clientHeight;
  bar.style.transform = `scaleX(${max > 0 ? el.scrollTop / max : 0})`;
  const s = scrollY > 36;
  if (s === scrolled) return;
  scrolled = s;
  const swap = (node, map) => { node.classList.remove(...map[s ? "top" : "scrolled"].split(" ")); node.classList.add(...map[s ? "scrolled" : "top"].split(" ")); };
  swap(navBar, BAR); swap(navSurface, SURF);
};
addEventListener("scroll", onScroll, { passive: true });
onScroll();

let openMenu = null, closeTimer;
const setMenu = (id) => {
  openMenu = id;
  document.querySelectorAll("[data-menu]").forEach((b) => b.setAttribute("aria-expanded", b.dataset.menu === id));
  document.querySelectorAll("[data-panel]").forEach((p) => p.classList.toggle("is-open", p.dataset.panel === id));
};
document.querySelectorAll("[data-menu]").forEach((b) => {
  b.addEventListener("pointerenter", (e) => { if (e.pointerType === "mouse") { clearTimeout(closeTimer); setMenu(b.dataset.menu); } });
  // A mouse has already opened it on hover, so the click that follows must not close it again (it would flash shut).
  b.addEventListener("click", (e) => setMenu(openMenu === b.dataset.menu && e.pointerType !== "mouse" ? null : b.dataset.menu));
});
document.querySelector("[data-menu-off]")?.addEventListener("pointerenter", () => setMenu(null));
navBar.addEventListener("pointerleave", (e) => { if (e.pointerType === "mouse") closeTimer = setTimeout(() => setMenu(null), 160); });
navBar.addEventListener("pointerenter", () => clearTimeout(closeTimer));
addEventListener("pointerdown", (e) => { if (openMenu && !navBar.contains(e.target)) setMenu(null); });
const drawerBtn = document.querySelector("[data-drawer-btn]");
const drawer = document.getElementById("mobile-navigation-drawer");
const setDrawer = (on) => { drawer.hidden = !on; drawerBtn.setAttribute("aria-expanded", on); drawerBtn.setAttribute("aria-label", on ? "Close navigation menu" : "Open navigation menu"); };
drawerBtn.addEventListener("click", () => setDrawer(drawer.hidden));
addEventListener("keydown", (e) => {
  if (e.key !== "Escape") return;
  if (openMenu) { document.getElementById("menu-btn-" + openMenu)?.focus(); setMenu(null); }
  setDrawer(false);
});

// Support hub (footer.php): closed by default (the round button). Owner's request (2 Dec 2026): on the homepage it opens
// when the page loads at the top, closes by itself on the first scroll, and after that opens only when clicked.
const hub = document.getElementById("support-hub");
const hubBtn = document.querySelector("[data-hub-open]");
// Opening and closing fade and slide (card ↔ round button) instead of switching at once; instant with reduced motion.
const hubCalm = matchMedia("(prefers-reduced-motion: reduce)").matches;
const hubOut = [{ opacity: 1, transform: "none" }, { opacity: 0, transform: "translateY(14px) scale(.96)" }];
hub.style.transformOrigin = "bottom right";
const setHub = (on, animate = true) => {
  if (on === !hub.hidden) return;
  const show = on ? hub : hubBtn, hide = on ? hubBtn : hub;
  [hub, hubBtn].forEach((el) => el.getAnimations().forEach((a) => a.cancel()));
  if (!animate || hubCalm) { hide.hidden = true; show.hidden = false; return; }
  hide.animate(hubOut, { duration: 320, easing: "cubic-bezier(.4,0,.2,1)" }).finished.then(() => {
    hide.hidden = true;
    show.hidden = false;
    show.animate([...hubOut].reverse(), { duration: 380, easing: "cubic-bezier(.22,1,.36,1)" });
  }, () => {});
};
const hubIntro = document.body.classList.contains("home") && scrollY < 80;
setHub(hubIntro, false);
if (hubIntro) {
  const closeOnScroll = () => { if (scrollY > 80) { setHub(false); removeEventListener("scroll", closeOnScroll); } };
  addEventListener("scroll", closeOnScroll, { passive: true });
  hubBtn.addEventListener("click", () => removeEventListener("scroll", closeOnScroll), { once: true }); // opened by hand: stays open
}
hubBtn.addEventListener("click", () => setHub(true));
document.querySelector("[data-hub-close]").addEventListener("click", () => setHub(false));

// Fade-ups (.hh-reveal) and self-drawing dividers (.hh-draw): mark .is-in once visible.
const io = new IntersectionObserver((entries) => entries.forEach((e) => {
  if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
}), { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });
document.querySelectorAll('.hh-reveal, .hh-draw').forEach((el) => io.observe(el));

// YouTube: swap the thumbnail for the player only when clicked.
document.querySelectorAll('[data-youtube]').forEach((btn) => btn.addEventListener('click', () => {
  const f = document.createElement('iframe');
  f.src = `https://www.youtube-nocookie.com/embed/${btn.dataset.youtube}?autoplay=1`;
  f.title = btn.getAttribute('aria-label');
  f.allow = 'autoplay; encrypted-media; picture-in-picture';
  f.allowFullscreen = true;
  f.className = 'w-full aspect-video rounded-2xl';
  btn.replaceWith(f);
}));

// Carousel arrows: [data-scroll="#list"] [data-dir="1|-1"].
document.querySelectorAll('[data-scroll]').forEach((btn) => btn.addEventListener('click', () => {
  const list = document.querySelector(btn.dataset.scroll);
  list.scrollBy({ left: btn.dataset.dir * list.clientWidth * 0.8, behavior: 'smooth' });
}));

// Testimonials: arrows (and swipe) move one full slide, wrapping at both ends; the counter follows.
document.querySelectorAll('[data-slide]').forEach((btn) => btn.addEventListener('click', () => {
  const list = document.querySelector(btn.dataset.slide);
  const n = list.children.length;
  const to = (Math.round(list.scrollLeft / list.clientWidth) + Number(btn.dataset.dir) + n) % n;
  list.scrollTo({ left: to * list.clientWidth, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
}));
document.querySelectorAll('[data-slide-count]').forEach((count) => {
  const list = document.getElementById('hh-quotes');
  list.addEventListener('scroll', () => { count.textContent = `${Math.round(list.scrollLeft / list.clientWidth) + 1} / ${list.children.length}`; }, { passive: true });
});

// Tabs: [data-tabs] containing [role=tab] buttons and [role=tabpanel] panels.
document.querySelectorAll('[data-tabs]').forEach((root) => {
  const tabs = [...root.querySelectorAll('[role=tab]')];
  const select = (tab) => {
    tabs.forEach((t) => {
      const on = t === tab;
      t.setAttribute('aria-selected', on);
      t.tabIndex = on ? 0 : -1;
      document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
      document.querySelectorAll(`[data-tab="${t.id}"]`).forEach((el) => el.classList.toggle('is-active', on));
    });
  };
  tabs.forEach((tab, i) => {
    tab.addEventListener('click', () => select(tab));
    tab.addEventListener('keydown', (e) => {
      const step = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key];
      if (!step) return;
      e.preventDefault();
      const next = tabs[(i + step + tabs.length) % tabs.length];
      select(next);
      next.focus();
    });
  });
});

// Body-map hotspots ([data-tab="tab-id"]) act like their pill tab.
document.addEventListener('click', (e) => {
  const spot = e.target.closest('[data-tab]');
  if (spot) document.getElementById(spot.dataset.tab)?.click();
});

// Scroll story ([data-story]): highlights the step being read, crossfades the sticky photo,
// advances the progress ring and fills the vertical line as you scroll.
const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
document.querySelectorAll('[data-story]').forEach((root) => {
  const steps = [...root.querySelectorAll('[data-story-step]')];
  const imgs = [...root.querySelectorAll('[data-story-img]')];
  const pills = [...root.querySelectorAll('[data-story-go]')];
  const ring = root.querySelector('[data-story-ring]');
  const num = root.querySelector('[data-story-num]');
  const caption = root.querySelector('[data-story-caption]');
  const line = root.querySelector('[data-story-line]');
  const list = line.parentElement.parentElement;
  const C = 289; // ring circumference (r=46)

  const set = (i) => {
    steps.forEach((s, k) => s.classList.toggle('is-active', k === i));
    imgs.forEach((img, k) => {
      img.classList.toggle('opacity-0', k !== i); img.classList.toggle('scale-[1.04]', k !== i);
      img.classList.toggle('opacity-100', k === i); img.classList.toggle('scale-100', k === i);
    });
    pills.forEach((p, k) => {
      ['bg-forest-rich', 'text-canvas-ivory', 'shadow-sm'].forEach((c) => p.classList.toggle(c, k === i));
      ['text-text-muted', 'hover:text-text-ink'].forEach((c) => p.classList.toggle(c, k !== i));
    });
    ring.style.strokeDashoffset = C * (1 - (i + 1) / steps.length);
    num.textContent = `0${i + 1}`;
    caption.textContent = steps[i].dataset.title;
  };

  const io = new IntersectionObserver((entries) => entries.forEach((e) => {
    if (e.isIntersecting) set(+e.target.dataset.storyStep);
  }), { rootMargin: '-35% 0px -45% 0px' });
  steps.forEach((s) => io.observe(s));
  pills.forEach((p, k) => p.addEventListener('click', () => steps[k].scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' })));

  let ticking = false;
  const fill = () => {
    const r = list.getBoundingClientRect();
    const p = Math.min(1, Math.max(0, (innerHeight * 0.6 - r.top) / r.height));
    line.style.transform = `scaleY(${p})`;
    ticking = false;
  };
  addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(fill); } }, { passive: true });
  fill();
});

// YouTube loads only when clicked (.hh-yt posters written by scripts/wp-push.mjs).
document.addEventListener('click', (e) => {
  const b = e.target.closest && e.target.closest('.hh-yt');
  if (!b) return;
  const f = document.createElement('iframe');
  f.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(b.dataset.id)}?autoplay=1`;
  f.title = 'Video';
  f.allow = 'autoplay; encrypted-media; picture-in-picture';
  f.allowFullscreen = true;
  f.className = 'w-full aspect-video rounded-2xl';
  b.replaceWith(f);
});

// FAQ page search: filters the accordion items by their question and answer text.
const faqSearch = document.querySelector('[data-faq-search]');
if (faqSearch) {
  const items = [...document.querySelectorAll('[data-faq-list] details.hh-faq')];
  const empty = document.querySelector('[data-faq-empty]');
  faqSearch.addEventListener('input', () => {
    const q = faqSearch.value.trim().toLowerCase();
    let shown = 0;
    for (const d of items) {
      const hit = !q || d.textContent.toLowerCase().includes(q);
      d.hidden = !hit;
      if (hit) shown++;
      if (q && hit) d.open = true;
    }
    if (empty) empty.hidden = shown > 0;
  });
}

// "Your first visit" (template-parts/home/first-visit.php, from the draft ProcessRipple): scroll-scrubbed acts.
// Same timeline as the draft in its own units (0 → 2.5 over two viewports of scroll): photo 2 melts in at 0.4–1.15,
// photo 3 at 1.5–2.25; each act's words light up one by one. Reduced motion / no JS: acts stacked (main.css).
document.querySelectorAll('[data-ripple]').forEach((root) => {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  root.classList.add('is-live');
  const imgs = [...root.querySelectorAll('[data-ripple-img]')];
  const acts = [...root.querySelectorAll('[data-act]')];
  const steps = [...root.querySelectorAll('[data-step]')];
  const fill = root.querySelector('[data-step-fill]');
  const words = acts.map((a) => {
    const p = a.querySelector('[data-split]');
    p.innerHTML = p.textContent.trim().split(/\s+/).map((w) => `<span class="transition-opacity duration-300" style="opacity:.15">${w}</span>`).join(' ');
    return [...p.children];
  });
  const LIGHT = [[0.03, 0.32], [0.4 + 0.41, 0.38], [1.5 + 0.41, 0.38]];
  const clamp = (v) => Math.min(1, Math.max(0, v));
  let ticking = false;
  const draw = () => {
    ticking = false;
    const r = root.getBoundingClientRect();
    const t = clamp(-r.top / (r.height - innerHeight)) * 2.5;
    imgs[1].style.opacity = clamp((t - 0.4) / 0.75);
    imgs[2].style.opacity = clamp((t - 1.5) / 0.75);
    imgs.forEach((img, k) => { img.style.transform = `scale(${1.04 + 0.025 * t})`; });
    const active = t < 0.775 ? 0 : t < 1.875 ? 1 : 2;
    acts.forEach((a, k) => { a.classList.toggle('opacity-0', k !== active); a.classList.toggle('translate-y-9', k > active); a.classList.toggle('-translate-y-9', k < active); });
    steps.forEach((s, k) => s.classList.toggle('is-active', k === active));
    fill.style.transform = `scaleX(${clamp(t / 2.25)})`;
    words.forEach((ws, k) => ws.forEach((w, i) => { w.style.opacity = t >= LIGHT[k][0] + (LIGHT[k][1] * i) / ws.length ? 1 : 0.15; }));
    root.hhT = t;
    root.hhMelt?.(t); // desktop WebGL melt (src/3d/melt.js), once loaded
  };
  addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(draw); } }, { passive: true });
  draw();
});

// Hero parallax ([data-parallax="px"]): the draft's restrained 3-layer drift, desktop only, motion allowed.
const para = [...document.querySelectorAll('[data-parallax]')];
if (para.length && matchMedia('(min-width: 768px) and (prefers-reduced-motion: no-preference)').matches) {
  const hero = para[0].closest('section');
  let pt = false;
  const move = () => {
    pt = false;
    const p = Math.min(1, Math.max(0, -hero.getBoundingClientRect().top / hero.offsetHeight));
    para.forEach((el) => { el.style.translate = `0 ${p * el.dataset.parallax}px`; });
  };
  addEventListener('scroll', () => { if (!pt) { pt = true; requestAnimationFrame(move); } }, { passive: true });
}

// Symptom explorer (home/symptoms.php, from the draft SymptomExplorer): picking a condition shows its region's panel,
// presses its chip and shows its card. Region buttons pick the region's main condition. window.hhPick is for the 3D map.
document.querySelectorAll('[data-sx]').forEach((root) => {
  const regionOf = {};
  root.querySelectorAll('[data-region-panel]').forEach((p) => p.querySelectorAll('[data-pick]').forEach((b) => { regionOf[b.dataset.pick] = p.dataset.regionPanel; }));
  const pick = (id) => {
    const region = regionOf[id];
    if (!region) return;
    root.querySelectorAll('[data-region-panel]').forEach((p) => { p.hidden = p.dataset.regionPanel !== region; });
    root.querySelectorAll('[data-region-btn]').forEach((b) => b.setAttribute('aria-selected', b.dataset.regionBtn === region));
    root.querySelectorAll('[data-region-panel] [data-pick]').forEach((b) => b.setAttribute('aria-pressed', b.dataset.pick === id));
    root.querySelectorAll('[data-cond-card]').forEach((c) => { c.hidden = c.dataset.condCard !== id; });
    root.dispatchEvent(new CustomEvent('hh:pick', { detail: id }));
  };
  root.addEventListener('click', (e) => { const b = e.target.closest('[data-pick]'); if (b) pick(b.dataset.pick); });
  window.hhPick = pick;
});

// Therapy stack (home/therapies.php, from the draft TherapyStack): while the next sticky card travels from this card's
// bottom edge up to its own sticky spot (96px), this card scales back and its frosted shade fades in.
document.querySelectorAll('[data-stack]').forEach((root) => {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const cards = [...root.querySelectorAll('[data-stack-card]')];
  let ticking = false;
  const draw = () => {
    ticking = false;
    const desktop = innerWidth >= 768;
    cards.forEach((card, i) => {
      const next = cards[i + 1];
      if (!next) return;
      const start = 96 + card.offsetHeight, top = next.getBoundingClientRect().top;
      const p = Math.min(1, Math.max(0, (start - top) / (start - 96)));
      card.style.transform = `scale(${1 - p * (desktop ? 0.1 : 0.05)})`;
      card.querySelector('[data-stack-shade]').style.opacity = p * (desktop ? 1 : 0.7);
    });
  };
  addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(draw); } }, { passive: true });
  draw();
});

// Services bento (home/services.php, from the draft SpecializedServices): the hovered/focused card is active
// (data-on); Orthopaedic when the pointer leaves. The cursor position feeds the .hh-spot light (--mx/--my).
document.querySelectorAll('[data-bento]').forEach((root) => {
  const cards = [...root.querySelectorAll('[data-bento-card]')];
  const set = (c) => cards.forEach((x) => x.toggleAttribute('data-on', x === c));
  cards.forEach((c) => {
    c.addEventListener('pointerenter', () => set(c));
    c.addEventListener('focus', () => set(c));
    c.addEventListener('pointermove', (e) => { const r = c.getBoundingClientRect(); c.style.setProperty('--mx', `${e.clientX - r.left}px`); c.style.setProperty('--my', `${e.clientY - r.top}px`); });
  });
  root.addEventListener('pointerleave', () => set(cards[0]));
});

// Testimonials (home/team.php, from the draft Testimonials): one sliding row; the centre card is active, its two
// neighbours show at 0.9 / 65%. Quotes clamp to 4 lines with "Read full review" where text is actually cut off.
document.querySelectorAll('[data-testi]').forEach((root) => {
  const cards = [...root.querySelectorAll('[data-testi-card]')];
  const dots = [...root.querySelectorAll('[data-testi-dot]')];
  const n = cards.length;
  let active = 1, open = false;
  const lines4 = (c) => Math.round((parseFloat(getComputedStyle(c.querySelector('blockquote')).lineHeight) || 27) * 4);
  const render = () => {
    cards.forEach((c, i) => {
      let d = i - active;
      if (d > n / 2) d -= n;
      if (d <= -n / 2) d += n;
      const on = d === 0, near = Math.abs(d) === 1;
      c.style.transform = `translateX(calc(${d} * var(--step))) scale(${on ? 1.05 : 0.9})`;
      c.style.opacity = on ? 1 : near ? 0.65 : 0;
      c.style.zIndex = on ? 20 : near ? 10 : 0;
      c.toggleAttribute('data-on', on);
      c.toggleAttribute('data-near', near);
      c.setAttribute('aria-hidden', !on);
      const wrap = c.querySelector('[data-testi-wrap]'), q = wrap.firstElementChild, more = c.querySelector('[data-testi-more]');
      const full = q.scrollHeight, short = lines4(c), clipped = full > short + 1;
      const isOpen = on && open;
      wrap.style.height = clipped ? `${isOpen ? full : short}px` : '';
      wrap.classList.toggle('is-faded', clipped && !isOpen);
      more.hidden = !(on && clipped);
      more.textContent = isOpen ? 'Show less' : 'Read full review';
      more.setAttribute('aria-expanded', isOpen);
    });
    dots.forEach((b, i) => b.setAttribute('aria-current', i === active));
  };
  const go = (i) => { open = false; active = ((i % n) + n) % n; render(); };
  cards.forEach((c, i) => c.addEventListener('click', (e) => {
    if (e.target.closest('[data-testi-more]')) { open = !open; render(); return; }
    if (c.hasAttribute('data-near')) go(i);
  }));
  root.querySelectorAll('[data-testi-step]').forEach((b) => b.addEventListener('click', () => go(active + +b.dataset.testiStep)));
  dots.forEach((b, i) => b.addEventListener('click', () => go(i)));
  // Swipe (phones have no arrows): a mostly-horizontal move of 40px+ steps one review; vertical scrolling is untouched.
  let sx = 0, sy = 0;
  root.addEventListener('touchstart', (e) => { sx = e.touches[0].clientX; sy = e.touches[0].clientY; }, { passive: true });
  root.addEventListener('touchend', (e) => {
    const dx = e.changedTouches[0].clientX - sx, dy = e.changedTouches[0].clientY - sy;
    if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy) * 1.5) go(active + (dx < 0 ? 1 : -1));
  }, { passive: true });
  render();
  document.fonts?.ready.then(render);
  addEventListener('resize', render);
});

// "On this page" ([data-toc], blocks/body.php): highlight the heading in the reading zone, as the draft's useActiveHeading.
document.querySelectorAll('[data-toc]').forEach((nav) => {
  const links = [...nav.querySelectorAll('a[href^="#"]')];
  const hs = links.map((a) => document.getElementById(decodeURIComponent(a.hash.slice(1)))).filter(Boolean);
  const tocIo = new IntersectionObserver((es) => es.forEach((e) => {
    if (e.isIntersecting) links.forEach((a) => (a.hash.slice(1) === e.target.id ? a.setAttribute('aria-current', 'location') : a.removeAttribute('aria-current')));
  }), { rootMargin: '-20% 0px -70% 0px' });
  hs.forEach((h) => tocIo.observe(h));
});
// service steps band: the joining line draws in when the band arrives
document.querySelectorAll('.hh-band-steps').forEach((el) => io.observe(el));

// Branch map (page/branch.php, the draft's MapOnClick): Google Maps loads only when asked for.
document.addEventListener('click', (e) => {
  const b = e.target.closest && e.target.closest('[data-map]');
  if (!b) return;
  const f = document.createElement('iframe');
  f.src = b.dataset.map; f.title = 'Map'; f.loading = 'lazy'; f.referrerPolicy = 'no-referrer-when-downgrade';
  f.className = 'h-full w-full';
  b.replaceWith(f);
});

// Team filter (page/team.php, the draft's branch chips): show only the chosen branch's people.
document.querySelectorAll('[data-team-filter]').forEach((root) => {
  const chips = [...root.querySelectorAll('button[data-group]')];
  chips.forEach((c) => c.addEventListener('click', () => {
    chips.forEach((x) => x.setAttribute('aria-pressed', x === c));
    root.querySelectorAll('li[data-group]').forEach((li) => { li.hidden = c.dataset.group !== 'All' && !li.dataset.group.split('|').includes(c.dataset.group); });
  }));
});

// Phones and tablets: the 3D body map loads only when tapped ("View in 3D" on the still image), and only on devices
// that can run it smoothly: WebGL2, 4+ cores, 4 GB+ memory where reported, no data saver, no reduced motion.
// Nothing 3D is downloaded before the tap; the map then runs in its "lite" mode (src/3d/map.js).
if (!matchMedia('(min-width: 1024px) and (pointer: fine)').matches) {
  const map = document.querySelector('[data-map-3d]');
  const able = (() => {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches || navigator.connection?.saveData) return false;
    if ((navigator.hardwareConcurrency || 4) < 4 || (navigator.deviceMemory && navigator.deviceMemory < 4)) return false;
    try { return !!document.createElement('canvas').getContext('webgl2'); } catch { return false; }
  })();
  if (map && able) {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'hh-btn hh-btn-primary absolute bottom-4 left-1/2 z-10 -translate-x-1/2 !min-h-11 shadow-lg';
    btn.textContent = 'View in 3D';
    btn.addEventListener('click', () => {
      btn.disabled = true;
      btn.textContent = 'Loading 3D…';
      const base = document.querySelector('script[src*="/assets/js/main.js"]').src;
      import(new URL(`3d/map.js${new URL(base).search}`, base))
        .then((m) => m.default(map, JSON.parse(map.dataset.conditions), map.dataset.start, { lite: true }))
        .then(() => btn.remove())
        .catch((e) => { console.warn('[3D off]', e); btn.textContent = '3D not available on this device'; });
    }, { once: true });
    map.parentElement.append(btn);
  }
}

// Desktop-only 3D (visual match step 5; src/3d/*.js, built by `npm run 3d` into assets/js/3d/). Phones and touch
// screens get the tap-to-load map above. Any WebGL failure leaves the stills in place.
if (matchMedia('(min-width: 1024px) and (pointer: fine)').matches) {
  const base = document.querySelector('script[src*="/assets/js/main.js"]').src;
  const load = (name, ...args) => import(new URL(`3d/${name}.js${new URL(base).search}`, base)).then((m) => m.default(...args)).catch((e) => console.warn('[3D off]', e));
  const near = (el, margin, fn) => { if (!el) return; const io = new IntersectionObserver(([e]) => { if (e.isIntersecting) { io.disconnect(); fn(); } }, { rootMargin: margin }); io.observe(el); };
  addEventListener('load', () => { // never competes with the first paint
    const hero = document.querySelector('[data-hero-3d]')?.closest('section');
    if (hero) (window.requestIdleCallback ? requestIdleCallback(() => load('spine', hero), { timeout: 3000 }) : setTimeout(() => load('spine', hero), 1000));
    const map = document.querySelector('[data-map-3d]');
    near(map, '300px', () => load('map', map, JSON.parse(map.dataset.conditions), map.dataset.start));
    near(document.querySelector('[data-ripple].is-live'), '100%', () => load('melt', document.querySelector('[data-ripple]')));
  });
}

// Hero photo deck (home/hero.php): the front photo slides off to the back of the pile and the next comes forward.
// Pauses off-screen, in a hidden tab, under the pointer, and for visitors who ask for reduced motion.
document.querySelectorAll('[data-deck]').forEach((deck) => {
  const cards = [...deck.querySelectorAll('[data-deck-card]')];
  const n = cards.length;
  let front = 0, seen = true, held = false;
  const render = () => cards.forEach((c, i) => {
    const pos = (i - front + n) % n;
    c.dataset.pos = pos === n - 1 ? 'out' : Math.min(pos, 3);
    c.setAttribute('aria-hidden', pos ? 'true' : 'false');
    const img = c.querySelector('img');
    if (pos < 3 && img.dataset.src) { img.srcset = img.dataset.srcset || ''; img.src = img.dataset.src; delete img.dataset.src; }
  });
  render();
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  new IntersectionObserver(([e]) => { seen = e.isIntersecting; }).observe(deck);
  deck.addEventListener('mouseenter', () => { held = true; });
  deck.addEventListener('mouseleave', () => { held = false; });
  setInterval(() => { if (seen && !held && !document.hidden) { front = (front + 1) % n; render(); } }, 3500);
});

// Light / dark switch (header.php). The choice is remembered; the <head> script applies it before the first paint.
document.querySelectorAll('[data-theme-btn]').forEach((btn) => {
  const sync = () => {
    const dark = document.documentElement.classList.contains('dark');
    btn.setAttribute('aria-pressed', dark);
    btn.setAttribute('aria-label', dark ? 'Switch to light theme' : 'Switch to dark theme');
  };
  sync();
  btn.addEventListener('click', () => {
    const dark = document.documentElement.classList.toggle('dark');
    try { localStorage.setItem('hh-theme', dark ? 'dark' : 'light'); } catch { /* storage blocked: just not remembered */ }
    sync();
  });
});

// Hero intent chips (hero.php [data-intents]): each chip shows its own line and second button. The first is the no-JS default.
document.querySelectorAll('[data-intents]').forEach((root) => {
  const hero = root.closest('section');
  root.querySelectorAll('[data-intent]').forEach((chip) => chip.addEventListener('click', () => {
    root.querySelectorAll('[data-intent]').forEach((c) => c.setAttribute('aria-pressed', c === chip));
    hero.querySelectorAll('[data-intent-panel]').forEach((p) => { p.hidden = p.dataset.intentPanel !== chip.dataset.intent; });
  }));
});

// Trust row count-up (hero.php [data-count]): 0 → the real figure once, when the row comes into view. The HTML already shows the final figure (no JS, reduced motion, crawlers).
const counts = document.querySelectorAll('[data-count]');
if (counts.length && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const fmt = (v, dec) => v.toLocaleString('en-IN', { minimumFractionDigits: dec, maximumFractionDigits: dec });
  counts.forEach((el) => { const dec = (el.dataset.count.split('.')[1] || '').length; el.textContent = fmt(0, dec); });
  const run = (el) => {
    const end = +el.dataset.count, dec = (el.dataset.count.split('.')[1] || '').length, t0 = performance.now(), dur = 1800;
    const tick = (t) => {
      const k = Math.min(1, (t - t0) / dur), e = 1 - Math.pow(1 - k, 3);
      el.textContent = fmt(k < 1 ? (dec ? Math.round(end * e * 10 ** dec) / 10 ** dec : Math.round(end * e)) : end, dec);
      if (k < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };
  const cio = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) { run(e.target); cio.unobserve(e.target); } }), { threshold: 0.6 });
  counts.forEach((el) => cio.observe(el));
}

// Blog search (archive.php [data-post-search]): instant, client-side, over the inline post index. Title words count most,
// then categories, then the summary; every typed word must match somewhere. Empty box = the normal listing.
const postForm = document.querySelector('[data-post-search]');
if (postForm) {
  const index = JSON.parse(document.getElementById('hh-post-index').textContent);
  const box = postForm.querySelector('input[type=search]'), status = postForm.querySelector('[data-post-search-status]');
  const results = document.querySelector('[data-post-results]'), list = document.querySelector('[data-archive-list]');
  const norm = (t) => t.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
  const docs = index.map((p) => ({ ...p, T: norm(p.t), C: norm(p.c), D: norm(p.d) }));
  const esc = (t) => t.replace(/[&<>"]/g, (ch) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[ch]));
  let timer;
  const run = () => {
    const words = norm(box.value).split(/[^a-z0-9]+/).filter((w) => w.length > 1);
    if (!words.length) { results.hidden = true; list.hidden = false; status.textContent = ''; return; }
    const hits = docs.map((p) => {
      let score = 0;
      for (const w of words) {
        const s = (p.T.includes(w) ? 5 : 0) + (p.C.includes(w) ? 3 : 0) + (p.D.includes(w) ? 1 : 0);
        if (!s) return null;
        score += s;
      }
      return [score, p];
    }).filter(Boolean).sort((a, b) => b[0] - a[0]).map(([, p]) => p);
    results.querySelector('ul').innerHTML = hits.slice(0, 30).map((p) => `<li><a href="${esc(p.u)}" class="hh-card hh-card-link flex h-full flex-col gap-2 p-6">${p.c ? `<span class="hh-eyebrow">${esc(p.c)}</span>` : ''}<span class="font-serif text-[21px] leading-snug hh-ink">${esc(p.t)}</span><span class="line-clamp-3 text-[14.5px] leading-relaxed hh-muted">${esc(p.d)}</span></a></li>`).join('');
    results.hidden = false; list.hidden = true;
    status.textContent = hits.length ? `${hits.length} post${hits.length > 1 ? 's' : ''} match “${box.value.trim()}”` : `No posts match “${box.value.trim()}”. Try another word, like “knee” or “posture”.`;
  };
  box.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(run, 120); });
  postForm.addEventListener('submit', (e) => { e.preventDefault(); run(); });
  if (box.value) run();
}

// Testimonials page: hide the screen-edge arrows (hh-qarrow, fixed from 768px) once the reviews are out of view.
const quotes = document.getElementById('hh-quotes');
if (quotes && document.querySelector('.hh-qarrow')) {
  new IntersectionObserver(([e]) => document.body.classList.toggle('hh-q-off', !e.isIntersecting)).observe(quotes);
}

// Contact Form 7 thank-you redirect (replaces the Redirection for CF7 plugin's jQuery script, dequeued in functions.php).
// The plugin's server side still puts the form's redirect action in the reply; this follows it, with its optional delay.
document.addEventListener('wpcf7mailsent', (e) => {
  const actions = e.detail?.apiResponse?.redirect;
  if (!actions) return;
  for (const a of Object.values(actions)) {
    if (!a?.redirect_url) continue;
    setTimeout(() => { if (a.type === 'new_tab') open(a.redirect_url); else location.href = a.redirect_url; }, 1000 * (a.delay || 0));
  }
});
