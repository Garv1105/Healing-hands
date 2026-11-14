# Healing Hands: hhphysio.com redesign

A new lightweight WordPress theme for [hhphysio.com](https://hhphysio.com), replacing Physio-qt, WPBakery and SiteOrigin.

- `wp-theme/healing-hands/` — the theme (this is what gets uploaded at launch)
- `design/stitch/` — Stitch homepage export (primary design reference)
- Figma `p2yQZFOi7lkAyzl7eltnKm` — secondary reference
- `design/ai-studio/` — React design prototype (started from the AI Studio draft, [Healing-Hands-Draft](https://github.com/Garv1105/Healing-Hands-Draft)); where new looks and interactions are tried before they go into the theme
- `design/Reference Images/` — reference screenshots for each section
- `REDESIGN-DIARY.md` — every change, plus the launch checklist

The live site isn't touched during development. Work happens on a local copy built from an hPanel backup (`backup/` and `.local/`, both git-ignored). See `CLAUDE.md` for details.

## Design prototype (`design/ai-studio/`)

React + Vite + Tailwind v4, React Three Fiber, GSAP/ScrollTrigger and Lenis. It's a design playground: the WordPress theme stays PHP + vanilla JS, and features move across only once agreed.

What's in it:
- Page-wide WebGL wave background, light ("Etched Ivory") and dark ("Atmospheric Obsidian") themes with a toggle
- Anatomical 3D spine in the hero, turning with scroll (desktop gets an HD model, studio lighting and contact shadows; phones a lighter version)
- "Why Us" process: pinned WebGL liquid-ripple photo transition with a word-by-word reveal; sticky therapy stack with the site's therapy photos; cinematic team track; sliding testimonials with expandable reviews; smooth scrolling
- **3D Symptom Map**: a clinical clay body (Tripo, repaired by `scripts/prep-body.mjs`) with all 30 conditions from the live site's "Conditions Treated" diagram placed anatomically; picking one glides the camera there, washes the area in a pain-chart red and reveals the real bones underneath (196 BodyParts3D bones fitted by `scripts/build-skeleton.mjs`, loaded only when needed). An instant still image covers the load.
- **Services bento**: hand-drawn biomechanical diagrams, contextual tags, a real 3D-rendered knee on the Orthopaedic card
- **FAQ hub** (the live FAQ page verbatim), **clinic locations** (the three real branches), **booking** form with a live appointment summary (no backend: it hands off to the real booking page / phone), founder profile with a text entrance, minimal footer
- Real content from hhphysio.com is quoted verbatim. Still placeholder: the doctors on the team-outcome cards, and the panel copy for four symptom-map regions (marked `PLACEHOLDER` in `src/data/clinicData.ts`)

Run it:
```bash
cd design/ai-studio
npm install
npm run dev   # http://localhost:3000
```

Rebuilding the 3D assets (source models in `design/3D-Model/`; bone STLs from the [BodyParts3D STL collection](https://github.com/Kevin-Mattheus-Moerman/BodyParts3D)):
```bash
node scripts/prep-body.mjs "../3D-Model/human figure 3d model.glb" body-raw.glb
npx gltfpack -i body-raw.glb -o public/models/body.glb -cc -vpf -vn 10
node scripts/build-skeleton.mjs bones.json <stl-dir> body-raw.glb skeleton-raw.glb
npx gltfpack -i skeleton-raw.glb -o public/models/skeleton.glb -cc -vpf -vn 10 -si 0.05
```

Credits: the 3D spine, skeleton and knee render are derived from **BodyParts3D**, © 2008 Life Science Integrated Database Center (DBCLS), [CC BY-SA 2.1 JP](https://creativecommons.org/licenses/by-sa/2.1/jp/deed.en) (credited in the page footer; see `public/spine.LICENSE.txt`). Keep that credit in the real theme's footer at launch. Studio HDRI: "Studio Small 09" by Sergej Majboroda, Poly Haven, CC0.

## Preview on Vercel

https://healing-hands-psi.vercel.app shows the design prototype (`noindex`; forms don't submit). Deploy with `vercel --prod` from `design/ai-studio/` (`.vercelignore` keeps `.env*` files out of the upload).

Vercel can't run WordPress (PHP + MySQL), so the real site launches on Hostinger. The earlier static snapshot of the local WordPress site is still in `.local/preview/` if it's needed again.
