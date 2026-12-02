# RESUME: Healing Hands redesign (paused 2 Dec 2026, end of day)

Read **START HERE** first. Everything below it is the history of earlier rounds (kept for reference; the oldest sections describe the retired :3000 React draft).

## START HERE (2 Dec 2026)

### Where things stand
- The new WordPress theme (`wp-theme/healing-hands/`) is complete on the local copy (http://localhost:8080, start with `.local\start.cmd`) and on the Vercel preview **https://healing-hands-psi.vercel.app** (last deploy = commit `c8774de`).
- **Live hhphysio.com is untouched.** Nothing goes live until the owner says it is launch time.
- Every change is logged in `REDESIGN-DIARY.md` (story entries "2 Dec 2026 (1)–(16)", change-log table, **Part 4 launch checklist, items 1–25**).
- Design system: `DESIGN.md` ("The Calm Clinic") + `.impeccable/`; the Impeccable design hook is on.

### What's left, in this order
1. **Full end-to-end test run** (the owner asked for this next):
   - Start the local site: `.local\start.cmd`.
   - Unit tests: `node --test scripts/tests/*.test.mjs` (36 tests; all passed on 2 Dec).
   - Browser smoke test: `node scripts/smoke-theme.mjs` (local) and `node scripts/smoke-theme.mjs https://healing-hands-psi.vercel.app`. 25 page types × desktop/phone × light/dark plus all interactions; last run 0 issues (2 Dec (9) and (10)).
   - Pages and links on the preview: `node scripts/check-preview.mjs https://healing-hands-psi.vercel.app` (expected 432/437; the 5 failures are pagination pages that exist only on live because live has more posts).
   - Real devices: the owner's phone and laptop: scroll smoothness, "View in 3D" on the phone, Quick Booking card (opens at load, closes smoothly on scroll), homepage review swipe, dark mode, the forms' thank-you redirect.
   - Fix anything that fails, log it, commit, redeploy the preview.
2. **Full SEO end-to-end check:**
   - `node scripts/check-local.mjs` (titles, metas, canonicals, one H1, against the original or the copy files). 393/437 matched on 2 Dec; every difference was backup-vs-live data (diary "2 Dec 2026 (9)"), so re-check that nothing new appears.
   - Use the claude-seo skills (`seo-audit`, `seo-technical`, `seo-schema`, `seo-images`): MedicalClinic schema per branch, sitemap and robots, `llms.txt`, canonicals (including the new `/bodyiq/` page), noindex on the ad landing pages, internal links (hub pages now use short link names; H1s/titles unchanged), image alt text, Core Web Vitals (target: mobile Lighthouse 90+, LCP < 2.5 s, CLS < 0.1).
   - Compare against the earlier audit in `hhphysio.com-audit/` and `docs/content/AUDIT.md`.
3. **Anything left or missed** (bring these to the owner):
   - Dr. Vinayak Jyoti to check the new health lines on `/bodyiq/`.
   - Facts still to confirm in `docs/content/FACTS.md`.
   - 40 "keep" blog posts still waiting for clinician review (⏳ in `docs/content/AUDIT.md`).
   - Preventive Physiotherapy service page (open since 30 Nov).
   - Open owner decisions in the diary, Part 3 (© year, thejointpro.com link, hero image, AdSense, …).
   - Laptop lag: see the analysis below; decide whether more cuts are needed after the real-device check.
4. **Launch to hhphysio.com** (only on the owner's "it's launch time"): follow `REDESIGN-DIARY.md` Part 4, items 1–25, in order. Includes: fresh hPanel backup, theme upload, live content push (write the live mode of `scripts/wp-push.mjs` first), plugin changes, CF7 6.1.7, the 6 upscaled media files (item 25), BodyIQ form + page (21–22), the jQuery/redirect check (24), `.htaccess` redirect, Yoast llms.txt off, security headers, `check-local.mjs --base=https://hhphysio.com`, PageSpeed, Search Console. Never upload the local database.

### Desktop lag analysis (2 Dec, owner's laptop)
- Hardware: Intel i5-1235U, Intel Iris Xe (built-in graphics that shares main memory), 15.7 GB RAM. At the time: 74% RAM used (4 GB free, 1 GB being compressed), Brave with 31 processes using about 3 GB; plugged in, Balanced power plan.
- Measured on that same GPU (headless Chrome, 1920×1080 at 125%, homepage scrolled top to bottom in 12 s, average of 2 runs):
  - as built: idle 5 s → main thread 79 ms, GPU 47 ms; scrolling → main 1.4 s, GPU 1.7 s; 1% slow frames (steady 60 fps);
  - turning off the 3D or the blur changed little (no 3D + no blur: GPU 1.0 s while scrolling, 0% slow frames).
- **Conclusion:** the page itself is not saturating this laptop (it does almost nothing when idle and uses the GPU ~14% of the time while scrolling). The lag the owner sees is most likely the environment: memory pressure plus many Brave tabs/processes competing for the shared-memory GPU, and/or viewing the local site (PHP serves it slowly and uncompressed; the Vercel preview is the fair test).
- **Checks to do on the device:** test the Vercel preview in Brave with only that tab open (and in Edge InPrivate for comparison); confirm `brave://gpu` shows hardware acceleration on; record a DevTools Performance trace while scrolling if it still stutters.
- **If it still lags on the device, the next cuts (in order of likely effect):** the hero spine's glass-like disc material (`transmission` adds an extra render pass each frame) and its 2048 px shadow map (1024 is enough); the restored blurred fade overlays on Therapies/Clinics; the First Visit WebGL "melt".

### Key commands
- Preview pipeline (after committing): `node scripts/preview-snapshot.mjs .local/preview-1201` → `cd .local/preview-1201 && npx vercel deploy --prod --yes` → `node scripts/check-preview.mjs https://healing-hands-psi.vercel.app`. The snapshot takes several minutes and slows the local site while it runs.
- Build: `npm run build` (CSS), `npm run 3d` (3D bundles). Commit the built files.
- Git Bash: prefix node commands that take `/paths` with `MSYS_NO_PATHCONV=1`; files are a mix of CRLF and LF, so scripted edits must keep each file's line endings.
- Photo originals replaced by AI upscales are backed up in `.local/upscale-originals/` (never commit `.local/`).

---

## History: content rewrite on the :3000 draft (29 Nov 2026) and later rounds

## What the user asked for (in order, all approved)
1. Apply the approved patient-journey content plan to the :3000 draft. Spec: `docs/superpowers/specs/2026-11-28-patient-journey-content-design.md` (approach B). **Done.**
2. Use the ChatGPT chat (pasted 29 Nov) as voice input:
   - patient voice, with the four phases plus **Protect** after surgery;
   - condition and treatment names kept explicit;
   - FAQs;
   - no unconfirmed figures;
   - the CTA must not promise a confirmed slot.

   **Applied.**
3. Rewrite the homepage symptom-map text in plain words. **Done.**
4. Audit and edit the content of **every page the SEO audit keeps** (`hhphysio.com-audit/findings/url-verdicts.json`: 99 "keep" plus 39 "keep-improve"), for the clinic's needs and for SEO. **About half done; see the to-do list below.**
5. Use the **Merienda** font for all patient testimonials and reviews. **Done.**
6. On every service, therapy, symptom and blog page, show **only the reviews, testimonials and blog posts related to that page's topic** (for example, back-pain reviews on the back-pain page). **Done** as a data-driven feature; extend the tags if new reviews are added.
7. Run the smoke test at the end of each round. **Last full run: 436/436 pass. That was BEFORE items 3–6 and the 32 new copy files, so run it again first thing.**

## Rules that apply (from CLAUDE.md, the spec and the user)
- **No invented clinic claims.** Unconfirmed facts are written as `[[FACT:key|neutral wording]]`. The keys are registered in `docs/content/FACTS.md`. The draft shows the neutral wording with a dotted underline.
- **URLs never change.** Titles are kept unless the page ranks poorly or is broken. **Every title, H1 and meta change goes in `REDESIGN-DIARY.md` with its old value.** The old values are in `original-site/pages/<file>.md`.
- **Patient quotes are word for word.** Shortened quotes use "…".
- **Voice:** warm, direct, "you", everyday activities before diagnosis names, short sentences.
- **Banned words:** "cure", "guaranteed", "world-class", "state-of-the-art". "Best" is allowed only in the kept branch titles and H1s, plus once in each branch lede.
- **Red flags:** use safe wording (urgent doctor) wherever pain is discussed.
- **The live site is not touched.** All of this work is on the draft (`design/ai-studio`) and in `docs/content`.

## How the copy system works
- **Copy files:** new wording lives in `docs/content/<same file name as original-site/pages>.md`, in the same format (header `# SEO title`, `- URL:`, `- Meta description:`, `- H1:`, `- Featured image:`, `---`, body).
- **Build:** `design/ai-studio/scripts/build-site.mjs` reads the copy file instead of the scrape when one exists. Rebuild with `node scripts/build-site.mjs`, run from `design/ai-studio`.
- **Parser conventions** (in `build-site.mjs`):
  - `## H2` and `### H3` become headings.
  - `- ` lines become a list. More than 10 short items render as chips.
  - `Lead: text` becomes a card. The lead must be ≤48 chars, start with a capital, and contain no `.?![:` before the colon.
  - `1. Lead: text` becomes a numbered step card. On **service** pages the numbered steps are lifted into a sapphire band titled by the **heading directly above them**, so never put a paragraph between that H2 and the steps.
  - **A line that ends with ":" or "?" and is ≤110 chars becomes an H3.** Avoid trailing colons in paragraphs.
  - A paragraph starting with `"` renders as a Merienda quote card.
  - Under an H2 containing "questions" or "FAQ", each H3 question plus its answer renders as an accordion (`blocks.tsx` `Article`).
- **Page-specific rendering:**
  - **Branch pages:** the first paragraph is the lede. Anything under a heading named "Address" is dropped.
  - **Team page:** paragraphs before the first person are the intro. The roster stays verbatim. Sections after the roster render below the grid.
  - **Hub pages:** the first 2 paragraphs are the intro. Sections from the first heading onward render after the card grid.
  - **Book page:** paragraphs before the first heading go in the header; the rest renders below it.
  - **FAQ page:** every heading ending in "?" becomes a searchable accordion item. Headings without "?" (category H2s) are skipped visually.
  - **Careers page:** each H3 is a job, up to "### Send Your CV".
  - **About page:** each H2 is a numbered chapter. An image with "founder" in its alt becomes the portrait.
- **Blog posts (important for the next step):**
  - Keep the original **byline line verbatim**. It is the line `By <Author> dd/mm/yyyy [n Comments](…) [Category](/category/…) , … [Tag](/tag/…)`, and the parser takes author, categories and tags from it.
  - Keep `- Published:` in the header, or the page stops being typed as a post.
  - `### Related Blogs` cards are optional. The template now picks related posts by topic.
- **Patient reviews and related posts:** `design/ai-studio/src/data/related.ts` holds:
  - `REVIEWS`: 15 real quotes (5 testimonial pages, homepage and knee-page testimonials, 9 Google reviews from the live landing pages), each tagged by topic and branch;
  - `POST_TOPICS`: regexes over post titles;
  - `PAGE_TOPICS`: the topics of each care page.

  `PatientReviews` and `topicPosts` (in `src/pages/shared.tsx`) render them on service, therapy, symptom, landing and branch pages, plus 2 reviews on blog posts (topics taken from the post title).

## Done in this session (29 Nov)
- **Infrastructure:**
  - copy-file override in `build-site.mjs`;
  - `[[FACT:…]]` slots in `Inline`;
  - FAQ accordions;
  - Book, Team and Hub templates render the extra sections;
  - `cardify` skips questions;
  - `href()` keeps `/#hash`.
- **Homepage (components):**
  - title and meta in `index.html`;
  - hero: H1 "Physiotherapy in Bangalore that starts with what you want back.", and the invented 18,400+ and 96.4% figures replaced;
  - ProcessRipple is now "Your first visit" (Listen / Assess / Plan);
  - new `CarePhases.tsx` (`#phases`);
  - new section headings;
  - new 10-question FAQ (`clinicData.ts` `FAQS`);
  - quick-booking modal no longer promises an SMS;
  - "Book an appointment" everywhere;
  - symptom-map regions rewritten in plain words (`clinicData.ts` `SYMPTOM_REGIONS`), invented recovery figures removed, labels changed.
- **Merienda:** loaded in `index.html`, class `.hh-quote` in `index.css`, used in `Testimonials.tsx`, the testimonial template, quote paragraphs and review cards.
- **Copy files written (44 pages):**
  - **Top pages:** 3 branch, 3 contact-branch, book-appointment, home physio, home-physiotherapy, our-team, sports massage.
  - **Services (12 + hub):** pain-management, balance, strength, geriatric, ergonomics, neurological, pediatric, orthopedic, pre-post-surgical, sports, chiropractor (rewritten as physiotherapist-led spinal care), applied-physiology (rewritten to a safe complementary-therapy scope), plus `services.md`.
  - **Therapies (10 + hub):** manual, dry-needling, cupping, electrotherapy, kinesiology-taping, pemf, therapeutic-exercise, cold-laser, therapeutic-ultrasound, sports-massage, plus `therapies.md`.
  - **Symptoms (4 + hub):** back-pain (red flags fixed), neck-pain (double H1 fixed), knee-pain, muscle-stiffness (double H1 fixed), plus `symptoms.md`.
  - **Others:** `bangalore.md`, `about-us.md`, `faq-page.md`, `contact-us.md`, `careers.md`.
- **Verification:** `tsc` is clean. The content build is clean (435 pages). Screenshots were checked for the homepage, BTM branch, book, home physio, contact-BTM and team before the latest round.

## WP port progress (plan: docs/superpowers/plans/2026-11-30-wp-theme-port.md, native execution, low usage limit)
- [x] Task 1 checker (baseline 30 Nov: 0/436 pass; canonical missing on 431 local pages, 1303 internal links via old menu redirects, 5 landing pages 404 locally because they are newer than the backup) · [x] 2 foundation (30 Nov: 357/436 pass; left for Task 3: 53 metas + 4 titles not pushed yet, 5 pages with raw [CP_APP] code; 5 landing pages 404 locally (newer than the backup); 16 links to the quarantine post redirect only locally, live disabled that redirect 28 Nov) · [x] 3 content push (30 Nov: 59 local pages pushed, backups in .local/push-backup/, --restore tested; check 413/436, the rest are local-only: 5 live-only landing pages 404 + 16 links to the quarantine post) · [x] 4 care (30 Nov: service/therapy/symptom/landing/hub templates, topic reviews + posts from inc/related.json; check 415/436, only local-only gaps left) · [x] 5 clinic (30 Nov: branch, contact, book with CF7 form + redirect, FAQ with search, team/about/careers; a real form submit is left for the final test round) · [x] 6 read (30 Nov: post with byline, topics, booking card, reviews + related; testimonial; archives without "Category:" prefix; 404; search) · [x] 7 homepage (30 Nov: all 11 draft sections in PHP; theme JS only main.js; jQuery still loaded by the wpcf7-redirect plugin, handle in Task 10) · [x] 8 wave (30 Nov: assets/js/wave.js, WebGL2, 3.7 KB gzipped, checked headless at 1280 and 390) · [x] 9 schema (30 Nov: MedicalClinic per branch + Organization phone/email/2017; no Kivihealth; hours and Jayanagar/BTM coordinates left out until confirmed) · [x] 10 perf + launch kit (30 Nov: see the diary, Part 4 is the launch checklist)
- Safe-stop: live untouched; one commit per finished task; local site always renders. Start the local site with `.local\start.cmd` (batch WordPress work in one `wp eval-file`).
- WP port: all 10 tasks done on the local copy. Next: owner review of http://localhost:8080, then the launch checklist (REDESIGN-DIARY.md Part 4) only when the owner says it is launch time. Still open: 58 blog posts to rewrite, facts to confirm.

## Round 3 (29 Nov, later): done
- Clinic facts confirmed and applied (fees, 2 h cancellation + package policy, since 2017, trust strip, home-care radius, founder qualifications, alternate phone). See FACTS.md and the diary entry "29 Nov 2026 (3)".
- Core pages done: virtual-physiotherapy-appointment, knee-pain-physiotherapy, privacy-policy (meta).
- Blog posts done (6): stages-of-osteoarthritis, world-arthritis-day-2021, 5-tips-for-bike-riders, 3-best-ways-to-prevent-lower-back-pain, 8-tips-to-sleep-better-at-night, harmful-effects-of-cold-drinks. The user asked for 5-6 only for now; 58 left in the table below.
- Still waiting from the clinic: the clinician-wise list (qualifications + branch), verified Google rating/review count, patient count.

## SEO-audit content round (30 Nov, later): done, committed, NOT pushed to local WP yet
- Copy files: 4 symptom pages treatment-first + Bangalore H1s; 10 therapy pages get "Where it fits" links; About gets credentials + links; 19 blog posts rewritten or fixed (all 10 "keep-improve" posts plus 9 flagged ones). Details and every title/H1 change: diary entry "30 Nov 2026 (2)". Status per page: `docs/content/AUDIT.md`.
- Theme: "Part of our guide to …" hub box on posts (`inc/hubs.json` from `node scripts/export-hubs.mjs`), tag chips removed from posts, homepage map links are descriptive and service names link to their pages.
- New helper: `node scripts/derive-copy.mjs <file>` starts a copy file from the scrape (header, byline, body; dead /blog/<cat>/ links fixed; comments dropped).
- Pushed to the local WordPress copy on 30 Nov (round below). Next: the step 7 end checks. 40 "keep" posts are unchanged (⏳ in AUDIT.md); they still need clinician review, which waits on the clinic.

## 2 Dec (16) (latest): 9 low-res photos AI-upscaled (6 media files need uploading at launch, diary item 25), phase-card glow lighter and wider. Committed + on the preview.

## 2 Dec (15): fade overlays back, solid active review card, wave removed, smooth Quick Booking card, phase glow. Pending: AI upscale of 9 low-res photos (inputs ready in the session scratchpad; needs the owner's OK to run Real-ESRGAN). Committed + on the preview.

## 2 Dec (14): Quick Booking card closed by default (homepage: open at load, closes on first scroll). Committed + on the preview.

## 2 Dec (13): phone 3D sharper, trust row gap for the spine, dark-mode spine lighting, phase-card shade. Committed + on the preview.

## 2 Dec (12): speed round (blur 30 → 5, wave calmer, spine 0.42 MB without HDR/GTAO, card srcset, no jQuery; launch item 24). Still open: better originals for the low-res photos listed in the diary. Committed + on the preview.

## 2 Dec (11): First Visit photos replaced (Unsplash License, logos removed), header logo = hands mark + text, phone 3D map on tap (lite mode). Speed/photo plan recommended, waiting for the owner's go-ahead (see diary). Committed + on the preview.

## 2 Dec (10): hub pages as grouped lists (`HH_HUBS`, `hub.php`), BodyIQ band hidden (`HH_BODYIQ_HOME`), Careers salaries skipped, homepage review swipe, DESIGN.md + Impeccable hook. Next idea on hold: phone 3D body model (plan given in chat, not built). Committed + on the preview.

## 2 Dec (9): end-to-end + smoke test. Unit tests 36/36 (`node --test scripts/tests/*.test.mjs`), browser sweep clean on 25 page types, top-menu hover+click fix. Remaining check-local differences are backup-vs-live data only (see diary). Committed + on the preview.

## 2 Dec (6): ember orange highlights (tokens in src/main.css), BodyIQ in the menu, phone out of header (into the Quick Booking card), doctor-card rim light, blog search (client-side index in archive.php). Committed + on the preview.

## 2 Dec (5): /bodyiq/ page (local page 15396; create on live, diary item 22), homepage BodyIQ = teaser only, glass doctor section, wider hero heading, dark/light contrast fixes, testimonials side arrows + Google reviews, services bento. Committed + on the Vercel preview. New health lines on /bodyiq/ need Dr. Jyoti's check.

## 2 Dec (4): count-up trust row, "Verified" badges (`hh_verified()`, `HH_REVIEW_STARS`; Kiran Agrawal has no rating, so no stars), WhatsApp in header + booking page (`hh_wa_url()`), team cards themed with golden hover, dark contrast fixes. Local only, not committed.

## 2 Dec (3): prevention-first hero (intent chips) + BodyIQ coming-soon teaser with CF7 "BodyIQ waitlist" (local ID 15395; recreate on live, see diary launch items 21–22). Launch switch `HH_BODYIQ_LIVE`. Local only.

## 2 Dec: homepage team equal cards, laser/cupping wording, exact Google map pins per clinic (`HH_MAP_PLACES`, `inc/schema.php`); team, wording and exact map pins are committed and on the Vercel preview (see diary 2 Dec)

## 1 Dec round 4: done, committed, on the Vercel preview
- Posts without a contents box (`$duo` in `template-parts/page/post.php`) use two columns: article + sidebar (booking card, 3 related posts). Posts with one are unchanged.

## 1 Dec round 3: done, committed (with round 4)
- Homepage clinics use the `[data-stack]` effect; header has a light/dark switch (`localStorage hh-theme`, light default; dark rules at the end of `src/main.css`); hero = photo deck (`hh_hero_photos()` in `inc/data.php`, `[data-deck]` in main.js). Old hero images in `assets/img/hero-*` are no longer used.
- Preview: `node scripts/preview-snapshot.mjs .local/preview-1201`, then `vercel deploy --prod --yes` inside it → https://healing-hands-psi.vercel.app

## 1 Dec round 2: done, pushed to local WP, committed
- Google (1 Dec): 4.9★; 431/231/353 reviews; coordinates + hours in schema and on pages (`docs/content/FACTS.md`). Homepage trust row = `HH_TRUST` (inc/data.php) + Since 2017.
- Header/therapy sub-menu more opaque; `/bangalore/` = stacked clinic cards (`blocks/clinic-card.php`); testimonial arrows (`main.js [data-slide]`); contact JP Nagar photo; founder diploma restored.
- Contact Form 7 6.1.7 locally (6.2.x needs PHP 8.3). **Still to try: one real form submit + thank-you redirect.**
- 6 overlapping posts merged (`docs/content/retired.json`).
- Next: owner review; launch checklist (diary Part 4, 20 steps). Open: Preventive Physiotherapy page, 36 or so "keep" posts' freshness pass, home-visit fee and access facts, mobile Lighthouse 90+, end checks.

## 1 Dec round 1: done, pushed to local WP, committed
- 9 new symptom pages (copy files `docs/content/symptoms__*.md`; `build-site.mjs` builds copy-only pages; `wp-push` creates missing pages flagged `create`). Menu, hub, llms.txt point at them.
- About Us = owner's text (1 Dec). Smooth in-page scrolling (`src/main.css`).
- Chiropractic + Applied Physiology retired: `docs/content/retired.json` (path → 301 target) drives build-site (left out), export-seo (301s), wp-push (unpublish). Every mention removed.
- Clinician review credits: `wp-theme/healing-hands/inc/clinicians.php` (rules by post slug; care pages = Dr Vinayak Jyoti). Owner must get each clinician's OK before launch.
- Full rebuild order after copy edits: `cd design/ai-studio && node scripts/build-site.mjs` → `node scripts/export-related.mjs` → `node scripts/export-home.mjs` → `node scripts/export-seo.mjs` → `npm run build` → `node scripts/wp-push.mjs --local`.
- Still open: Preventive Physiotherapy service page; 40 "keep" posts' freshness pass; facts (per-branch hours/access, fees for home visits, verified rating); mobile Lighthouse 90+ on the homepage; end checks + smoke test; launch checklist (diary Part 4, now 19 steps).

## Clinic updates + live-site fixes (30 Nov, latest): done, pushed to local WP, committed
- Doctors: Dr Karthik → BTM, Dr Iba at all 3 branches (team filter supports several branches), Dr Paul removed.
- Homepage: "Treatments we use" = 4 category cards (`template-parts/home/therapies.php`); services bento = 8 in the clinic's order (`services.php`).
- Menus (`design/ai-studio/src/data/siteNav.ts` → `node scripts/export-home.mjs` → `inc/nav.json`): Services = 5 groups with `children` + Home Care; Symptoms = 12 items + "Book an assessment". `header.php` renders `children` on desktop and mobile.
- SEO audit "other live-site fixes": all 3 built. Security headers + curated `/llms.txt` live in the theme (`functions.php`, `llms.txt`); the one-hop https redirect is `docs/launch/htaccess-redirect.conf`. Launch checklist items 15–17 in the diary.
- Pipeline reminder: after editing `docs/content/*.md`, run `cd design/ai-studio && node scripts/build-site.mjs` BEFORE `node scripts/wp-push.mjs --local` (wp-push reads `public/content/*.json`).
- ~~Open: write the 9 symptom pages~~ done 1 Dec. Preventive Physiotherapy service page still open. Not tested beyond PHP lint and curl (you asked for no deep tests or screenshots).

## To do next, in this order
1. **Run the smoke test** (dev server on :3000: `cd design/ai-studio && npx vite --port=3000 --strictPort --host=0.0.0.0`, in the background):
   - Command: `MSYS_NO_PATHCONV=1 node scripts/smoke.mjs > <scratchpad>/smoke.log 2>&1; echo exit=$?`.
   - Don't pipe it through `tail`; that hides the exit code.
   - If Chrome crashes mid-run, rerun, or use `--only=/services/` and similar to split it.
   - Fix anything that fails.
2. **Screenshot spot-checks** at 1280 and 390 px, light theme: one service, one therapy, one symptom, the FAQ, About, a blog post (reviews section), and the homepage symptom map and FAQ.
   - Check the Merienda quote cards.
   - Check the sapphire step bands.
   - Check that the right reviews appear on the right pages.
3. **Remaining pages** (69 in the audit's keep lists). Each needs a copy file in `docs/content/`:
   - **Core pages (3): DONE in round 3.**
     - `virtual-physiotherapy-appointment`: H1 is missing, page is thin, and it still has the `[CP_APP_HOUR_BOOKING]` shortcode.
     - `knee-pain-physiotherapy`: a landing page. The audit suggests noindexing it at launch; edit it lightly and avoid overlap with `/symptoms/knee-pain/`.
     - `privacy-policy`: meta description only.
   - **Blog posts (64):** an edit pass on each. The full list is in the table below.
     - Answer-first intro.
     - Fix wrong or unsafe claims: for example "40% of people worldwide have arthritis" and "physio can slow OA progression" on the OA and arthritis posts, "cure", and "take steams" on Black Fungus.
     - Add a "When to see a physiotherapist" section with safe red flags.
     - Add internal links to the matching service and symptom pages.
     - Add an "FAQ" H2 with 2–4 questions.
     - Expand the "keep-improve" thin posts.
     - Drop "2021" and stock words from the titles of the dated day-posts and log each change.
     - Keep the byline line and `Published`.
     - Differentiate the overlapping pairs and link them to each other: the two wallet posts, the two 10,000-steps posts, and the 9 posture posts.
     - Credit the sciatica post as a transcript of Dr Vinayak's video. The byline itself changes at the WP port.
   - **Nothing to edit:** `/blog/`, `/blog/page/N/`, the 5 category archives and the 8 legacy 301 URLs. Note this in the AUDIT.md status table.
4. **Fill in the `docs/content/AUDIT.md` status table:** one row per page, with ✅ or ➖ and notes.
5. **`REDESIGN-DIARY.md`:** (the 29 Nov (2) entry is ALREADY WRITTEN; add the blog-post round as a new entry when done)
   - Add a "29 Nov (2)" entry covering the symptom map, Merienda, related reviews and posts, the 32 new copy files, and the Applied Physiology and Chiropractor rewrites (owner decisions defaulted, see AUDIT.md).
   - Log the **H1 changes, old → new**:
     - pain management: (none) → "Pain Management Physiotherapy";
     - balance, strength, geriatric, ergonomics, pre-post, chiropractor, applied-physiology: (none) → a new H1;
     - sports: (none) → "Sports Physiotherapy in Bangalore";
     - neurological: "What is Neurological Physiotherapy?" → "Neurological Physiotherapy";
     - electrotherapy: "What is Electrotherapy Modalities?" → "What are Electrotherapy Modalities?";
     - cold laser: "What is Cold Laser Therapy (Therapeutic Laser/ Cold Laser)?" → "What is Cold Laser Therapy?";
     - ultrasound: (none) → "Therapeutic Ultrasound";
     - services: "Services" → "Physiotherapy Services";
     - symptoms: (none) → "Symptoms We Treat";
     - neck and stiffness: double H1 → single;
     - about: (none) → "About Healing Hands";
     - FAQ: (none) → "Frequently Asked Questions".
   - All metas on those pages are new. **No `<title>` changed in this round** (titles kept), except the earlier homepage, home-physio and contact-typo changes already logged.
   - Add a change-log row.
6. **Update `docs/content/FACTS.md`** if new slots are added. Keys used so far:
   - hours-*, access-*, languages, fee-consult, fee-home, first-treatment, session-length;
   - cancel-notice, female-physio, insurance, home-areas, home-team, home-hours;
   - credentials, sports-massage-branches, hours-all.
7. **Run the smoke test again** at the end (the user asked for this), then report.

## Open owner decisions (defaults applied; tell the user)
- **Applied Physiology:** rewritten to a safe scope. The audit suggests possibly retiring the page at launch.
- **Chiropractor Treatment:** rewritten as physiotherapist-led spinal care. The title is kept for SEO.
- **Facts to confirm with the clinic:** everything in `docs/content/FACTS.md`, including two conflicts: founding year (2015 vs 2017) and cancellation notice (2 h vs 4 h).
- **Branch facts card:** it still shows hours from the landing pages, while the body copy uses neutral wording.
- **Launch-time calls:** merging the wallet, steps and posture posts, retiring the off-topic posts, and noindexing `/knee-pain-physiotherapy/`.

## Remaining pages (from the audit's keep and keep-improve lists, without a copy file yet)
| Path | Type | Verdict | GSC clicks (16 mo) | Audit note |
|---|---|---|---|---|
| `/10-tips-to-avoid-injuries-at-gym/` | post | keep | 0 | Real blog post (542 words). |
| `/3-best-ways-to-prevent-lower-back-pain/` | post | keep-improve | 2 | Thin (485 words); expand/refresh. 1003 impressions. |
| `/5-effective-stretches-to-relieve-muscle-stiffness/` | post | keep | 14 | Real blog post (711 words). |
| `/5-signs-why-you-may-need-physiotherapy/` | post | keep | 0 | Real blog post (910 words). |
| `/5-tips-for-bike-riders-to-avoid-back-pain/` | post | keep-improve | 15 | Thin (478 words); expand/refresh. 2885 impressions. |
| `/7-healthy-food-you-should-eat-this-summer/` | post | keep | 0 | Real blog post (640 words). |
| `/7-signs-that-your-period-cramps-are-not-normal-pain/` | post | keep | 0 | Real blog post (976 words). |
| `/8-best-tips-to-avoid-back-and-neck-pain-while-working-from-home/` | post | keep | 0 | Real blog post (551 words). |
| `/8-tips-to-sleep-better-at-night/` | post | keep-improve | 0 | Thin (455 words); expand/refresh. 2652 impressions. |
| `/advanced-physiotherapy-pain-relief-wellness/` | landing* | keep | 1 | Real blog post (664 words); slug does not match title. *typed landing by build-site's LANDING list |
| `/best-exercises-for-sciatica-pain-relief/` | post | keep | 12 | 1650 words; a transcript of Dr Vinayak's video. |
| `/best-sleeping-position-for-back-pain-relief-a-comprehensive-guide/` | post | keep | 0 | 711 words. |
| `/best-ways-to-remember-your-physiotherapy-exercise-routine/` | post | keep-improve | 1 | Thin (403 words). |
| `/can-physical-therapy-help-relieve-period-cramps/` | post | keep | 0 | 1173 words. |
| `/carpal-tunnel-syndrome-causes-symptoms-and-treatment-options/` | post | keep | 0 | 1018 words. |
| `/conditions-treated-in-physiotherapy/` | post | keep | 0 | 972 words. |
| `/connection-between-posture-and-mental-health/` | post | keep | 2 | 901 words. |
| `/ease-your-knee-pain-with-physiotherapy/` | post | keep-improve | 0 | Thin (361 words). |
| `/golfers-elbow-symptoms-causes-and-physiotherapy-treatments/` | post | keep | 0 | 725 words. |
| `/good-or-bad-posture-your-path-to-a-pain-free-and-confident-life/` | post | keep | 0 | 957 words (posture cluster). |
| `/harmful-effects-of-cold-drinks/` | post | keep | 21 | 561 words. |
| `/healthy-eating-is-not-dieting-stop-counting-calories-start-nourishing-your-body/` | post | keep | 3 | 751 words (2026, quotes Dr Vinayak). |
| `/heat-or-ice/` | post | keep | 0 | 714 words. |
| `/hip-pain-common-causes-and-effective-physiotherapy-treatment/` | post | keep | 0 | 641 words. |
| `/how-poor-posture-causes-neck-pain-and-back-pain-and-how-to-prevent-it/` | post | keep | 0 | 1018 words (posture cluster). |
| `/how-to-improve-your-performance-in-marathon/` | post | keep | 0 | 1026 words. |
| `/how-to-maintain-a-good-posture-while-doing-a-desk-job/` | post | keep | 0 | 914 words (posture cluster). |
| `/how-to-reach-10000-steps-a-day/` | post | keep | 0 | 640 words (steps pair). |
| `/how-to-sleep-with-a-frozen-shoulder/` | post | keep | 5 | 692 words. |
| `/importance-of-good-posture/` | post | keep | 0 | 860 words (posture cluster, near-duplicate title). |
| `/international-yoga-day-5-benefits-of-doing-yoga-daily/` | post | keep | 0 | 512 words (day-post). |
| `/joint-mobilization-benefits-top-10-ways-to-improve-joint-health-and-mobility/` | post | keep | 1 | 952 words. |
| `/joint-pain-management-in-winters/` | post | keep | 0 | 564 words. |
| `/knee-meniscal-tears-physiotherapy-a-non-invasive-approach-for-healing/` | post | keep | 0 | 864 words. |
| `/knee-pain-physiotherapy/` | landing | keep-improve | 0 | Orphan, overlaps `/symptoms/knee-pain/`; noindex suggested at launch. |
| `/national-doctors-day-2021-history-and-significance/` | post | keep-improve | 0 | Thin (416 words; day-post). |
| `/performance-enhancement-and-injury-prevention-for-runners-athletes/` | post | keep | 0 | 907 words. |
| `/physiotherapy-can-prevent-surgery/` | post | keep-improve | 1 | Thin (455 words). |
| `/posture-matters-simple-steps-to-look-feel-and-live-younger/` | post | keep | 0 | 619 words (posture cluster). |
| `/privacy-policy/` | page | keep-improve | 0 | Add a meta description only. |
| `/role-of-nutrition-in-healing-an-injury/` | post | keep | 0 | 1004 words. |
| `/should-i-protect-or-load-a-painful-area/` | post | keep | 1 | 735 words. |
| `/sitting-on-a-wallet-the-surprising-impact-of-sitting-on-your-wallet/` | post | keep | 2 | 790 words (wallet pair). |
| `/stages-of-osteoarthritis-how-physiotherapy-helps-in-osteoarthritis/` | post | keep | 2 | 573 words; fix the "slow its progression" claim. |
| `/tech-neck-and-screen-time-struggles-physiotherapy-tips-for-the-digital-age/` | post | keep | 0 | 650 words. |
| `/tennis-elbow-causes-symptoms-treatment-options-and-how-physiotherapy-can-help/` | post | keep | 0 | 987 words. |
| `/the-hidden-dangers-of-poor-posture-and-its-impact-on-your-body/` | post | keep | 0 | 713 words (posture cluster). |
| `/the-importance-of-good-posture-how-physiotherapy-can-help-in-posture-correction/` | post | keep | 1 | 921 words (posture cluster, near-duplicate title). |
| `/the-road-to-recovery-how-physiotherapy-supports-cyclists-in-overcoming-injuries/` | post | keep | 0 | 840 words. |
| `/the-role-of-physiotherapy-in-injury-prevention-a-comprehensive-guide/` | post | keep | 1 | 916 words. |
| `/understand-and-conquer-morning-neck-stiffness/` | post | keep | 0 | 664 words. |
| `/virtual-physiotherapy-appointment/` | page | keep-improve | 2 | Thin, no H1, booking shortcode. 2119 impressions. |
| `/wallet-in-back-pocket-causes-health-issues/` | post | keep-improve | 0 | Thin (486 words; wallet pair). |
| `/weight-loss-tips-for-a-healthier-you/` | post | keep | 0 | 996 words. |
| `/what-are-the-benefits-of-walking-10000-steps-a-day/` | post | keep | 0 | 641 words (steps pair). |
| `/what-is-black-fungus-or-mucormycosis/` | post | keep-improve | 0 | Thin, off-topic; correct the unsafe advice; owner may retire it. |
| `/what-is-physiotherapy/` | post | keep-improve | 0 | Thin (375 words). |
| `/what-to-do-after-a-muscle-cramp/` | post | keep | 1 | 628 words. |
| `/why-do-we-get-pain-at-night-in-frozen-shoulder/` | post | keep | 6 | 719 words. |
| `/why-strong-core-is-important/` | post | keep | 0 | 660 words. |
| `/why-you-should-exercise-daily/` | post | keep | 0 | 539 words. |
| `/world-arthritis-day-2021-arthritis-causes-prevention-treatment/` | post | keep | 0 | Day-post; fix the "40% worldwide" claim. |
| `/world-cancer-day-2023-close-the-care-gap/` | post | keep-improve | 0 | Thin, off-topic. |
| `/world-food-safety-day-2021-history-theme-and-significance/` | post | keep-improve | 0 | Thin, off-topic. |
| `/world-no-tobacco-day-2021-facts-and-tips/` | post | keep | 0 | Day-post (cites WHO and Lancet). |
| `/world-osteoporosis-day-causes-prevention-physiotherapy-treatment/` | post | keep | 0 | Day-post. |
| `/world-physiotherapy-day-2021-history-and-significance/` | post | keep-improve | 0 | Thin day-post. 776 impressions. |
| `/world-spine-day-2021-theme-history-significance-and-physiotherapy/` | post | keep | 0 | Day-post. |
| `/blog/` | archive | keep | 0 | Nothing to edit (lists posts). |

## Useful commands
- Build content: `cd design/ai-studio && node scripts/build-site.mjs`
- Typecheck: `npx tsc --noEmit`
- Screenshots: `cd design/ai-studio && MSYS_NO_PATHCONV=1 node scripts/shots.mjs <outDir> / /services/pain-management/ …` (light theme, reduced motion, WebGL off, 1280 and 390 px; prints the H1, title and any script errors).
- In Git Bash, `/paths` passed to node get rewritten. Prefix with `MSYS_NO_PATHCONV=1`.
- Heredocs with apostrophes have failed in this shell. Write files with the Write tool instead.

## Visual match progress (plan: docs/superpowers/plans/2026-11-30-wp-visual-match.md)
- [x] 1 CSS on Tailwind v4 with draft tokens
- [x] 2 visual-diff harness (scripts/compare-visual.mjs → .local/visual/)
- [x] 3 header + footer (logo kept, no dark toggle, hub buttons are links)
- [ ] 4 homepage sections (done: hero, divider, first-visit (CSS crossfade; WebGL melt in step 5), phases, symptoms, therapies, services, clinics (hours/access/lead hidden: HH_CLINIC_DETAILS), team+testimonials, faq (tabs), booking (CF7 in the draft layout; pickers left out, no backend). Checked at 1280. Next: 390 check, then step 5)
- [x] 5 3D desktop-only (30 Nov: vanilla three.js in `src/3d/` (spine, map, melt), built by `npm run 3d` into `assets/js/3d/` (three chunk 145 KB gz, entries 1–14 KB gz); models/HDRI/displacement in `assets/3d/`. main.js loads them only on `(min-width:1024px) and (pointer:fine)`, after `load`: spine on idle, map 300px before view, melt near the first-visit section. An inline script in hero.php reserves the spine's hero height, so no jump. Checked headless (SwiftShader): all three mount, no console errors, map follows chip picks; phones download no 3D. Draft differences: ContactShadows → radial shadow disc, drei Html → projected buttons, GSAP scrub → damped rAF. **Mobile Lighthouse on / is 72–75, and it was already 72 before step 5** (render delay 2 s: style/layout + CSS render-blocking from the step 4/6 homepage port; step 10 had 93). Fix in step 7.)
- [x] 6 inner pages (done: every page type)
- [ ] 7 end checks (first: get mobile Lighthouse on / back to 90+; see step 5 note)
