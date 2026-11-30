// Healing Hands theme: small progressive enhancements. Everything works without JS.

// Header (header.php, copied from the draft Navbar): progress bar, compact glass pill after 36px, mega menus, drawer.
const bar = document.getElementById("scroll-progress-bar");
const navBar = document.querySelector("[data-nav-bar]");
const navSurface = document.querySelector("[data-nav-surface]");
const BAR = { top: "max-w-[1320px] px-5 sm:px-8 lg:px-12 pt-3 sm:pt-4", scrolled: "max-w-[1260px] px-3 sm:px-5 pt-2 sm:pt-2.5" };
const SURF = { top: "bg-[#FBF9F5]/60 backdrop-blur-md border border-white/70 shadow-[inset_0_1px_0_rgba(255,255,255,0.9)] rounded-full px-2 py-2.5", scrolled: "glass-nav-surface rounded-full px-5 sm:px-7 py-2.5 sm:py-3" };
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
  b.addEventListener("click", () => setMenu(openMenu === b.dataset.menu ? null : b.dataset.menu));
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

// Support hub (footer.php, from the draft SupportHub): open on desktop, a round button on phones.
const hub = document.getElementById("support-hub");
const hubBtn = document.querySelector("[data-hub-open]");
const setHub = (on) => { hub.hidden = !on; hubBtn.hidden = on; };
setHub(matchMedia("(min-width: 768px)").matches);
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
