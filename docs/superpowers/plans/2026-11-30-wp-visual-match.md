# WP theme visual match: implementation plan

**Goal:** make the WordPress theme at http://localhost:8080 look exactly like the approved React draft (design/ai-studio, :3000).
**Owner's choice (30 Nov, option b):** 3D pieces (hero spine, 3D symptom map, ProcessRipple) on desktop only, behind `(min-width:1024px) and (pointer:fine)`. Phones get the same layout with still images.
**Rules:** CLAUDE.md applies. Live site untouched. One commit per step. The local site renders after every commit. Tests run at the end only (owner's preference).

## Steps
0. **Setup.**
   - Draft: `cd design/ai-studio && npx vite --port=3000 --strictPort --host=0.0.0.0`
   - WP: `.local\start.cmd`
1. **CSS on Tailwind v4 with the draft's own tokens.**
   - Root devDependency `@tailwindcss/cli@4.3.5` (the draft runs tailwindcss 4.3.5).
   - New input `wp-theme/healing-hands/src/draft.css`: the draft's `src/index.css` (tokens + custom classes, light only, `.dark` rules dropped), plus `@source "../**/*.php"` and `../assets/js/*.js`.
   - Old v3 token names still used by templates are re-declared in `@theme` until each template is ported.
   - Port the hh-prose content contract and CF7 state styles from `src/main.css`.
   - `npm run build` outputs `assets/css/main.css`.
2. **Visual-diff harness** `scripts/compare-visual.mjs` (global puppeteer):
   - shoots :3000 and :8080 at the same path, 1280 and 390 wide, reduced motion, WebGL off
   - writes side-by-side PNGs to `.local/visual/`
3. **Header and footer.** Navbar.tsx and SiteFooter.tsx markup copied verbatim into header.php and footer.php. Keep the WP menu (hh_nav_items + hh_fix_url), both phones and the original logo.
4. **Homepage, section by section.** Copy the JSX classes verbatim into `template-parts/home/*.php`:
   - HeroSection
   - ProcessRipple (static on phones)
   - CarePhases
   - SymptomExplorer (2D poster plus panel)
   - TherapyStack
   - SpecializedServices (ServiceDiagrams SVGs)
   - ClinicLocations
   - TeamAndOutcomes (TeamGrid, FounderProfile, testimonial stack in vanilla JS)
   - FaqSection
   - BookingSection (CF7 form inside)

   Reveal animations become one IntersectionObserver in main.js. Compare after each section.
5. **3D, desktop only.** A vanilla three.js module, lazy-loaded on idle or first interaction: hero spine (public/spine*.glb, HDR 512) and the symptom map. Phones keep still posters. Re-run Lighthouse; mobile must stay 90+.
6. **Inner pages.** Port templates-care.tsx, templates-clinic.tsx, templates-read.tsx and shared.tsx (Crumbs, Actions, VisitCard, Toc, SiblingRail, PostGrid, PatientReviews) into `template-parts/page/*` and `blocks/*`.
7. **End checks.**
   - `node --test scripts/tests/*.test.mjs`
   - `node scripts/check-local.mjs`
   - visual diff
   - Lighthouse
   - diary entry

Progress is tracked in RESUME.md under "Visual match progress".
