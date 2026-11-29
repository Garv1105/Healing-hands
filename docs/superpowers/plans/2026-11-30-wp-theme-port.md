# WordPress theme port (AI Studio draft → healing-hands theme) Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Rebuild the approved AI Studio draft (`design/ai-studio`, React) as the classic PHP theme `wp-theme/healing-hands/` and get the rewritten page copy into WordPress, all on the local copy (http://localhost:8080). Every hhphysio.com URL, title and meta must survive.

**Architecture:**
- **Theme:** PHP picks a template per page type, using the same `typeOf` rules as `design/ai-studio/scripts/build-site.mjs`. It renders `the_content()` inside that page type's design.
- **Content:** a Node script renders the draft's parsed blocks (`design/ai-studio/public/content/<slug>.json`) to HTML. Those blocks are the new copy where `docs/content/` has a file, else the verbatim scrape. The script writes them into WordPress with one batched `wp eval-file` per run, saving the old content first.
- **Checks:** a crawler compares every local URL against `original-site/` and must pass before anything goes to live.

**Tech Stack:** PHP 8.2 (portable, `.local/php`), WordPress 7.1 + Yoast + CF7 + wpcf7-redirect, Tailwind v3 (root `package.json`, `tailwind.config.js`), vanilla JS, Node 22 (`node:test`) for scripts and checks, WP-CLI (`.local/wp-cli.phar`).

**Spec:** `CLAUDE.md` (hard rules, targets) + `design/ai-studio/` (visual reference, the approved design) + `docs/superpowers/specs/2026-11-28-patient-journey-content-design.md` (copy rules) + `hhphysio.com-audit/findings/schema.md` (schema JSON-LD).

## Global Constraints
- **Never change the live site** until the user says it's launch time. Everything here runs against http://localhost:8080 only.
- **No staging site, subdomain or new domain** (CLAUDE.md). The user may lift this later for one Hostinger staging copy; ask first.
- **URLs:** keep every existing URL, the Yoast titles and descriptions, and the canonicals. Never rename a slug, and never change `post_title` (menus and breadcrumbs use it). A new H1 goes in post meta `_hh_h1`.
- **Never upload the local database to live.** At launch, move only the theme plus the content changes, via the push script's live mode.
- **Original logo.** Wording only from `docs/content/*.md` or `original-site/pages/*.md`. Patient quotes are word for word. Never invent clinic claims. Every addition, removal or replacement is logged in `REDESIGN-DIARY.md`.
- **No:** WPBakery, SiteOrigin, jQuery, AdSense or React on the front end. YouTube loads only on click. Fonts are self-hosted: Playfair Display, Plus Jakarta Sans and Merienda (patient quotes only).
- **Design:** sapphire `#0F52BA` is the main colour, on an ivory ground (`#FBF9F5`). The kinetic wave is the only background. The draft's `?lab` pickers are **not** ported.
- **Targets:** mobile Lighthouse 90+, LCP < 2.5 s, CLS < 0.1, one H1 per page, MedicalClinic schema per branch.
- **Confirmed facts:** `docs/content/FACTS.md`. Any `[[FACT:key|…]]` still unresolved renders its neutral wording as plain text (no underline) and is listed in the push report.
- **WP-CLI is slow here** (about 2 min per call). Batch all reads and writes into one `wp eval-file` per run; never loop WP-CLI calls per page.

## Safe-stop rules (user's request, 30 Nov: usage limit is low)
- **The live site is never touched by any task here.** If work stops at any point, hhphysio.com is exactly as it is today.
- **One task = one commit**, made only after that task's checks pass. Commit only the task's own files: the working tree has unrelated changes, so never `git add -A`. An unfinished task is either finished or reverted (`git checkout -- <its files>`) before stopping.
- **The local site must always render.** `page.php` falls back to `template-parts/layout/article.php` for any page type whose template doesn't exist yet. The push script backs up before writing and has `--restore`.
- **Progress lives in `RESUME.md`** ("WP port progress": the task number done, the next step, any half-done notes). Update it at the end of every task, before the commit.

## Review Focus
1. **Pages with no copy file that still hold `[vc_…]` or SiteOrigin content** must not show raw shortcodes once WPBakery is off. The push script renders them from the verbatim scrape; test `pushes-builder-pages` (Task 3).
2. **The "Get a Call Back" CF7 form and its thank-you redirect** must still submit locally (mail is blocked by `local-safety.php`); test `cf7-form-present` (Task 5).
3. **Old `/blog/<cat>/<post>/` links inside post content** must resolve via the 301s already on live. The renderer rewrites them to `/<post>/` so no internal link redirects; test `rewrites-legacy-blog-links` (Task 3).
4. **Yoast title templates:** only override `_yoast_wpseo_title` when the copy file's `# title` differs from the scraped one. Otherwise WordPress keeps its own value; test `yoast-title-only-when-changed` (Task 3).
5. **Menus** (Appearance → Menus) may still link to redirecting URLs. The header uses the WP menu, so the crawler must flag any internal link that returns 301; check `no-internal-redirects` (Task 1).

---

### Task 1: Local check crawler (fails first, guards everything after)

**Files:**
- Create: `scripts/check-local.mjs`, `scripts/tests/check-local.test.mjs`

**Interfaces:**
- Produces: `node scripts/check-local.mjs [--only=/prefix/] [--base=http://localhost:8080]`. Exit 0 when all pass. It writes `.local/check-report.json` as `{ path, status, title, description, canonical, h1Count, problems: string[] }[]`.
- Consumes: the path list from `design/ai-studio/src/data/site-index.json` plus `/`. Expected values come from `docs/content/<file>.md` when it exists, else `original-site/pages/<file>.md`. File name = path with `/` → `__`, trimmed; `/` → `index.md`.

- [ ] **Step 1: Write the failing test.** In `check-local.test.mjs`, test `expectedFor('/services/pain-management/')` returning the copy file's title/meta, `expectedFor('/heat-or-ice/')` returning the scrape's, and `problemsOf(html, expected)` reporting:
  - `"h1Count 2"`
  - `"title mismatch"`
  - `"raw shortcode"` (text matches `/\[(vc_|CP_APP|siteorigin)/`)
  - `"php notice"` (matches `/(Deprecated|Warning|Notice): /`)
  - `"internal redirect <href>"`, filled in by the crawl step
- [ ] **Step 2:** Run `node --test scripts/tests/` → FAIL (module missing).
- [ ] **Step 3:** Implement `expectedFor(path): {title, description, canonical}` and `problemsOf(html: string, exp): string[]`, using `node-html-parser` (already a dev dependency). Fetch with concurrency 4 and `redirect: 'manual'`. HEAD-check each internal `<a href>` once per run (a cached set).
- [ ] **Step 4:** Run `node --test scripts/tests/` → PASS. Then run `node scripts/check-local.mjs`. Expected: **FAIL** on most inner pages (the theme only has a homepage). Record the failure count in the commit message as the baseline.
- [ ] **Step 5: Commit** `feat(check): local crawl vs original-site`.

### Task 2: Theme foundation: tokens, fonts, header, footer, page types, generic templates

**Files:**
- Modify: `tailwind.config.js` (forest tokens → the draft's sapphire tokens from `design/ai-studio/src/index.css`), `wp-theme/healing-hands/src/main.css`, `functions.php`, `header.php`, `footer.php`
- Create: `inc/page-type.php`, `page.php`, `single.php`, `archive.php`, `404.php`, `search.php`, `template-parts/layout/article.php`, `assets/fonts/merienda-*.woff2` (from `@fontsource/merienda`, add as a dev dependency)
- Delete: `index.php` body (keep it as the fallback that loads `page.php`)

**Interfaces:**
- Produces:
  - `hh_page_type( ?WP_Post $p = null ): string`, one of `home|service|therapy|symptom|branch|hub|contact|testimonial|about|team|book|faq|careers|landing|post|archive|page`. Same rules as `typeOf()` in `build-site.mjs`, including its `LANDING` set.
  - `hh_h1( ?WP_Post $p = null ): string`, the `_hh_h1` meta if set, else `get_the_title()`.
  - `get_template_part( 'template-parts/page/' . hh_page_type() )`, with fallback to `template-parts/layout/article`.
- Header port: `Navbar.tsx`. The menu comes from `hh_nav_items()` (already in `functions.php`), plus the phone and Book button. The mobile menu is a `<details>`-based drawer.
- Footer port: `SiteFooter.tsx`, with both phone numbers.

- [ ] **Step 1:** Add to the check test: `hh_page_type` rules can't be unit-tested from Node, so add `scripts/tests/page-type.test.mjs`. It runs `wp eval-file scripts/wp/page-types.php` once. That file prints `path → type` JSON for every published page and post. Assert it equals `typeOf()` from `build-site.mjs` for all 435 paths.
- [ ] **Step 2:** Run → FAIL.
- [ ] **Step 3:** Implement `inc/page-type.php`, the templates, the header and the footer. Run `npm run build`.
- [ ] **Step 4:** Page-type test → PASS. `node scripts/check-local.mjs`: no `php notice`; `h1Count` is 1 on every page. Content and titles may still differ.
- [ ] **Step 5: Commit** `feat(theme): sapphire foundation, page types, generic templates`.

### Task 3: Content push (local mode)

**Files:**
- Create: `scripts/wp-content.mjs` (the renderer), `scripts/wp-push.mjs` (CLI), `scripts/wp/push.php` (run by `wp eval-file`), `scripts/tests/wp-content.test.mjs`

**Interfaces:**
- Produces:
  - `renderBlocks(blocks: Block[], opts: { type: string }): string`. `Block` is the shape `build-site.mjs` writes: `{t:'p'|'h'|'ul'|'ol'|'img'|'video'|'rating', …}`.
  - `planPush(): PushItem[]`, where `PushItem = { path, html, h1?, yoastTitle?, yoastDesc? }`.
  - `node scripts/wp-push.mjs --local [--dry-run]` writes `.local/push-plan.json`, then calls `wp eval-file scripts/wp/push.php .local/push-plan.json` once.
- `push.php` does three things:
  - resolves each path with `url_to_postid()`;
  - saves the old `post_content`, `_hh_h1`, `_yoast_wpseo_title` and `_yoast_wpseo_metadesc` to `.local/push-backup/<ID>.json`, but only if no backup exists yet, so the first backup is the true original;
  - writes the new values and prints `{updated, skipped, missing[]}`.
- Which pages get pushed:
  - every path with a `docs/content` file;
  - plus every page or post built with WPBakery (`[vc_` in `post_content`) or SiteOrigin (`panels_data` post meta, which push.php also deletes after backing it up). These come from the verbatim scrape.
  - Everything else is left alone.

HTML contract (the theme's CSS styles these classes; Tasks 4–6 rely on them):

| Block | HTML |
|---|---|
| `p` with `lead` | `<div class="hh-card"><p class="hh-card__lead">Lead</p><p>…</p></div>` |
| numbered `p` with `step` | `<ol class="hh-steps">`, each `<li class="hh-step" data-step="N">` |
| FAQ block (H3 + answer under an H2 matching `/questions\|faq/i`) | `<details class="hh-faq"><summary>Q</summary><div>A</div></details>` |
| quote (`p` starting with `"`) | `<blockquote class="hh-quote">` |
| `ul` with > 10 short items | `<ul class="hh-chips">` |
| `[[FACT:key\|text]]` | plain `text`; the key is added to the report's `unresolvedFacts` |
| links | `/blog/<cat>/…/<post>/` → `/<post>/` (same regex as the live 301) |
| `video` | `<button class="hh-yt" data-id="…">` (poster; the iframe is injected on click) |

- [ ] **Step 1:** Write tests in `wp-content.test.mjs`:
  - `renders-lead-card`, `renders-steps`, `renders-faq-details`, `renders-quote`, `renders-chips-over-10`, `fact-slot-plain-text`, `rewrites-legacy-blog-links`, `video-click-to-load`;
  - `yoast-title-only-when-changed`: `planPush()` item for `/services/pain-management/` has no `yoastTitle` (title kept); for `/world-arthritis-day-2021-…/` it has `"World Arthritis Day: Arthritis – Causes, Prevention & Treatment"`;
  - `pushes-builder-pages`: `planPush()` includes every path that `wp eval-file scripts/wp/builder-pages.php` reports. That script prints paths whose `post_content` has `[vc_` (1 page on the local copy, 30 Nov) or whose post meta has `panels_data` (SiteOrigin keeps layouts in meta, not content). Use one batched call and cache its output in `.local/builder-pages.json`.
- [ ] **Step 2:** Run → FAIL.
- [ ] **Step 3:** Implement. Run `node design/ai-studio/scripts/build-site.mjs` first, since the JSON is the input.
- [ ] **Step 4:** Tests PASS. Run `node scripts/wp-push.mjs --local`. Then `node scripts/check-local.mjs`: no `raw shortcode`; titles and metas match the expected values on every page.
- [ ] **Step 5:** Commit `feat(push): render draft copy into local WordPress with backups`. Log it in the diary.

### Task 4: Care templates (service, therapy, symptom, landing, hub) + topic reviews and posts

**Files:**
- Create: `template-parts/page/{service,therapy,symptom,landing,hub}.php`, `template-parts/blocks/{reviews,topic-posts,book-band}.php`, `inc/related.php`, `scripts/export-related.mjs` (writes `inc/related.json` from `design/ai-studio/src/data/related.ts`)
- Port from: `design/ai-studio/src/pages/templates-care.tsx`, `shared.tsx` (`PatientReviews`, `topicPosts`)

**Interfaces:**
- Produces:
  - `hh_reviews_for( string $path, int $max = 3 ): array` (from `related.json`'s `REVIEWS` and `PAGE_TOPICS`);
  - `hh_topic_posts( string $path_or_title, int $max = 3 ): WP_Post[]` (the `POST_TOPICS` regexes applied to post titles);
  - service pages lift the first `ol.hh-steps` into the sapphire band titled by the H2 above it. This is a DOM move in PHP using `WP_HTML_Tag_Processor`, or in CSS, never in JS.

- [ ] **Step 1:** Write the test `scripts/tests/care.test.mjs`. It fetches `/symptoms/back-pain/`, `/services/sports-physiotherapy/` and `/therapies/dry-needling-therapy/` and asserts:
  - one `h1`;
  - an `.hh-reviews` section whose quotes are all tagged back-pain or sports respectively (compare with `related.json`);
  - `.hh-steps` inside `.hh-band` on the service page.
- [ ] **Step 2:** Run → FAIL. **Step 3:** Implement. **Step 4:** Run → PASS; check-local still green.
- [ ] **Step 5:** Commit `feat(theme): care templates with topic reviews and posts`.

### Task 5: Clinic templates (branch, contact, book, team, about, FAQ, careers)

**Files:**
- Create: `template-parts/page/{branch,contact,book,team,about,faq,careers}.php`, `assets/js/faq-search.js`
- Port from: `design/ai-studio/src/pages/templates-clinic.tsx`, `BookingSection.tsx` (layout only; the form is CF7 "Physiotherapy Near Me", `html_class="hh-form"`, as on the homepage today)

**Interfaces:**
- Consumes: `hh_reviews_for()` (branch pages filter by branch tag) and `hh_page_type()`.
- The FAQ search is plain JS filtering `details.hh-faq` by text: no library, under 1 KB.

- [ ] **Step 1:** Write the test `scripts/tests/clinic.test.mjs`:
  - `cf7-form-present`: `/book-appointment/` has `form.wpcf7-form.hh-form` and the wpcf7-redirect script;
  - each `/bangalore/best-…/` page shows its own address and phone 8884447808;
  - `/faq-page/` has ≥ 20 `details.hh-faq`;
  - `/our-team/` lists the 11 roster names verbatim.
- [ ] **Step 2:** FAIL → **Step 3:** implement → **Step 4:** PASS, plus a manual form submit on localhost that lands on the thank-you page.
- [ ] **Step 5:** Commit `feat(theme): clinic templates`.

### Task 6: Reading templates (post, archives, testimonial, 404, search)

**Files:**
- Create: `template-parts/page/{post,testimonial}.php`, `template-parts/blocks/byline.php`
- Modify: `archive.php`, `404.php`, `search.php`
- Port from: `design/ai-studio/src/pages/templates-read.tsx`

**Interfaces:**
- The byline uses the WP author, date, categories and tags (not the scraped line).
- Related posts: `hh_topic_posts( get_the_title() )` first, then the same category.
- Pagination: `the_posts_pagination()` keeps `/blog/page/N/`.

- [ ] **Step 1:** Write the test `scripts/tests/read.test.mjs`:
  - `/heat-or-ice/`: one `h1`, a byline with the date, and ≤ 2 `.hh-review`;
  - `/blog/page/2/`: 200, with post cards;
  - `/category/back-pain/`: lists posts;
  - `/no-such-page/`: 404 with the designed page.
- [ ] **Step 2:** FAIL → **Step 3:** implement → **Step 4:** PASS; full check-local green.
- [ ] **Step 5:** Commit `feat(theme): post and archive templates`.

### Task 7: Homepage port

**Files:**
- Replace: `template-parts/home/*.php` with one file per draft section, in `App.tsx` order:
  - hero
  - process ("Your first visit")
  - specialised services
  - therapy stack
  - care phases
  - symptom explorer
  - clinic locations
  - team and outcomes
  - testimonials
  - FAQ
  - booking
  - support hub
- Modify: `inc/data.php` (port the `clinicData.ts` content the sections use: `SYMPTOM_REGIONS`, `SERVICES`, `CLINIC_LOCATIONS`, `HH_TESTIMONIALS`, `FAQS`, team), `front-page.php`, `assets/js/main.js`
- Delete: the old forest-design sections and `assets/js/team.js` + GSAP vendor files, unless the team section still needs them

**Interfaces:**
- The hero proof strip renders `rating`, `reviews` and `patients` from `inc/data.php` (`HH_TRUST`). Each value is `null` until confirmed, and a `null` tile is not rendered.
- The hero images use `public/img/hero-*.webp` from the draft (copy them into `assets/img/`), with the same srcset, sizes, `fetchpriority` and preload.
- The symptom explorer v1 is the 2D poster (`body-poster.webp`) plus region buttons and a details panel. The 3D map is a later decision (see Open decisions).
- Process ripple v1: a static layout with no WebGL.

- [ ] **Step 1:** Write the test `scripts/tests/home.test.mjs`:
  - one `h1` = "Physiotherapy in Bangalore that starts with what you want back.";
  - 10 symptom regions;
  - 10 FAQ `details`;
  - three branch cards, each with its real photo (`/wp-content/uploads/2021/0[67]/…Branch…`);
  - no `<script>` from `react`, `three` or `gsap`;
  - total JS (summed `Content-Length` of the script srcs) < 60 KB.
- [ ] **Step 2:** FAIL → **Step 3:** implement → **Step 4:** PASS.
- [ ] **Step 5:** Commit `feat(theme): homepage port`. Log section-by-section changes in the diary (Part 2).

### Task 8: Kinetic wave background (vanilla WebGL)

**Files:**
- Create: `assets/js/wave.js`
- Port from: `design/ai-studio/src/components/KineticWave.tsx`, the `WaveBackground` shader (fragment and vertex code verbatim, uniforms `uTime`, `uScroll`, `uLight`, `uRes`)

**Interfaces:**
- Loaded with `wp_enqueue_script( 'hh-wave', …, [ 'strategy' => 'defer' ] )` on every page. It starts in `requestIdleCallback` after `load`.
- A fixed `<canvas aria-hidden="true">` at `z-index:-1`, with DPR capped at 1.5.
- Under `prefers-reduced-motion` it draws one frame and stops. It pauses when `document.hidden`. If WebGL fails, the ivory background stays.

- [ ] **Step 1:** Write the test (in `home.test.mjs`): `wave.js` is ≤ 8 KB, and the page HTML has no canvas before JS runs (no CLS).
- [ ] **Step 2–4:** Implement, then check visually against the draft at 1280 and 390 px (screenshots with `design/ai-studio/scripts/shots.mjs` pointed at :8080).
- [ ] **Step 5:** Commit `feat(theme): vanilla kinetic wave background`.

### Task 9: Schema, head and cleanup

**Files:**
- Create: `inc/schema.php`
- Modify: `functions.php`

**Interfaces:**
- Hook `wpseo_schema_graph` to append three `MedicalClinic` nodes with:
  - `@id` `https://hhphysio.com/#clinic-<branch>`, `parentOrganization` `#organization`;
  - the real address and geo from `findings/schema.md`;
  - `telephone` `+91-8884447808`, `foundingDate` `2017`;
  - `url` the branch page.
- Each branch page also gets `"mainEntity"` pointing at its clinic node.
- No Kivihealth block: it was hard-coded in Physio-qt, so verify it's absent.

- [ ] **Step 1:** Write the test `scripts/tests/schema.test.mjs`:
  - parse every `script[type="application/ld+json"]` on `/` and the 3 branch pages;
  - exactly 3 `MedicalClinic` nodes, with correct `addressLocality` per branch;
  - no `kivihealth` anywhere in the HTML.
- [ ] **Step 2–4:** FAIL → implement → PASS.
- [ ] **Step 5:** Commit `feat(theme): MedicalClinic schema per branch`.

### Task 10: Performance pass, final check, launch kit

**Files:**
- Modify: `scripts/wp-push.mjs` (add `--live --dry-run`: the same plan, sent over the WP REST API with the Application Password read from an env var, `GET` before every `POST`, backups in `.local/push-backup-live/`)
- Modify: `REDESIGN-DIARY.md` (Part 4 launch checklist)

- [ ] **Step 1:** Run Lighthouse mobile on `/`, `/services/sports-physiotherapy/`, `/bangalore/best-physiotherapy-clinic-in-jayanagar-bangalore/` and `/heat-or-ice/`. Use `npx lighthouse@12.8.2 <url> --preset=perf --form-factor=mobile --quiet --output=json`. Expected: ≥ 90 each, LCP < 2.5 s, CLS < 0.1. Fix what fails.
- [ ] **Step 2:** `node scripts/check-local.mjs` → exit 0 on all 436 paths. `node --test scripts/tests/` → all pass. Run the draft smoke test one last time for parity.
- [ ] **Step 3:** `node scripts/wp-push.mjs --live --dry-run` → prints the plan only, with no network writes (test `live-dry-run-no-writes` mocks `fetch` and asserts zero POSTs).
- [ ] **Step 4:** Update the launch checklist, in this order:
  1. hPanel backup
  2. upload the theme
  3. activate it
  4. `wp-push --live`
  5. deactivate WPBakery and SiteOrigin
  6. purge LiteSpeed
  7. `check-local --base=https://hhphysio.com`
  8. Search Console sitemap

  Rollback: re-activate Physio-qt, then run `wp-push --restore`, which restores from the live backups.
- [ ] **Step 5:** Commit `chore: performance pass and launch kit`. Report the results to the user.

## Open decisions (ask the user; defaults in brackets)
- **3D hero spine and 3D symptom map:** [v1 ships static posters; the 3D comes back later as a lazy, desktop-only extra if Lighthouse stays ≥ 90].
- **Trust figures** (4.9★, 980+, 12,000+): [hidden until verified].
- **One Hostinger staging copy for a final rehearsal:** [no, unless the user lifts the CLAUDE.md rule].
