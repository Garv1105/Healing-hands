/**
 * Our Team: cinematic scroll track (needs gsap + ScrollTrigger, enqueued on the front page only).
 *
 * - Pins #specialists and scrubs the card track on X with the vertical scroll (pin + scrub).
 * - Centre focus without layout thrash: card centres are measured once per ScrollTrigger refresh
 *   (offsetLeft/offsetWidth, i.e. untransformed layout). On scroll we only do arithmetic on the cached
 *   numbers and toggle `.is-active` when the nearest card changes; CSS transitions do the easing.
 * - Desktop + motion allowed only (gsap.matchMedia). Otherwise nothing runs: native swipe list, all full colour.
 */
(() => {
  const section = document.querySelector('[data-team-cine]');
  if (!section || !window.gsap || !window.ScrollTrigger) return;
  gsap.registerPlugin(ScrollTrigger);

  const track = section.querySelector('[data-team-track]');
  const cards = [...track.querySelectorAll('[data-doc]')];
  const bar = section.querySelector('[data-team-progress]');

  gsap.matchMedia().add('(min-width: 768px) and (prefers-reduced-motion: no-preference)', () => {
    section.classList.add('hh-cine');

    let centres = [];  // each card's centre, in track coordinates (cached)
    let distance = 0;  // how far the track travels
    let active = -1;

    const measure = () => {
      const vw = window.innerWidth;
      // pad both ends so the first and last cards can sit dead centre
      const pad = Math.max(0, vw / 2 - cards[0].offsetWidth / 2);
      track.style.paddingLeft = track.style.paddingRight = `${pad}px`;
      centres = cards.map((c) => c.offsetLeft + c.offsetWidth / 2);
      distance = Math.max(0, track.scrollWidth - vw);
    };

    const setActive = (progress) => {
      // viewport centre expressed in track coordinates at this progress
      const target = progress * distance + window.innerWidth / 2;
      let best = 0, bestD = Infinity;
      for (let i = 0; i < centres.length; i++) {
        const d = Math.abs(centres[i] - target);
        if (d < bestD) { bestD = d; best = i; }
      }
      if (best === active) return; // DOM touched only when the focused card changes
      if (active > -1) cards[active].classList.remove('is-active');
      cards[best].classList.add('is-active');
      active = best;
    };

    const tween = gsap.to(track, {
      x: () => -distance,
      ease: 'none',
      scrollTrigger: {
        trigger: section,
        start: 'top top',
        end: () => `+=${distance}`,
        pin: true,
        scrub: 1,               // ~1s catch-up keeps it cinematic rather than twitchy
        invalidateOnRefresh: true,
        onRefreshInit: measure, // re-measure on resize/refresh, before start/end are computed
        onUpdate: (self) => {
          setActive(self.progress);
          if (bar) bar.style.transform = `scaleX(${self.progress})`;
        },
      },
    });

    measure();
    ScrollTrigger.refresh();
    setActive(tween.scrollTrigger.progress);

    // cleanup when the media query stops matching (e.g. resize to mobile)
    return () => {
      section.classList.remove('hh-cine');
      cards.forEach((c) => c.classList.remove('is-active'));
      track.style.paddingLeft = track.style.paddingRight = '';
      if (bar) bar.style.transform = '';
    };
  });
})();
