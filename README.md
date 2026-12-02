# Healing Hands — hhphysio.com redesign

A custom WordPress theme for [Healing Hands Advanced Physiotherapy Clinic](https://hhphysio.com) (Bangalore: JP Nagar, Jayanagar, BTM Layout). It replaces the old Physio-qt theme and its page builders (WPBakery, SiteOrigin) with a lean, hand-built theme.

Preview: https://healing-hands-psi.vercel.app (a static snapshot of the local build; the live site is unchanged until launch).

## What's in the theme

- Classic PHP templates, Tailwind CSS (compiled, no CDN), self-hosted fonts, small vanilla JS. No jQuery, no page builders.
- Light and dark themes.
- Homepage: intent-based hero, recovery phases, an interactive body map (3D on desktop, tap-to-load on phones), services, clinics with exact map pins, team and patient reviews, FAQ, booking.
- Inner page types: services, therapies, symptoms (grouped index pages), clinic branches, blog with client-side search, testimonials, booking, careers, FAQ, BodyIQ.
- SEO kept intact: every existing URL, Yoast title and meta description, canonicals; MedicalClinic schema per branch; one H1 per page.
- Forms are the site's existing Contact Form 7 forms, restyled; the thank-you redirects are kept.

## Repository layout

```
wp-theme/healing-hands/   the theme (this folder is what gets uploaded)
  src/                    Tailwind source CSS and 3D source (three.js)
  assets/                 built CSS/JS, fonts, images, 3D models
  inc/                    site data, schema, helpers
  template-parts/         homepage sections and page templates
docs/content/             rewritten page copy (Markdown), one file per URL
docs/launch/              server config used at launch
original-site/            read-only scrape of the live site, used as the source of truth for content
scripts/                  crawl, content export/push, icon subset, checks and tests
design/                   design references (Stitch export, reference screenshots, 3D source models)
REDESIGN-DIARY.md         change log for every page and section, plus the launch checklist
```

## Working on it

Development happens on a local copy of the site restored from a hosting backup (kept out of git, along with anything containing customer data). The live site is not touched until launch.

```bash
npm install
npm run build      # compile Tailwind → wp-theme/healing-hands/assets/css/main.css
npm run watch      # same, on change
npm run 3d         # bundle the three.js scenes → assets/js/3d/
npm run icons      # rebuild the Material Symbols subset after adding an icon
```

Built CSS and JS are committed, since the theme is uploaded as-is.

Checks:

```bash
node --test scripts/tests/*.test.mjs                 # unit tests (needs the local site running)
node scripts/smoke-theme.mjs [base-url]              # browser smoke test: page types × desktop/phone × light/dark
node scripts/check-local.mjs                         # titles, metas, canonicals, H1s vs the original site
node scripts/check-preview.mjs <preview-url>         # pages and internal links on the preview
```

## Launch

Only the theme and the rebuilt pages move to production; the local database is never uploaded. The step-by-step checklist is in `REDESIGN-DIARY.md` (Part 4).

## Credits

- 3D spine and skeleton: [BodyParts3D](https://lifesciencedb.jp/bp3d/) (CC BY-SA 2.1 JP), see `wp-theme/healing-hands/assets/3d/spine.LICENSE.txt`.
- "Your first visit" photos: [Unsplash](https://unsplash.com) (Unsplash License).
- Content and logo belong to Healing Hands Advanced Physiotherapy Clinic.
