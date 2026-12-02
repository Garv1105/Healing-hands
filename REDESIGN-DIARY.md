# Healing Hands: redesign diary

The story of the hhphysio.com redesign, from beginning to end, with an exact record of what changed compared with the original site.

**How to use this file**
- **Rule:** the original content (text) and logo stay the same. Only the design changes. Anything added, removed, replaced or moved is logged here with the reason, so it can be reviewed or undone later.
- **Where the original lives:** `original-site/` is a full scrape of the live site taken on 2 Nov 2026, and is the reference for "what it said before":
  - `pages/*.md`: the text of every page
  - `site-wide.md`: header, menu and footer
  - `urls.csv` and `images.csv`
  - `brand/`: logo and favicons
  - `assets/`: all images
- **Labels used below:**

  | Label | Meaning |
  |---|---|
  | **KEPT** | Same wording as the original. |
  | **MOVED** | Same wording, shown somewhere else. |
  | **ADDED** | New on that page. Says where the wording came from. |
  | **REPLACED** | Different from the original. Says why. |
  | **REMOVED** | Gone, with the reason. |
  | **FLAG** | An existing problem on the original that we kept unchanged and that needs your decision. |

---

## Part 1: The story

### 1 Nov 2026: the crash and the audit
- **Updates broke the site.** Several outdated plugins and the PHP version (7.2) were updated, and the site crashed with a PHP error and login problems. By the time Claude looked, the site was loading again on PHP 8.0, and WordPress core was 7.1.4.
- **A restore was rejected.** Restoring an old backup would have brought back old plugins that crash on newer PHP, so it wasn't done.
- **A full read-only audit was done.** It found:
  - Old plugins with known security holes, mainly WPBakery 6.4.2 and Contact Form 7 5.4.2.
  - Slow uncached pages: about 1.3s before the first byte, and 1.6s for real visitors.
  - A 3.8 MB homepage carrying AdSense, an autoplaying YouTube video, and Kivihealth's old jQuery 2.2.4 and Bootstrap 3.
  - SEO issues: 27 pages without a main heading (H1), 68 page titles too long for Google, thin tag pages indexed, and duplicate posts competing for the same keywords.
  - Broken local business data (schema): Kivihealth's markup had a malformed image URL and covered only the JP Nagar branch.
- **The only change made on live: PHP went from 8.0 to 8.2.** It was checked first by scanning the plugin code, then all 127 public pages were re-tested with no errors. Switching back to 8.0 is one click in hPanel.
  - Note: after the switch, PHP's "display errors" setting was found turned ON. Recommendation: switch it off in hPanel.
- **Plugins changed in between without Claude:** Yoast, LiteSpeed, SiteOrigin, Click to Chat, Site Kit, Duplicate Post and Redirection were updated, either by you or by Hostinger's auto-updates. WPBakery and Contact Form 7 are still old.

### 1 Nov 2026: references and plan
- **Design references:**
  - A Figma file (`p2yQZFOi7lkAyzl7eltnKm`) and a Google Stitch project (`15595339657585637225`), both shared by you.
  - Decision: **Stitch is the main design reference and Figma is the backup.**
- **Platform decision: stay on WordPress and build a new lightweight theme. No move to Next.js/React.** Reasons:
  - The Hostinger Starter plan can't run Node.js.
  - Keeping WordPress keeps all existing URLs and the SEO data in the database.
  - The slowness comes from the theme, page builders and scripts, not from WordPress itself.
- **Workspace decision: the work happens only on a local copy on your PC, made from an hPanel backup.**
  - No staging site and no new domain.
  - The live site is untouched until launch.

### 2 Nov 2026: local copy
- **The local copy:**
  - You downloaded the hPanel backup (files + database, dated 1 Nov 2026 18:47 UTC) into `backup/`.
  - It runs on portable PHP 8.2 and MariaDB 11.8 inside `.local/` at `http://localhost:8080`. Nothing was installed on Windows.
- **Switched off on the local copy only:**
  - Outgoing email and outgoing internet calls.
  - LiteSpeed Cache, Site Kit, and WPCode (which holds AdSense and Google Tag Manager).
  - Hostinger's auto-updater.
  - Search engines are blocked.
- **The git repo was set up:**
  - Remote: `github.com/Garv1105/Healing-hands`.
  - `backup/` and `.local/` are git-ignored, because they contain patient leads and passwords.

### 2 Nov 2026: homepage, first version (superseded)
- **What it was:** a homepage built from the Stitch design. Stitch's own content was mostly invented:
  - doctors, addresses and phone numbers
  - "4.9★ / 1,400 reviews", "15,200 patients", "NABH certified", valet parking
  - patient stories
- **Fixes made at the time:**
  - All the invented content was swapped for real clinic facts.
  - Several sections were still newly written: a symptom explorer with 6 areas, a three-step approach, a mission statement, a "Why Healing Hands" grid, an FAQ and a call-to-action band.
  - The logo was a text wordmark.
- **Problems found while building it:**
  - **Online booking (Kivihealth) can't be shown inside a popup on hhphysio.com.** Kivihealth only allows itself and stavyadental.com to embed it. This means the "Appointment Details" popup on the live site shows a blocked page.
  - On phones, the header was 48px too wide, and the header shrinking on scroll made the page jump. Both were fixed.
- **Measured** (with caching set up like the live LiteSpeed): mobile performance 88–91, desktop 100, accessibility 100.

### 2 Nov 2026: your instruction, scrape and second version
- **Your instruction:** *the content should not change, the logo should not change; log every change in a diary.*
- **The live site was scraped** with `scripts/crawl-original.mjs`:
  - Plain page requests only, so no analytics or ads were triggered.
  - 494 URLs (436 pages, 10 redirects, 48 "page not found") and 213 images.
  - Saved to `original-site/`.
- **The homepage was rebuilt** with the original sections, order and wording, the original logo, and the Stitch look. See Part 2.
- **New finding: 48 broken blog links (FLAG).** Blog posts used to live at `/blog/<category>/<post>/` and now live at `/<post>/`.
  - The old addresses show "page not found" (404), and **71 pages still link to them**.
  - Fix at launch: one redirect rule (see Part 4).

### 2 Nov 2026: calmer, botanical background (design only)
- **References:** your reference mockup `design/Reference Images/reference-mockup.png` and the AI Studio draft (`github.com/Garv1105/Healing-Hands-Draft`, cloned to `design/ai-studio/`). Their text is placeholder or invented, so **only the look was used. No wording was taken from them.**
- **Background:**
  - Faint topographic contour lines.
  - Large see-through monstera, palm and eucalyptus silhouettes at section edges, slowly swaying.
  - A soft paper texture on the ivory background.
  - Hand-drawn leaf dividers that draw themselves on scroll.
  - Sections fade up gently as they come into view.
  - **All motion stops for visitors who turn off animations in their device settings.**
- **Cards:**
  - Services became full-photo cards with a dark-green fade, serif title, leaf icon and a thin gold line, like the reference.
  - "Why Us" and testimonial cards became frosted-glass cards with leaf-shaped (asymmetric) corners.
  - The hero photo and the About panel got the same leaf-shaped corners.
- **New colour:** a muted gold (`#A88F4E`), used only for small accent lines.
- **How it's built:** all artwork is SVG generated by `scripts/decor.mjs` into `assets/img/` (about 35 KB in total, ~12 KB compressed). It's placed with `hh_leaf()` and `hh_divider()` in `functions.php`, and the styles are in `src/main.css` (the "Calm background decor" block).
- **Content: no changes.**

### 2 Nov 2026: scroll story and body map (design + interaction)
- **Source:** two sections from the AI Studio draft, adapted into **existing** sections so nothing repeats. None of the draft's wording or claims were used.
- **"We Provide Top Quality Physiotherapy Treatment" became a scroll story:**
  - The 3 original paragraphs are 3 steps with a vertical line that fills as you scroll.
  - A pinned photo panel cross-fades between real clinic photos, with a progress ring and step pills.
- **"Treatment by Symptoms" got the Anatomical Region Selector:** a body diagram whose glowing hotspots match the original 4 symptoms.
- **Built with** about 60 lines of plain JavaScript in `assets/js/main.js`. No libraries were added.
- **Checks:** everything works without JavaScript, respects the reduced-motion setting, and was tested in a real browser on desktop and phone.

### 2 Nov 2026: AI Studio draft deployed on Vercel (not the real site)
- **Where:** your Vercel project `healing-hands` is linked to the GitHub repo `Garv1105/Healing-Hands-Draft`, which is the AI Studio draft (React/Vite).
- **Why the first build failed:** an npm package conflict. The draft's `package.json` pinned `esbuild ^0.25`, but its Vite 8 needs `^0.27` or newer.
- **Fix:** bumped `esbuild` to `^0.27.0`.
- **Kept out of Google:** added an `X-Robots-Tag: noindex, nofollow` header (`vercel.json`) and a `robots.txt` that blocks crawlers. The draft contains invented clinics and phone numbers that must not show up in search results.
- **Deployed** from `design/ai-studio/` with the Vercel CLI: production is at https://healing-hands-psi.vercel.app.
- **Not yet pushed:** the fix is only on your PC. Until it's committed and pushed to the draft repo, the next GitHub push will fail again.
- **This is not hhphysio.com.** The real site stays WordPress on Hostinger, because Vercel can't run WordPress (PHP + MySQL).

### 14 Nov 2026: 3D Symptom Map in the AI Studio draft (not the real site)
- **What changed:** the draft's SVG body outline in "Interactive Clinical Diagnostic Map" was replaced with a 3D quad-wireframe body (`src/components/SymptomMap3D.tsx`, React Three Fiber + drei). The 6 region buttons, the details panel and all wording stay the same.
- **Model:** `design/3D-Model/human anatomy 3d model.glb` (486 KB) was Draco-compressed to `public/models/human_anatomy_quad.glb` (164 KB) in sequential mode, so the quad face order survives and the true quad grid can be drawn (no triangle diagonals). The Draco decoder is self-hosted in `public/draco/`.
- **Interaction:**
  - the area under the pointer glows mint
  - 6 pulsing hotspots select a region
  - the camera glides to the chosen region (spine regions are viewed from behind)
  - slow auto-rotate, limited orbit with no pan and no wheel zoom, plus an orbit dial with 45° rotate buttons
- **Performance:** the map's code (31 KB gzip) loads only when the section is within 400px of the screen. It stops rendering once scrolled away, and reduced motion turns off auto-rotate and camera glides.
- **Added dependency:** `@react-three/drei` (draft only).
- **Hologram look (same day):**
  - glassy metallic core (`#021c13`, 40% opacity) with soft reflections from the hero's self-hosted studio HDRI
  - mint `#10b981` quad grid
  - Bloom glow (`@react-three/postprocessing`)
  - mint spotlight
  - dark radial-gradient backdrop
  - hotspots got a dark ring so they stay readable on the glowing body
- **Bug fixed:** the neck hotspot vanished because drei `<Html>` re-mounted its target. The fix gives all hotspots a fixed `portal`.
- **Grid method:** drei `<Edges threshold={15}>` was tested and **not** used. It keeps 11,238 lines and drops half the grid, while the real quad grid has about 20,700, and no angle setting separates quad edges from diagonals.
- **Hologram replaced by a clinical look (same day, your call: too glowy and sparkly):**
  - **Removed:** Bloom, the mint grid lines, the spotlight, the HDRI and `@react-three/postprocessing`.
  - **Body:** a matte clay anatomy figure (`#D8CDBE`) on an ivory backdrop, lit by built-in studio lights (no download) with a soft floor shadow drawn once.
  - **Selected region:** shown as a soft terracotta pain-chart wash (`#C8673F`) that fades in; hover gives a faint warm tint. Hotspots and the orbit dial were restyled for the light background.
  - **Model:** back to default Draco, 29 KB (quad face order is no longer needed). The map's code is 31 KB gzip again.
  - **Next:** a Tripo body (neutral A-pose) plus real bone meshes from Z-Anatomy / BodyParts3D for each region.
- **Tripo body + nodes from the original "Conditions Treated" diagram (same day):**
  - **Body:** Tripo Smart Mesh from our own front/back/left/right reference renders (`design/3D-Model/reference/`). `scripts/prep-body.mjs` drops the texture and welds the UV-seam splits, which removes a visible seam line. With Draco it is 30 KB (Tripo's file was 2.4 MB). A pin-hole on the upper back is hidden by rendering both faces.
  - **Content:** all 30 labels from hhphysio.com's `Conditions-Treated.webp`, word for word, original spelling kept ("Plantar Fascitis"). Each is a node on the body, on the same side as in the diagram, with spine conditions on the back.
    - They're grouped into 10 regions: the 6 existing ones plus 4 new ones (Head & Neurological, Chest & Mid Back, Elbow/Wrist & Hand, Calf & Lower Leg).
    - Back, Neck and Knee Pain show the homepage summaries verbatim with their "Know More" links.
    - Muscle Stiffness has no spot on the diagram, so it is a note under the map, with its original text and link.
  - **No new claims:** the new regions have only a name and a link to an existing draft service; nothing was written for them.
  - **Behaviour:**
    - Nodes snap onto the skin automatically and fade out when they're on the far side of the body.
    - Clicking a node (or the body) moves the camera to face it and updates the panel's "Conditions Treated" chips.
    - The booking note names the condition.
- **Camera polish (same day, your request):**
  - The pain wash is stronger and slightly larger (`#D4552B`, 90%).
  - The camera glide is now timed and eased (0.9–1.9 s). It orbits around the body the shortest way instead of cutting through it.
  - **Zooming back out:** a "Full body" button appears while zoomed. Tapping the selected point again or pressing Esc also zooms out, and tapping it again zooms back in.
  - Auto-rotate pauses while zoomed in on a point.
  - Tapping the selected condition chip, or the selected region button, in the side panel also zooms out or back in.
- **Body mesh repairs (`scripts/prep-body.mjs`):**
  - Tripo's open seams are zipped and the small leftover holes filled, so the dark hairlines under the chin and across the collarbones are gone (open edges went from 127 to 9).
  - The two "pipe-end" nubs under the chin (the neck tendons poking through the jaw) and the crumpled throat area are smoothed locally.
- **Anatomy check of node positions:**
  - **Jaw Problems** moved from the mouth corner to the jaw joint (TMJ) in front of the ear.
  - **Neurological Condition** and **Pediatric Conditions** moved off the ears to the sides of the skull.
  - **Carpal Tunnel Syndrome** and **Wrist Pain** moved to the wrist crease; they had been on the hand and thumb.
  - **Golfer's/Tennis Elbow** moved up to the actual elbow joint.
  - **Plantar Fascitis** moved to the bottom of the heel, which was never visible from the sole. **Heel Pain** moved slightly up the back of the heel.
- **Clinic locations corrected (AI Studio draft):**
  - The three invented clinics (Indiranagar, Sadashivanagar, Koramangala) are replaced by the real branches: **JP Nagar, Jayanagar and BTM Layout**.
    - Addresses, landmarks and lead physiotherapists come from each branch page, worded as there.
    - Hours and access come from `/physiotherapist-near-me-bangalore/`.
    - Phone: + (91) 888 - 444 - 7808.
  - The invented extras (Sunday hours, "suites", next-slot, glass highlight) were removed.
  - The fake phone and email in the footer and FAQ, and the hero's location stat and hours, now use the real details.
  - Images are unchanged (placeholders for now). The team cards still show placeholder doctors; only their clinic names were switched to real branches.
- **Founder section text entrance:**
  - It plays once on scroll-in, in this order: marker letter-spacing settles, the name rises word by word from a mask, the title un-blurs, the bio words sharpen in a ripple, the divider draws, then the links rise.
  - Reduced motion shows everything at once. The wording is unchanged.
- **Founder section:** I tried a scroll-linked "ink-in" (plus a portrait reveal and parallax). You preferred the first word-by-word entrance, so that came back, smoother:
  - Longer, overlapping easings: 1.4 s per word, against 0.9 s before.
  - A lighter 3px blur and a tiny lift, since big blurs and jumps on many small words read as jitter.
  - A slower name rise and a more relaxed sequence.
  - It starts when 20% of the section is visible. The portrait doesn't animate.
  - The large ghosted "H" watermark behind the founder's photo was removed at your request.
- **3D map loading, never blank (your request):**
  - **Stage 1, instantly:** a 19 KB still of the figure (`public/models/body-poster.webp`), rendered from the same 3D scene so it lines up exactly (checked side by side at desktop and phone sizes).
  - **Stage 2, about 1,200px before the section:** the 3D code and model download quietly in the background.
  - **Stage 3, about 300px before:** the live 3D starts and crossfades over the still once the figure is drawn.
  - **Model:** switched from Draco to meshopt (gltfpack `-cc -vpf -vn 10`): 120 KB with no separate decoder. Draco needed about 250 KB of decoder plus start-up time. `public/draco/` was removed.
- **Services bento: biomechanical iconography (your brief):**
  - **Tags:** a top-left tag on each card with its Lucide icon (✦ SKELETAL & JOINT / Bone, NERVE & COGNITIVE / BrainCircuit, ATHLETIC PROGRESSION / Activity, DEVELOPMENTAL / Baby, MOBILE RECOVERY / MapPin). They're descriptive labels, not clinic claims.
  - **Diagrams:** hand-drawn instead of sourced from SVGRepo, for one consistent style, no licence checks and sharpness at any size (`src/components/ServiceDiagrams.tsx`): knee joint, neuron and synapse, running gait on a biomechanics grid, growth-percentile chart, home-visit route map. They're inline SVG in `currentColor` with a constant 1.25px line, used as top-right watermarks at 20% opacity (40% with a soft glow on the featured card).
  - **Featured card:** Orthopaedic is deep forest green (`#1a3b2b`) with white text, permanently in its "active" look.
  - **Numbers:** 01–05 in monospace beside the arrow, with a hairline that extends on hover.
  - **Unchanged:** the entrance wave and cursor spotlight.
- **Services bento, refinement:**
  - **Orthopaedic card in dark mode:** now a deep green-to-black gradient that fits the dark palette; light mode is unchanged.
  - **Pills:** larger (11.5px) and high-contrast in every theme.
  - **Diagrams:**
    - 1.75px lines and much higher visibility
    - a two-tone medical palette: teal for structures, terracotta for the "problem" focus, matching the body map's pain wash
    - soft tonal fills on bones and cells
    - one subtle hover motion each: patella glides, a nerve signal runs down the axon, the force vector pulses, the growth curve draws itself, the route flows (off for reduced motion)
    - small-card diagrams sized to sit beside the pill, hidden at tablet widths
- **Diagrams restyled (your feedback: the colour version looked AI-generated and neon):**
  - They're now drawn like engraved anatomy-textbook plates: one ink colour per card, from the card's own text, at reduced strength.
  - Fine 45° hatching replaces the colour fills, and the glow behind the knee is gone.
  - The hover motions stay.
- **Index numbers:** 16px bold monospace in full ink, with a longer hairline and a larger arrow.
- **Colour version restored (you preferred it to the engraving style):** the two-tone teal and terracotta palette, tonal fills and the soft glow behind the knee are back. The bold numbers stay.
- **Pediatric Care diagram replaced:** a growth chart didn't say "children's physiotherapy". It's now motor milestones on one ground line: an infant sitting, then crawling, then a toddler walking with arms out for balance, linked by a progression arc with milestone dots that draws itself on hover.
- **Knee diagram redrawn to anatomy:** a right knee in front view, with the fibula on the outer side. It now has:
  - a rounded-triangular kneecap (apex down) between the quadriceps and patellar tendons, gliding on hover
  - uneven condyles (the inner one larger), plus cortex lines and spongy-bone hints
  - a tibial plateau with its central spines, the bump where the tendon attaches, and the fibular head
  - the menisci, the cruciates crossing in the notch, a cord-like LCL running to the fibula, and a broad MCL band running to the tibia
- **Featured card layout:** the text now keeps its own column (`sm:pr-60 lg:pr-72`) and the knee is centred vertically on the right, so they never overlap.
- **Small-card diagrams:** shown only from 1280px wide, because they crowded the pills at 1024px.
- **Index numbers:** a soft grey (`#7A877F`, or white at 70% on the green card) in semibold, instead of bold black.
- **3D map, real bones inside the body (step 2 of the plan):**
  - **Skeleton:** 196 BodyParts3D bones (skull, spine, ribs, pelvis, arms, hands, legs, feet) fitted inside the Tripo body by `scripts/build-skeleton.mjs`.
    - The scale comes from crown-to-heel height, the midline from the spine, and the depth from the lumbar spine.
    - The arms are rotated about the shoulder so the wrists land in the body's wrists; the legs are rotated about the hip so the ankles land in its ankles.
    - Simplified with gltfpack to about 90k triangles: `public/models/skeleton.glb`, 0.43 MB (0.36 MB gzipped).
  - **Reveal:** zooming in on a condition fades the skin to about 22% inside a soft window around the spot. Only the bones inside that window appear, tinted terracotta near the spot. Zooming out fades it all back.
  - **Inside of the body:** a darker clay layer is visible through the window, so it reads as a cutaway rather than a hole.
  - **Loading:** the skeleton downloads when the browser is idle after the map is ready, or on the first zoom-in. The first load is unchanged.
  - **Body mesh repair 3:** about 50 inward-facing triangles from Tripo were flipped (`prep-body.mjs`), because they showed as holes once the skin was see-through.
  - Credit is covered by the footer line.
- **Our Team, now a three-column sapphire card grid on the homepage (after `design/Reference Images/Our Team 2.png`):**
  - **Layout:** three cards per row from 768px (2 on small tablets, 1 on phones), with as many rows as there are doctors.
  - **Each card:** a monochrome square portrait, a serif name over two lines, and two muted lines for role and branch. The hovered or focused card turns full colour with a sapphire glow and a light-sapphire line (`src/components/TeamGrid.tsx`).
  - **Palette:** sapphire blue (`#0F52BA` family), for this section only; the rest of the site stays green. Light mode is a pale-blue version.
  - **Content:** the real 11-person team, verbatim. The heading is "Our Team", not the reference's "Specialists".
  - **Replaced:** the pinned "cinematic scroll" track, along with its GSAP code and `.hh-cine` CSS; it's recoverable from git. The per-card "Book Now" buttons went with it. Testimonials are unchanged. `team-grid.html` still previews the grid on its own.
- **Hero spine stays sharp when zoomed (your request):**
  - **Cause:** the canvas resolution was read once at load (`devicePixelRatio`, capped at 2×), so browser zoom and pinch-zoom only stretched the image.
  - **Fix:** `useZoomAwareDpr` in `KineticWave.tsx` tracks browser zoom (a re-armed resolution media query) and pinch-zoom (`visualViewport.scale`). It renders at density × zoom, rounded to 0.25 steps and capped at 3× desktop / 2.5× touch, and the GTAO pass re-sizes with it.
  - **Verified:** at 250% the canvas renders at a true 2.5× (845×2684 for 338×1074).
  - **Cost:** only while zoomed; the canvas is narrow and renders on demand.
- **Deployed to Vercel (14 Nov 2026, 17:03 IST):** production at https://healing-hands-psi.vercel.app (deployment `healing-hands-io95daefk`). Ready, all new assets served, `X-Robots-Tag: noindex, nofollow` and `robots.txt` still blocking search engines. This is the AI Studio draft only, **not hhphysio.com**. The code is still not committed or pushed to the `Healing-Hands-Draft` GitHub repo.
- **Booking, replaced with the "Dynamic Sanctuary Pass" (your brief):**
  - **Layout:** a 60/40 split.
    - **Left:** the form on frosted glass: branch capsules, pathway and specialist selects with custom chevrons, a 6-day date strip (Mon–Sat), a 2×4 time grid and underlined name/mobile/email fields.
    - **Right:** a sticky digital pass that fills in live: branch, pathway and specialist, "Mon, 16 Nov • 9:30 AM", and the patient's initials and name. It has an animated ECG line, perforation cut-outs on a dotted tear line, and a barcode watermark that changes with the request. "Ready to Reserve" turns solid glowing green once everything is valid.
  - **Themes:** dark mode follows the spec; light mode is the same layout in ivory.
  - **Pass redesigned (your feedback: the ticket didn't fit a physiotherapy site):** the ECG line, barcode, perforations and "Sanctuary Pass" are gone. The right column is now a calm **"Your appointment"** summary card:
    - a serif heading with a progress bar (n / 5)
    - a checklist of Branch, Treatment, Specialist, Date & time and Patient, each with a check once done
    - the chosen branch's real address and hours
    - a "Request appointment" button that becomes active once everything is valid, with "Prefer to talk? Call 888 444 7808" under it
  - **Real data only:** the three branches with their real hours (the time windows sit inside them: JP Nagar/Jayanagar 8–1 and 5–9, BTM 8–9).
    - **Specialists per branch** come from the team section roles plus each branch page's leads (JP Nagar/Jayanagar: Dr Vinayak Jyoti; BTM: Dr Fahad Shirwan and Dr Bini Monson). The draft's invented doctors are no longer used here.
    - **Pathways** are the five live services; prefills from the symptom map and clinic cards are mapped onto them.
  - **Honest submit:** this draft has no booking backend, so "Ready to Reserve" shows "Your request is ready" with call and booking-page buttons. It never claims a booking was made; the old form claimed "suite reserved… SMS & email itinerary sent". **At launch, wire it to the existing CF7 form.**
- **FAQ, replaced with a "Dynamic Tabbed Hub" (your brief):**
  - One compact frosted-glass box. The questions are pill tabs: a wrapping cloud on desktop, a single horizontal scroller with hidden scrollbar on phones.
  - The answer crossfades below a hairline divider, with a fixed minimum height so the box never jumps, and a 01/12 counter.
  - Dark mode follows the spec (forest glass `#0a150f`/60, a soft green ambient glow, a mint active pill); light mode is the same box in frosted ivory.
  - Accessible tabs: arrow keys, Home and End move between questions.
  - **Revised (your feedback: the pill cloud looked scattered and the answer felt secondary):** the box is now two panels.
    - On desktop, a numbered, left-aligned question list with a green bar and tint on the active one.
    - The answer is the focus: its own tinted panel stretched to full height, a "Question 01 / 12" label, the question as a large serif heading, and 18.5px body text with relaxed line height.
    - On phones the list becomes one swipeable row above the answer.
    - **Question list readability:** every question is now high-contrast (`#26352D` in light, slate-200 in dark, previously faded grey/slate-400) at 15.5px, with green numbers.
  - **Content now the live FAQ page, verbatim** (12 Q&As with their own links). The draft's six invented FAQs are gone ("sunlit Reformer suites", "GST invoices", "responds within 30 minutes"), and so is the invented side copy.
- **Founder text animation (your brief):**
  - The name, then the subtitle, slide up out of overflow-hidden masks (ease `[0.33, 1, 0.68, 1]`, 0.12 s stagger).
  - The paragraphs fade in from `blur(8px)` over 1.2 s after the heading.
  - The links fade up 0.1 s apart. On hover the arrow moves 4px right and turns `#10b981`.
  - Plays once at about 30% in view; reduced motion shows everything at once.
- **Pain highlight brighter (your request):**
  - A more vivid red (`#D4552B` → `#E8452A`), at full strength with a slightly wider spread, plus a soft self-glow so it stays vivid on the shaded side.
  - Zoomed in: the skin keeps some red right at the spot, and the bones are tinted at 85% (was 35%).
- **Footer redesigned (your feedback: it looked odd in both themes):**
  - It's minimal and transparent, so the page background and wave flow through like every other section. Hairline dividers, a serif wordmark, and small mono labels ("Explore", "Branches").
  - It's built from the site's standard ink, muted and line colours, so dark mode remaps it automatically.
  - Removed the invented copy: "three calm garden sanctuaries", "Pvt. Ltd." and "IAP-registered MPT specialists" don't appear on hhphysio.com. What's left: the clinic name, branches, phone, email, © and the anatomy credit.
  - Moved into its own component, `src/components/SiteFooter.tsx`.
- **Symptom map, placeholder copy for the 4 new regions (your request, "for now, I'll change later"):** Head & Neurological, Chest & Mid Back, Elbow/Wrist & Hand and Calf & Lower Leg now have the same panel sections as the others:
  - anatomical subtitle and summary
  - Common Presentations Treated
  - 60-Min Diagnostic Focus
  - Recovery Horizon and Mobility Benchmark

  It's written in the draft's tone, avoids clinic-specific claims (no stats, no named staff), and is marked `// PLACEHOLDER copy` in `clinicData.ts`. **Replace it before launch.**
- **Orthopaedic card: a real knee (option 2, credit line approved):**
  - **Source:** BodyParts3D right femur, tibia, fibula and patella (FMA24474, 24477, 24480, 24486; STL from the Kevin-Mattheus-Moerman/BodyParts3D GitHub conversion of the 2011 dataset).
  - **Render:** a scripted three.js render with smoothed normals, a bone-ivory material, soft studio light and soft shadows, front view turned 25° outward. Saved as a transparent WebP: `public/services/knee-joint.webp`, 10.5 KB.
  - **On the card:** it replaces the hand-drawn knee, and the bone shafts fade out at top and bottom via a CSS mask.
  - **Attribution:** this started as a line of small type on the card. At your request it moved off the card. It's now merged into the footer's existing credit line for the hero spine, which also comes from BodyParts3D: "3D spine & knee anatomy: BodyParts3D, © 2008 … DBCLS, CC BY-SA 2.1 JP". That's one line, with a link to the licence. The licence requires a credit somewhere on the site, so **keep it in the footer of the real theme at launch**. CC BY-SA also means this image is itself CC BY-SA.
- **Camera shake, the real cause (second fix):** the controls aimed the camera at the previous frame's target before the glide moved it, so every frame rendered a new position with a stale aim. The camera is now re-aimed (`lookAt`) right after each glide step.
- **3D map camera shake fixed:** OrbitControls' leftover damping and auto-rotate momentum was being added on top of the camera glide each frame. Damping is now off during a glide and restored right after, and each frame's step is capped so a slow frame can't jump the camera.
- **Touchpad scrolling:** now follows the fingers 1:1 (`LERP_TOUCHPAD` 0.3 → 1). Touchpads already supply smooth momentum, so the extra glide only made scrolling feel late. The mouse-wheel glide is unchanged.
- **Orthopaedic card, light mode:** lighter and calmer, a forest-to-sage gradient (`#2A5240` to `#43725A`, white text still at least 5:1 contrast). Dark mode keeps its deep green-black gradient.
- **Founder section:** animation removed at your request; the text is static.
- **Testimonials, dark mode only:** the centre card's background went from 85% to 95% opaque, and the neighbouring cards dim slightly more (65% to 58%, via `--hh-testi-near` in `index.css`).
- **Founder text, final version: editorial line-mask reveal.** One GSAP timeline plays once at about 30% into view:
  - the marker's letter-spacing settles
  - the name rises word by word
  - the title and each bio line glide up out of their own masks in a measured cascade
  - the divider draws, then the links rise

  Lines are measured with SplitType at play time, after fonts load. The split is kept afterwards, so nothing re-wraps, and is undone on the first window resize. Reduced motion shows everything at once.
- **Services bento (your pick, option 1):**
  - Cards "assemble" once on scroll-in, in a diagonal wave from the featured card. Each unfolds from its top-left corner while easing up from 96% scale, and its title rises out of a mask a beat later.
  - On hover (mouse and trackpad only), a soft mint light and a brighter border ring follow the cursor (`.hh-spot` in `index.css`).
  - Reduced motion shows both sections as they are.

### 26 Nov 2026: bento, locations and spine (AI Studio draft, not the real site)
- **Services bento, the hovered card becomes the active one (your request):**
  - Whichever card you hover or focus widens inside its row (flex-grow 1 → 2, animated) and takes the active look. Orthopaedic is active again when the pointer leaves the grid.
  - The active look is now your chosen **sapphire** (`#0F52BA` family, as in Our Team), replacing the forest gradient. Light mode uses a brighter sapphire and dark mode uses the Our Team gradient `#163A78 → #071433`, with `#7FB2FF` accents.
  - Desktop rows: [Ortho][Neuro] / [Sports][Pediatric][Home]. Phones stack the cards. File: `SpecializedServices.tsx`.
- **Founder profile: REMOVED from the page (your request).** `FounderProfile.tsx` is kept, unused. **To undo:** put `<FounderProfile />` back above `<TeamAndOutcomes />` in `App.tsx`.
- **Clinic locations, a scroll-synced card stack (your request):**
  - The section pins. Each screen of scroll brings the next branch card up over the previous one, which shrinks a little and dims on the same scroll range. Each card rests for a moment before the next one arrives.
  - A branch index on the left (01 JP Nagar / 02 Jayanagar / 03 BTM Layout) follows the card in view, and clicking a name scrolls to that card. Sapphire accents.
  - Phones, short screens (under 700px tall) and reduced motion: the three cards simply stack, with no pinning. The tab switcher is gone. File: `ClinicLocations.tsx`.
- **Hero spine, more realistic, with a scroll-following shine (your request):**
  - **Light mode:** real bone, warm ivory with a waxy sheen, a thin clearcoat and slight subsurface warmth. The discs are a separate, glossier, slightly blue translucent cartilage.
  - **Dark mode (your follow-up): the forest-green stone is back**, made more realistic. It's like polished stone: a wet clearcoat that catches the light, a faint mint sheen on the edges, and discs a shade deeper and glossier so each vertebra reads as its own piece.
  - The part of the spine in view gets a soft moving spotlight and a rim glow that slide down as you scroll. The glow is mint and stronger in dark mode, and warm in light mode. File: `KineticWave.tsx` (`FocusLight`, `withFocusShine`).
  - **Bone surface detail:** fine grain, small pores and colour mottling, generated in the shader in model space (the mesh has no UVs) and bump-lit so the grain catches light. Bone is the strongest, the discs smoother, the dark stone polished.
  - **Lighting:** the studio reflections are now Poly Haven's CC0 "Brown Photostudio 02" (large soft softboxes; `public/hdri/brown_photostudio_02_1k.hdr`). The old "Studio Small 09" file is removed.
  - **Dark-mode glow:** a slightly inflated halo shell around the spine, brightest on the stretch in view.
  - **Not done, needs your input:** a scanned or sculpted spine model. A good one comes from a licensed source (Sketchfab CC-BY, TurboSquid and the like) and needs your account and a licence check.
- **Sapphire is now the main colour of the whole draft (your request):**
  - Forest green became sapphire `#0F52BA` for buttons, fills and borders and navy `#0F2A5C` / `#0B1B3A` for text. Mint accents became light sapphire `#7FB2FF`. The ivory neutrals stay, and so does the dark-mode spine stone (your earlier request). 21 files were recoloured.
  - **Green version kept for comparison:** a frozen copy is in `design/ai-studio-green/` (it shares `node_modules` with the main copy and is gitignored), running at **http://localhost:3001**.
  - **Dark-mode readability fix (your report):** after the recolour, navy text sat on the dark page and the nav button was sapphire on light blue. Navy text now turns ivory in dark mode, the nav button is navy on light sapphire (about 9:1), and the dark-mode secondary tones and heading gradient are retuned to ice-blue.
- **Background lab (draft, your request):** five physiotherapy-born page backgrounds plus the current wave, switchable live with the "Background" pill bottom-left (or `?bg=`; the choice is remembered). Komorebi and Breath were dropped as too generic (your feedback). The options:
  - **Range of Motion:** goniometer protractors with 5° and 15° ticks; an arm sweeps through flexion and the measured angle fills in sapphire.
  - **Gait Lab:** motion-capture markers on a walking leg (hip, knee, ankle) with fading trajectory trails.
  - **Fascia:** myofascial fibres with a sliding sheen, relaxing as you scroll.
  - **Pressure Map:** pressure-plate isobars with a travelling load point.
  - **Ultrasound:** a dot field with a therapeutic-ultrasound ripple every 4 s, centred on the mouse (it follows the pointer like a probe) or on the spine on touch screens.

  Each is one full-screen shader over the same ivory or obsidian base, frozen under reduced motion. File: `Backgrounds.tsx`. **At launch:** keep the chosen background and delete the switcher.
  - **Four more, after research** (ui-ux-pro-max, plus physio sites such as Medbridge's motion-capture overlays and Sword Health's sensor feedback):
    - **Posture Grid:** a posture-assessment chart. A plumb line follows the mouse, and five landmarks (ear, shoulder, hip, knee, ankle) align as you scroll.
    - **Biofeedback:** EMG channels whose bursts follow how fast you scroll.
    - **Tissue Healing:** chaotic scar-tissue fibres at the top of the page realign into parallel collagen by the bottom.
    - **Kinetic Chain:** a joint-node mesh that the mouse pulls taut.
  - The switcher is now a compact "Background" dropdown, bottom-left.
- **Services bento shake fixed (your report):** the title size animated and the text re-wrapped on every frame while a card's width changed. Rows now have fixed heights, the text blocks fixed widths, and the title one size. The description fades in on the active card (and out first), so only widths animate.
- **10 inner pages redesigned (draft, your request):** About Us, Orthopedic, Sports, Physiotherapy at Home, Back Pain, Knee Pain, Dry Needling, Our Team, Contact Us, and the Jayanagar branch.
  - **Content:** word for word from `original-site/pages`, converted by `scripts/build-pages.mjs` into `src/data/pages.json`. Images are copied to `public/pages/`. Duplicate image captions and the site-wide sidebar and footer are dropped.
  - **Template:** `src/pages/InnerPage.tsx`, at the live URLs (for example `/services/sports-physiotherapy/`). It has a hero (breadcrumb, H1, opening paragraph, actions, photo), the article with a sticky "On this page" panel and branch card, related posts, and the full booking flow (prefilled for branch and symptom pages). Contact Us adds the clinic card stack. Long condition lists become chip clouds with "Show all".
  - **Navigation:** a draft "Pages" menu, bottom-left, on every page. Homepage links to these pages now stay local.
  - **Four layout options (your request), switchable live with the "Layout" dropdown** (or `?layout=`; remembered). All four use the same verbatim content:
    - **Editorial:** the hero with a photo, the article and a sticky side panel.
    - **Guide:** a full-width photo hero with the title over it, then the page as numbered chapters with a sticky reading rail that fills as you read.
    - **Split:** a pinned photo half that crossfades to each section's image while the article scrolls beside it.
    - **Bento:** a centred headline, a wide photo, then every section as a card in a dense grid. The first card is sapphire, long lists span the full width and photos get their own tiles.
  - Files: `src/pages/layouts.tsx`, `blocks.tsx` (shared renderers) and `LayoutPicker.tsx`.
- **v1 drafts zipped for sharing:** `design/healing-hands-drafts-v1.zip` (2.3 MB). Unzip and open `index.html`. Fonts and the video need internet.

### 28 Nov 2026: every page redesigned (AI Studio draft, not the real site)
- **Drafts cleared (your request):** the 19 HTML drafts, their build scripts and the v1 zip were deleted (~20 MB). Kept for ideas: `design/drafts/02-where-does-it-hurt.html`, `design/drafts/06-motion.html`, `design/drafts-v2/04-motion-study.html` (with only the files they use).
- **Ports:** :3000 runs this draft (`design/ai-studio`), :3001 the green copy. The process on :3000 was another project's Next.js server (`FMD - Copymd-replay`); it was stopped.
- **Homepage crash fixed:** the draft showed a blank page in Chrome. The clinic card stack (`ClinicLocations.tsx`) gave Motion scroll ranges below 0 and above 1, which the browser's native scroll timeline rejects. The first and last cards now use [0, 1] (their values never change). Same fix in the green copy.
- **Live site re-scraped** (read-only): 494 URLs, no new pages since 2 Nov; 86 files changed slightly (mostly image URLs now ending in .webp).
- **All 435 inner pages redesigned**, each page type with its own design in the homepage's style (sapphire, Playfair + Plus Jakarta, obsidian/ivory, glass cards). Full rationale, research sources and the type → design table: `design/ai-studio/PAGES.md`.
  - Types: 13 services, 10 therapies, 4 symptoms, 64 blog posts, 305 archives (blog pages, categories, tags, authors), 4 hubs, 6 branch pages, About, Team, Contact, Book, FAQ, 5 testimonials, Careers, 12 ad landing pages, 6 plain pages.
  - **Content:** word for word from `original-site/pages`, converted by `scripts/build-site.mjs` into one JSON per page (`public/content/`) and `src/data/site-index.json`; 175 images copied to `public/u/`. Same URLs and page titles as live.
  - **Layout options kept on 3 pages only (your request):** About Us, Sports Physiotherapy, Back Pain. "Layout" pill: Designed (default) / Editorial / Guide / Split / Bento.
  - **Navigation:** inner pages get real page links (Services, Therapies, Symptoms, Clinics, Team, Blog); the footer gets a Pages column and links to the three branch pages; the draft "Pages" menu is now a site map.
  - **Added (UI labels only, no new claims):** eyebrows ("Service 07 / 13", "Condition guide", "How we work", "In this guide"), reading time, "Get directions" (Google Maps search), "Show map" (map loads only on click), FAQ search, team branch filter, "Book at <branch>", WhatsApp buttons, newer/older post links, related posts.
  - **Moved:** the live "Our Approach" numbered steps on service pages are shown in a sapphire band above the article (same words).
  - **Removed:** the address / phone / email block on branch pages (the facts card shows the same details); the banner line "Best Physiotherapy Clinic in Bangalore - …" is no longer used as the symptom pages' opening (it stays in the body).
- **Test:** `node scripts/smoke.mjs` opens every URL and checks no script errors, no broken same-site files, one H1, and the live page title.
- **Found by the test, fixed:** with WebGL unavailable (blocked GPU, some phones), the whole draft went blank: three.js throws and React unmounted the page. A small `WebGLBoundary` now wraps the background, hero spine, symptom map (its poster image stays) and process section (dark backdrop stays), so only the 3D layer drops out. The smoke test runs with WebGL off to keep checking this.
- **Favicon:** the original site icon (`original-site/brand/cropped-logo-32x32.jpg`, 180px for Apple) was added; the draft had none.

### 28 Nov 2026: SEO audit of the live site (read-only, nothing changed)
- **Tool:** Claude SEO plugin (12 specialist agents) + today's crawl (494 URLs) + live sitemaps. Report: `hhphysio.com-audit/report/index.html` (published as a private artifact), findings per area in `hhphysio.com-audit/findings/`, a verdict for every URL in `findings/url-verdicts.json`.
- **Score ~54/100.** Why 494 URLs: ~150 real pages; the rest are 232 tag archives (201 with one post), 37 categories, pagination, thin extras, 48 dead URLs and 10 redirects.
- **Critical:** Kivihealth JP Nagar-only schema on 431 pages; branch menu links go through 2-hop redirects; 49 broken URLs (old /blog/<cat>/<post>/ links, a sitemap URL that ends in 404); unsafe health claims (Applied Physiology, Chiropractor, back-pain red flags); no clinician authorship; broken booking shortcode on the home-physio page.
- **Drift baseline** of 131 live content pages stored by the plugin: run `/seo drift compare` after launch.
- **PageSpeed (measured with your API key, 8 pages):** mobile performance 93–100 (LiteSpeed delays AdSense/GTM until first interaction, so lab scores flatter the site); real users: LCP 2.6 s (needs improvement), first byte 1.5 s; desktop CLS fails on Contact Us (0.67), Book Appointment (0.40), Our Team (0.31), Sports (0.28); accessibility 76–85. Score ~54/100. Key stored in `~/.config/claude-seo/google-api.json` (outside the repo).
- **Search Console (connected 28 Nov via a read-only service account, property https://hhphysio.com/):** 3,011 clicks in 16 months (~190/month, slowly falling). ~80% go to home, the 3 branch pages, the 3 contact-branch pages and Book Appointment. Tags and categories: 0 clicks. 46 of 65 posts: 0 clicks. Contact-branch pages earn 302 clicks, so their noindex verdict was reversed to keep.
- **Jayanagar warning:** Google kept the old redirecting URL `/bangalore/physiotherapy-clinic-in-jayanagar-bangalore/` for 16 months (309 clicks, #1 for "physiotherapy clinic in jayanagar") and switched to the `best-…` URL on 24 Nov 2026, which ranks ~38. Fix the menu/FAQ links to the new URL and recheck in 2–4 weeks.
- **Reserve with Google** sends visitors to `/book-appointment/?rwg_token=…`: the redesign must keep that URL working with query strings.
- **Not connected:** GA4 (no property ID).

### 28 Nov 2026: first SEO fixes applied to the LIVE site (your go-ahead)
Done through a WordPress Application Password (admin, REST API; key file outside the repo). Every item was saved before editing in `hhphysio.com-audit/live-changes/before/` so it can be restored exactly; scripts in `hhphysio.com-audit/live-changes/`.
- **Redirects (Redirection plugin):**
  - #4–#6: old `/physiotherapy-clinic-in-bangalore/…` URLs now go in one hop to `/bangalore/best-physiotherapy-clinic-in-<branch>-bangalore/` (were 2 hops).
  - #14: orthopaedic URL → `/services/orthopedic-physiotherapy-bangalore/` (was 2 hops).
  - #1–#2: black-fungus URLs → `/what-is-black-fungus-or-mucormycosis/` (pointed at a 404).
  - #10: disabled (not deleted); `/dos-and-donts-for-home-quarantine/` is live again (it pointed at a 404).
  - New: `/therapies/what-is-dry-needling/` → `/therapies/dry-needling-therapy/`.
  - New regex: `/blog/(category|tag|author|testimonial)/…` → the real archive; `/blog/<category>/<post>/` → `/<post>/` (query strings dropped; `/blog/` and `/blog/page/N/` untouched). Tested on 146 old URLs: 145 land on live pages, the last one is the restored quarantine post.
  - A first version of the regex mishandled `?query` and briefly returned 404 (as before the fix) for about 2 minutes; corrected and re-verified.
- **Links:** footer widget "Our Branches" (text-5) and the `/bangalore/` page now link straight to the final branch URLs (were redirect chains; this is the Jayanagar fix).
- **Yoast:** the 3 thank-you pages set to noindex (verified `noindex, follow`).
- **Booking:** the removed booking plugin's raw `[CP_APP_HOUR_BOOKING]` code on 5 pages (Physiotherapy at Home, Knee Pain Physiotherapy, Physiotherapy Near Me, Neck & Back Pain, Virtual Appointment) replaced with a "Book Appointment" link to `/book-appointment/` (your choice).
- **Health check after:** all 436 live URLs return 200 with complete pages and no PHP errors; PHP 8.2.36, WordPress 7.1.5, MariaDB 11.8; no plugin, theme or version was changed. Site Health warnings that were already there: automatic updates disabled in wp-config (`WP_AUTO_UPDATE_CORE` false) and an authorization-header note.
- **Still to do by hand:** LiteSpeed → Purge All (clears a few cached 404s from testing); ~~Yoast → Settings → Categories & tags → Tags → "Show tags in search results" off~~ (done by you, 28–29 Nov); revoke the `claude-seo-fixes` Application Password when the fixes are finished. Kivihealth schema stays until launch (hard-coded in the current theme).

### 29 Nov 2026: patient-journey copy on the top pages (AI Studio draft, not the real site)
You approved the content plan (approach B, spec `docs/superpowers/specs/2026-11-28-patient-journey-content-design.md`) and shared the ChatGPT chat. The chat confirmed the direction: a patient voice, the phases (with **Protect** in place of Settle after surgery, as on the live post-surgery landing page), condition and treatment names kept explicit, FAQs, and no unconfirmed figures.
- **How it works:** the new wording for each page lives in `docs/content/<page>.md` (same format as `original-site/pages/`). `scripts/build-site.mjs` reads that file instead of the scrape when it exists. Every other page keeps the original wording.
- **Facts not yet confirmed** (hours, access, fees, cancellation notice, home-visit areas and more) are written as `[[FACT:key|neutral wording]]`. The draft shows the neutral wording with a dotted underline. The list, with candidate values and two conflicts (2015 vs 2017; 2 h vs 4 h notice), is in `docs/content/FACTS.md`.
- **Changed titles, H1s and metas (old → new; restore from here if rankings drop):**
  - Homepage title: "Top Physiotherapists in Bangalore | Best Physiotherapy Clinic in Bengaluru" → "Physiotherapy Clinic in Bangalore | Healing Hands Physio". H1: "Best Physiotherapy Clinic in Bangalore" → "Physiotherapy in Bangalore that starts with what you want back." Meta: "We provide Quality Physiotherapy Treatment & Chiropractic Adjustments in Bangalore. Call us Now or Visit us to make an appointment." → new.
  - Home physio title: "Physiotherapy at Home Near You in Bangalore: Healing Hands Home Care" → "Physiotherapy at Home in Bangalore | Healing Hands". H1 kept. Meta new.
  - Contact-branch titles: "BTM Branch - Healing Hands Advanced Physiotherpay Clinic" and "Jayanagar Branch - … Physiotherpay Clinic" → "…Physiotherapy Clinic" (typo only; JP Nagar was already correct). H1 added (none before): "Healing Hands BTM Layout / JP Nagar / Jayanagar branch". Metas new.
  - Book Appointment: title kept; H1 added (none before): "Book an appointment"; meta new.
  - Branch pages ×3, Our Team, Sports Massage, /home-physiotherapy/: **titles and H1s kept exactly**; metas new (old values are in `original-site/pages/`).
- **New body copy:** the 3 branch pages (plan your visit, what we help with, first visit, who you'll see, four phases, a branch-tagged Google review quoted word for word from the live landing pages, FAQ), the 3 contact-branch pages, Book Appointment, Physiotherapy at Home, /home-physiotherapy/ (now a short "Book a home visit" page that points to the main home-physio page), Our Team (roster unchanged) and Sports Massage.
- **Removed claims:** Sports Massage "Eliminate Toxins"; branch-page "certified / state-of-the-art / world-class / cure"; the draft homepage's invented figures (18,400+ patients, 96.4% recovery, "60 min with an MPT lead", "garden rooms", Clinical Pilates), the symptom map's "recovery horizon" and "mobility benchmark" figures, and the quick-booking promise of "a confirmation SMS within 10 minutes" (now "we will call to confirm").
- **Homepage (draft components):** new hero, "Your first visit" story (Listen → Assess → Plan, replacing "Why Us"), a new **four-phases** section (`CarePhases.tsx`, the site's own phase wording), plainer section headings, a new 10-question FAQ (the original 12 stay on `/faq-page/`), and "Book an appointment" in place of "Book 60-Min Assessment" everywhere.
- **Renderer:** FAQ sections (an H2 containing "questions") show as accordions; FAQ answers on the homepage support fact slots.
- **Not done yet:** the symptom-map region texts are still the draft's technical wording (next: rewrite them in plain words); FAQPage and per-branch MedicalClinic schema come with the WordPress port. The branch facts card still shows hours from the landing pages, while the body copy uses neutral wording until you confirm them.

### 29 Nov 2026 (2): audit pages rewritten, reviews per topic, Merienda (AI Studio draft, not the real site)
Your requests: rewrite the symptom-map text; audit and edit every page the SEO audit keeps; use Merienda for testimonials; show only related reviews and posts on each page. **Paused halfway at your request. To continue, see `RESUME.md`.**
- **Symptom map:** all 10 body regions rewritten in plain words (`clinicData.ts` `SYMPTOM_REGIONS`). Removed: the invented "typical recovery horizon" and "mobility benchmark" figures, and the services the clinic doesn't offer ("Clinical Pilates", "Sports Biomechanics"). Each region now names the live site's real services.
- **Merienda:** now used for every patient quote (homepage testimonial cards, testimonial pages, review cards, quote paragraphs). It's loaded from Google Fonts on the draft; self-host it at the WP port.
- **Related reviews and posts:** `src/data/related.ts` collects the 15 real quotes on the live site, word for word: the 5 testimonial pages, the homepage and knee-page testimonials, and the 9 Google reviews on the landing pages. Each is tagged by topic and branch.
  - Service, therapy, symptom and landing pages show only matching reviews ("In their own words") and matching blog posts.
  - Branch pages show that branch's reviews. Blog posts show up to 2 reviews on the same topic.
  - The single quotes in the branch copy were removed, since the component shows them.
- **32 more pages rewritten** (`docs/content/`):
  - 12 services and the hub;
  - 9 therapies and the hub;
  - 4 symptom guides and the hub;
  - /bangalore/, About, FAQ, Contact, Careers.
  - **Titles kept.** All metas are new.
  - **H1 changes (old → new):**
    - pain management, balance, strength, geriatric, ergonomics, pre/post surgical, chiropractor, applied physiology, ultrasound, symptoms hub, About, FAQ: (none) → new H1 (see each copy file);
    - sports: (none) → "Sports Physiotherapy in Bangalore";
    - neurological: "What is Neurological Physiotherapy?" → "Neurological Physiotherapy";
    - electrotherapy: "What is Electrotherapy Modalities?" → "What are Electrotherapy Modalities?";
    - cold laser: "What is Cold Laser Therapy (Therapeutic Laser/ Cold Laser)?" → "What is Cold Laser Therapy?";
    - services: "Services" → "Physiotherapy Services";
    - neck pain and muscle stiffness: two H1s → one.
- **Audit fixes:**
  - The back-pain red flags (bladder or bowel, fever, weight loss) moved under "see a doctor urgently".
  - "Cure", "releases toxins", "boosts immunity", "anxiety and depression" (cupping) and the unsourced laser specs were removed.
  - Every therapy page now states contraindications and how strong the evidence is.
  - Every care page gained an FAQ and safe red-flag lines.
- **Owner decisions defaulted (overrule any):**
  - **Applied Physiology:** rewritten as a gentle complementary relaxation therapy (muscle testing, acupressure, reflexology). The disease-treatment, detox, chakra, flower-essence, tuning-fork and genealogy claims were removed.
  - **Chiropractor Treatment:** rewritten as physiotherapist-led spinal manipulation and mobilisation. The title is kept for search; X-ray and nutrition claims were removed.
- **Not done yet:** the blog posts (64), the virtual appointment page, /knee-pain-physiotherapy/ and the privacy policy meta. The smoke test hasn't been rerun since this round. All of it is listed in `RESUME.md`.

---

## Part 2: Homepage compared with the original

Original: `original-site/pages/home.md`. New: `wp-theme/healing-hands/front-page.php` → `template-parts/home/*.php`, with the wording in `inc/data.php`.

### Header (every page)
| What | Status | Details |
|---|---|---|
| Logo | **KEPT** | Same file `2021/01/logo-straight-min-e1626264330426.png`, same alt text. |
| Menu | **KEPT** | Same WordPress menu. The About Us dropdown keeps the same 7 links. |
| Phone `888-444-7808` | **KEPT** | Shown in the top bar and the header. |
| "JP Nagar · Jayanagar · BTM Layout" in the top bar | **ADDED** | The branch names from the original footer. |
| "Book Now" button in the header | **ADDED** | Label and target (`/book-appointment/`) copied from the original footer's "Book Now" button. |

### Hero (top of the homepage)
| What | Status | Details |
|---|---|---|
| Full-width banner `2023/02/Best-physiotherapy-clinic-in-Bengaluru.webp` (text "EXPERIENCE WORLD CLASS PHYSIOTHERAPY" baked into the image) | **REPLACED** | The banner's text is now real text in a pill label, "Experience World Class Physiotherapy". The image is now the original Jayanagar exercise-area photo, with its original alt text, from the Jayanagar branch page. **Why:** text inside an image can't be read by Google or screen readers, and the banner's blue graphic doesn't fit the new design. **To undo:** use the banner in `hero.php`. |
| Main heading (H1) "Best Physiotherapy Clinic in Bangalore" | **MOVED** | It was further down the original page (above Latest News). It's now the main hero heading. Same wording, and still one H1 on the page. |
| Paragraph "Healing Hands Advanced Physiotherapy Clinic is one of the best…" | **MOVED** | Copied from the original footer's About Us text, which also stays in the footer. |
| "Get a Call Back" form (Name, Email, Phone) | **ADDED** | It's the site's existing Contact Form 7 form "Physiotherapy Near Me" (ID 12654), already used on the "near me" landing pages. Same fields, same button, same emails, and the same redirect to the thank-you page. |
| Links under the form: "Book Now", phone, "WhatsApp Us" | **ADDED** | All original labels. "WhatsApp Us" was the floating WhatsApp button's label. |
| Two floating cards on the photo: "Physiotherapy in Bangalore" (JP Nagar · Jayanagar · BTM Layout) and "Physiotherapy At Home" | **ADDED** | Original headings, linking to the original pages `/bangalore/` and `/services/physiotherapy-at-home/`. |

### "We Provide Top Quality Physiotherapy Treatment"
| What | Status | Details |
|---|---|---|
| Heading and all 3 paragraphs | **KEPT** | Word for word. |
| "Expert Physiotherapists" and its YouTube video (`l7ARrWEA1jM`) | **KEPT** (behaviour **REPLACED**) | The original video autoplayed muted, adding about 1 MB to every visit. It now shows a thumbnail and plays only when tapped, via youtube-nocookie.com. It sits in a dark card right after the 3 steps. |
| Layout of the 3 paragraphs | **REPLACED** (design) | Shown as a scroll story with 3 numbered steps. |
| Step titles | **ADDED** (quoted) | Phrases quoted from each paragraph itself: "World–class Physiotherapy services at an affordable cost", "The treatment plan as per the patient needs", "Treat the entire root cause of your problem". |
| Step numbers "01 / 02 / 03" | **ADDED** | Design labels. |
| Step photos | **ADDED** | Original uploads with their original alt text: BTM Layout interior, Manual Therapy, Therapeutic Exercise. |

### Services
| What | Status | Details |
|---|---|---|
| Heading, 6 services (titles, descriptions, images, alt texts, links, order), "See all Services" | **KEPT** | |
| **"Chiropractor Treatment" description** | **FLAG** | The original text talks about *Pediatric Physiotherapy*, which looks like a copy-paste mistake. It's kept unchanged for now. Tell us the correct text, or approve: "Chiropractic adjustments to relieve joint and spine pain…" |
| "Physiotherapy At Home" link `/services/physiotherapy-at-home/` | **KEPT** (**FLAG**) | Same link as the original. It redirects to `/services/physiotherapy-at-home-near-you-bangalore/`. |
| Service photos on the cards | **REMOVED** (design) | Cards are now text-only glass panels (bento layout on a dark `#0d1512` band); titles, descriptions, links and order unchanged. Photos and alt texts remain in `inc/data.php` if we want them back. |
| Card layout | **CHANGED** (design) | 3-column photo grid → glassmorphic bento: Orthopedic Physiotherapy spans 2×2, the other five wrap it; whole card is the link; diagonal arrow nudges on hover. |

### Therapies
| What | Status | Details |
|---|---|---|
| Heading, 2 paragraphs, "See all Therapies", the 6 therapy names and photos | **KEPT** | Shown as a photo grid instead of a carousel. Not linked, as on the original. |

### Treatment by Symptoms
| What | Status | Details |
|---|---|---|
| Heading, 4 symptoms with their texts, "Know More" links, "Explore all", the "Conditions Treated" image | **KEPT** | Now shown as tabs, with one symptom's text visible at a time. All 4 texts are still in the page for Google. |
| Body diagram with 4 clickable hotspots | **ADDED** (design) | Neck, back, knee, and upper arm for Muscle Stiffness. The hotspots switch the same tabs as the pills. |
| Labels "Anatomical Region Selector" and "4 Clinical Zones" | **ADDED** | New design labels taken from the AI Studio draft. Remove them in `symptoms.php` if you'd rather not have them. |

### Why Us
| What | Status | Details |
|---|---|---|
| Heading and all 6 items | **KEPT** | Word for word. Icons are new design elements. |

### Our Team
| What | Status | Details |
|---|---|---|
| All 11 team members (order, names, roles, photos, alt texts) | **KEPT** | Shown as a "cinematic scroll" track (see below). |
| Layout | **CHANGED** (design) | Dark `#0d1512` band. Desktop (motion allowed): section pins and the cards slide sideways with the scroll; the centred card is full size/colour with a mint glow, the rest muted (smaller, faded, grey). Phones / reduced motion / no JS: normal full-colour swipe row. Arrow buttons removed. Layout after `design/Reference Images/Our team.png`. |
| "Book Now" button on each card | **ADDED** | Links to `/book-appointment/` (the site's existing booking target). The reference's "Specialists" heading, "Meet Our Medical Experts" line and "View Profile & Book" were not used (not original copy; no profile pages exist). |

### Physiotherapy in Bangalore
| What | Status | Details |
|---|---|---|
| Heading, 3 branches (names, photos, alt texts, links) | **KEPT** | Shown as tabs. |
| Address, phone and email under each branch | **ADDED** | Copied word for word from the original branch pages (`/contact-us/btm-branch/` etc.). |
| "Book Now" and "Map" buttons per branch | **ADDED** | "Book Now" goes to `/book-appointment/`. "Map" opens a Google Maps search for the branch address. |

### Latest News and Blogs
| What | Status | Details |
|---|---|---|
| Heading, both paragraphs, "Read all News", the 3 latest posts (date dd/mm/yyyy, title, short excerpt, "Read Post") | **KEPT** | Posts load automatically. |

### Client Testimonials
| What | Status | Details |
|---|---|---|
| The 3 testimonial graphics (PNG images with text inside) | **REPLACED** | Now text cards with the **exact words from each image's alt text**: Sheub Adnan, Jyoti, Latha. Same people, same wording, same order. **Why:** text inside images can't be read by Google or screen readers. The original images are in `original-site/assets/uploads/2024/02/`. |

### Footer (every page)
| What | Status | Details |
|---|---|---|
| About Us text + "Book Now"; Find Us (4 links); Our Branches (3 links); Give us a Call `+ (91) 888 - 444 -7808`; Send us a Message `HealingHandsBLR@gmail.com`; Follow Us (Facebook, Instagram, X/Twitter, LinkedIn, YouTube); "Copyright © 2023. All rights reserved to Healing Hands Advanced Physiotherapy Clinic"; `888-444-7808` | **KEPT** | |
| "Non Surgical Knee Pain Treatment in Bangalore" → thejointpro.com | **KEPT** (**FLAG**) | An external link to another website. If it isn't yours, it sends visitors and SEO value away. |
| Our Branches links | **KEPT** (**FLAG**) | They use old URLs that redirect to `/bangalore/best-physiotherapy-clinic-in-…/`. |
| "© 2023" | **KEPT** (**FLAG**) | Out of date. Should it show the current year automatically? |
| Background pattern `2021/06/footer_pattern.png` | **REMOVED** | The file no longer exists on live (404). |
| Scroll-to-top arrow | **REMOVED** | Not part of the new design. Can be added back. |

### Site-wide extras
| What | Status | Details |
|---|---|---|
| Click to Chat floating WhatsApp button | **REPLACED** | Now a theme button: "Book Now" + "WhatsApp Us", same number (918884447808). The plugin gets deactivated at launch; it also had security holes. |
| Kivihealth "Appointment Details" popup | **REMOVED** | It's broken on live, because Kivihealth blocks being shown inside hhphysio.com. All "Book Now" buttons go to `/book-appointment/`, the original target. |
| Kivihealth scripts in the header (jQuery 2.2.4, Bootstrap 3, widget CSS, JP Nagar schema) | **REMOVED** | Old, insecure and slow. The schema had a malformed image URL. It will be replaced by correct clinic data (schema) for each of the 3 branches. |
| AdSense / Google Tag Manager | Unchanged | Loaded by the WPCode plugin, not the theme, so they stay on live unless you decide otherwise. Turned off only on the local copy. |
| Fonts and colours | **REPLACED** | Stitch design: Playfair Display + Plus Jakarta Sans, forest green and ivory. This is design, not content. |

### 29 Nov 2026 (3): clinic facts confirmed, 3 core pages, first 6 blog posts (AI Studio draft, not the real site)
Your requests: do the remaining core pages and only 5–6 blog posts for now (tests at the end); apply the clinic's confirmed facts (owner email and the "package policies" Google Doc, 29 Nov).
- **Confirmed facts applied** (`docs/content/FACTS.md` updated):
  - **Fees:** ₹500 (Consultant Physiotherapist) / ₹800 (Specialist, Senior Consultant, Orthopaedic Surgeon) for consultation + assessment; treatment charged separately. Now on the 3 branch pages, Book, FAQ page and the homepage FAQ.
  - **Cancellation:** 2 hours' notice (the old FAQ's "4 hours" is gone). Full cancellation and package policy added to `/book-appointment/`, with two new FAQ-page questions (late cancellation, package validity).
  - **Since 2017:** homepage trust strip, About (lede and meta), founder bio. 2015 (old schema) is wrong.
  - **Homepage trust strip:** the four proof tiles are now 4.9★ Google rating, 980+ reviews, 12,000+ patients and Since 2017. Rating, reviews and patients stay as dotted "to verify" slots until checked against Google and clinic records. **Removed:** the tiles "3 clinics", "No referral", "1 clear plan", "4 phases" (that content is still elsewhere on the page).
  - **Home physiotherapy:** about 7–10 km around the clinics, dedicated home-care team; the clinic's suggested paragraph added to the home-physio service page. **Removed:** naming Dr Paul Vimalraj as the home-visit lead (in the copy and the team FAQ), since branch and role assignments aren't confirmed yet. His roster entry is unchanged.
  - **Qualifications:** Dr Vinayak Jyoti's confirmed list added to `/our-team/`, plus a general line on the team's BPT/MPT degrees. No other individual profiles until the clinic sends the list.
  - **Alternate phone 890 415 9259:** footer, Contact and Book pages.
- **Core pages:**
  - `/virtual-physiotherapy-appointment/`: H1 (none) → "Virtual Physiotherapy Appointment"; the `[CP_APP_HOUR_BOOKING]` shortcode replaced by call, WhatsApp and booking-page steps; who it suits, red flags, FAQ. Title kept; new meta.
  - `/knee-pain-physiotherapy/`: light edit; links to `/symptoms/knee-pain/` instead of repeating it. **Removed:** the unverifiable "Why choose us" tiles ("highly trained & certified", "Faster Recovery"), "cure", the booking shortcode and the branch/therapy/service lists. Title and H1 kept; new meta.
  - `/privacy-policy/`: meta description added (none → new). Body unchanged.
- **Blog posts (6 of 64):** osteoarthritis stages, World Arthritis Day, bike riders, lower back pain, sleep, cold drinks. Each has an answer-first intro, a "when to see a physiotherapist" section, safe red flags (where pain is discussed), internal links, an FAQ and a new meta. Bylines and dates kept.
  - **Claims fixed:** "physio can slow OA progression" (now: manages symptoms and function), "40% of people worldwide have arthritis" (removed), and on the cold-drinks post the unsupported claims (benzene "in bottles", "one can a week to reduce cancer risk", "one can a day causes high blood pressure", vitamin washout in an hour) replaced with cautious, sourced wording. "Cure" removed.
  - **Title change:** World Arthritis Day: "World Arthritis Day 2021: Arthritis – Causes, Prevention & Treatment" → "World Arthritis Day: Arthritis – Causes, Prevention & Treatment" (same for the H1). URL unchanged.
  - "Also Read" links now point at the current URLs instead of the old `/blog/…` paths.
- **Still open:** 58 blog posts, the AUDIT.md status table, the smoke test. MedicalClinic schema doesn't exist yet; at the WP port use `foundingDate` 2017 and both phone numbers.

### 30 Nov 2026: homepage made lighter, background and layout pickers removed (AI Studio draft, not the real site)
Your requests: make the landing page lighter before the WordPress port; keep the kinetic wave background; remove the background and layout options; keep the lab locally only, not migrated.
- **Hero photos:** the two Stitch hero JPGs (1.2 MB + 0.9 MB) are now responsive WebP (`public/img/`, 46–235 KB per size) with `srcset`, width/height, `fetchpriority="high"` and a homepage-only preload.
- **Branch cards:** **replaced** the Stitch stock photos with the real branch photos from hhphysio.com (JP Nagar, Jayanagar, BTM).
- **Removed:** the unused Stitch placeholders (the fake specialists "Dr Kavitha Rao / Arjun Menon / Meera Nair", the recovery-stage data and 9 JPGs, about 7.6 MB).
- **3D lighting:** the desktop studio HDR was downsampled 1024×512 → 512×256 (1.6 MB → 0.5 MB, about 0.3 MB compressed).
- **Backgrounds:** the wave is now the only background. The background switcher (homepage) and layout switcher (3 inner pages) were **removed** from the draft. They survive only as a local lab: `npm run dev`, then `?lab` (homepage background picker; layout picker on `/services/sports-physiotherapy/`). Production builds don't include them, and they are **not part of the WordPress migration** (`src/lab.ts`).
- **Left for the WordPress port:** about 470 KB of compressed JavaScript (React, three.js, motion, GSAP, Lenis). The vanilla PHP theme removes this by design.

### 30 Nov 2026 (2): SEO-audit content round: symptoms, therapies, About, homepage map, blog (copy files + WP theme; live site untouched)
Your request: check how many of the SEO audit's suggestions are left, then change the content the audit points at (therapies, symptoms, blog, homepage symptom map, About and other key pages). Planned with the claude-seo content checklist against `hhphysio.com-audit/findings/` (content, SXO, GEO, cluster).
- **Symptom pages (4), treatment first** (SXO finding: search results want treatment-and-booking pages, not explainers). "How we treat" **moved** up under the lede; a new line names the three clinics, home visits (about 7–10 km, confirmed) and "no referral needed". The explainer, red flags and FAQ follow, word for word. **H1 changes:** Back Pain → Back Pain Physiotherapy in Bangalore; Knee Pain → Knee Pain Physiotherapy in Bangalore; Neck Pain → Neck Pain Physiotherapy in Bangalore; Muscle Stiffness → Muscle Stiffness Treatment in Bangalore. Titles unchanged.
- **Therapy pages (10):** **added** a "Where it fits in your treatment" section with links to the matching symptom and service pages, the three branches and Book (the audit found 0 content links into these pages). It doesn't claim that every therapy is offered at every branch.
- **About:** **added** "Who you'll see" (Dr Vinayak Jyoti's confirmed qualifications, Dr Iba K, the team's degrees, link to the team page) and "What we treat" (links to symptoms, services, therapies and the FAQ).
- **Homepage symptom map:** "Know More" anchors **replaced** with descriptive ones ("Read our back pain guide" and so on); the "Often treated with" service names are now **links** to their pages (12 services and therapies), all in the server HTML.
- **Blog, theme level (all posts):** **added** a "Part of our guide to …" box linking each post to its topic hub (54 posts, from the audit's cluster plan via `scripts/export-hubs.mjs` → `inc/hubs.json`; the shoulder posts point at orthopaedic physiotherapy until a shoulder page exists). **Removed** the tag chips from posts (tags are noindex per the audit).
- **Blog, copy files (19 posts):** full rewrites of the 10 thin or stale posts (what is physiotherapy, remembering home exercises, easing knee pain, physiotherapy before surgery, wallet in back pocket, black fungus, Doctors' Day, Cancer Day, Food Safety Day, Physiotherapy Day). Targeted fixes on 9 more (sciatica, No Tobacco Day, Spine Day, sitting on a wallet, the two 10,000-steps posts, the two "importance of good posture" posts, the wellness checklist post). Every one keeps its byline line and publish date, gets a new meta description and an answer-first opening, plus links to its hub, red flags where pain is discussed, and an FAQ where it fits.
  - **Claims fixed:** "take steams" and home care for black fungus (now: see a doctor immediately); "persistent coughing leading to tuberculosis"; sitting on a wallet "could increase the risk of DVT or varicose veins" (**removed**); "10,000 steps is a recommended goal" (now: a popular target, benefits start earlier); "physiotherapy can eliminate your pain" / "prevent surgery" (now: works as well as surgery for some conditions, with when surgery is right); "Sciatica Cure" in a title.
  - **Removed:** the outside commercial links to thejointpro.com (knee post), the "Dr Ashwini T M" attribution (not on the team page), the keyword-stuffed "Advanced Physiotherapy for Pain Relief and Wellness" sentences, "!!" in a heading, and the comment threads (kept in WordPress, not in the copy).
  - **Sciatica post:** now credits Dr Vinayak Jyoti as the person demonstrating the exercises in the video; the WordPress author field is unchanged until launch (owner decision).
  - **Title and H1 changes (old → new):**
    - Sciatica title: "Sciatica Pain Relief Exercises | Low Back Pain Relief | Sciatica Cure" → "… | Healing Hands"
    - No Tobacco title: "World No Tobacco Day 2021: Facts and Tips - Healing Hands" → "World No Tobacco Day: Facts and Tips to Quit Smoking - Healing Hands"; H1 "World No Tobacco Day 2021: Facts and Tips" → "World No Tobacco Day: Facts and Tips"
    - Spine Day title: "World Spine Day 2021: Theme, History, Significance and Physiotherapy" → "World Spine Day: History, Significance and Physiotherapy for Your Spine"; H1 → "World Spine Day: History, Significance and Physiotherapy"
    - Doctors' Day title: "National Doctors' Day 2021: History and significance - Healing Hands" → "National Doctors' Day: History and Significance - Healing Hands"; H1 "National Doctors’ Day 2021: History and significance" → "National Doctors’ Day: History and Significance"
    - Cancer Day title: "World Cancer Day 2023: Close the Care Gap | Theme | Challenges" → "World Cancer Day: Close the Care Gap | Exercise and Rehabilitation"; H1 "World Cancer Day 2023: Close the Care Gap" → "World Cancer Day: Close the Care Gap"
    - Food Safety title: "World Food Safety Day 2021: History, Theme and Significance" → "World Food Safety Day: History, Significance and Food Safety Tips"; H1 → "World Food Safety Day: History, Significance and Tips"
    - Physiotherapy Day title: "World Physiotherapy Day 2021 | World PT Day: History and significance" → "World Physiotherapy Day | World PT Day: History and Significance"; H1 "World Physiotherapy Day 2021: History and significance" → "World Physiotherapy Day: History and Significance"
    - Home exercises title: "Best Ways to Remember Physiotherapy Exercise Routine - Healing Hands" → "Best Ways to Remember Your Physiotherapy Exercise Routine - Healing Hands"; H1 "… Routine !!" → "… Routine"
    - Posture correction post H1: "The Importance of Good Posture: How Physiotherapy Can Help in Posture Correction" → "How Physiotherapy Can Help Correct Poor Posture" (it duplicated /importance-of-good-posture/)
- **Not changed this round:** the other 40 "keep" posts. The audit keeps them as they are, and the theme now links each one to its hub. They still need the clinician-review and freshness pass in Part 3 of the audit. No URL or slug changed.
- **Not pushed yet:** the new copy files reach the local WordPress copy with the next `node scripts/wp-push.mjs` run (not run this round; you asked for lint only).
- **Pushed 30 Nov (later):** `wp-push --local` ran in the (3) round below, so this copy is now in the local WordPress copy.

### 30 Nov 2026 (3): clinic's website updates + the three remaining live-site fixes (local copy + launch kit; live site untouched)
Your request: the clinic's list of website updates (doctors, "Treatments we use", service order, Services and Symptoms menus with Home care), plus the last 3 "other live-site fixes" from the SEO audit (http→https redirect, security headers, curated llms.txt), then `wp-push` to the local copy. No deep tests or screenshots this round (you asked).
- **Doctors (clinic's instruction):**
  - **Dr Karthik Vasan** moved from Jayanagar to **BTM**: role "Consultant Physiotherapist - Jayanagar Branch" → "… BTM Branch" on the homepage team and team page; **moved** from the Jayanagar branch page list to the BTM one.
  - **Dr Iba K**: **added** "Consults at JP Nagar, Jayanagar and BTM Layout" (team page) / "Consults at JP Nagar, Jayanagar & BTM" (homepage). The team page filter now lets one person sit in several branches, so she shows under all three. Branch pages: "…, who consults at all three clinics, lead the team"; the JP Nagar page **gained** her line in its list.
  - **Dr Paul Vimalraj removed** (homepage team, team page; the "Home care" filter chip went with him). The smoke test's name list now checks Dr Karthik instead.
- **"Treatments we use" (homepage):** 3 cards → **4 cards** in the clinic's categories: Manual Therapy · Therapeutic Exercise & Rehabilitation · Advanced Manual & Soft Tissue Therapies · Electrotherapy & Advanced Modalities. Each has the clinic's technique list verbatim, an icon, a photo (original uploads) and a **new one-line description** (ours, no claims). Techniques that have their own page are links (strength and conditioning, dry needling, cupping, Kinesio taping, cold laser, ultrasound, PEMF). The intro line was **replaced** ("… and advanced techniques when they help.").
- **"Physiotherapy services in Bangalore" (homepage):** 5 cards → **8, in the clinic's order**: Orthopedic & Musculoskeletal Rehabilitation, Sports Physiotherapy & Injury Rehabilitation, Pre & Post-Operative Rehabilitation, Geriatric Physiotherapy, Ergonomics & Posture Correction, Strength & Conditioning, Preventive Physiotherapy, Neurological Rehabilitation. The orthopedic, sports and neuro texts are the originals; the others are the first lines of each page's copy. **Removed from this section:** Pediatric Care and Home Physiotherapy (still on the Services hub, in the footer, and Home Care is in the menu). **Preventive Physiotherapy has no service page**, so for now it links to the injury-prevention guide post.
- **Services menu:** the 13 flat links **replaced** by the clinic's five groups, each with its sub-items (Pain & Musculoskeletal Care · Rehabilitation · Sports & Performance · Posture & Ergonomics · Prevention & Wellness), plus **Home Care**. Every sub-item opens the closest existing page (no new URLs): e.g. "Recovery planning and progress tracking" → `/#phases`, "Return-to-sport support" → the runners' performance post, "Falls prevention" → geriatric. Applied Physiology, Chiropractor and Pediatric are no longer in the menu (Pain Management is now the first group's link); they stay on the Services hub.
- **Symptoms menu:** 4 links → the clinic's **12 patient-worded items** + "Not sure what's causing your symptoms? **Book an assessment**". Only Back, Neck and Knee have their own symptom page; the rest open the closest page (Shoulder → frozen-shoulder night-pain post, Hip → hip-pain post, Ankle and Foot → sports physiotherapy, Muscle/Joint/Sports Injuries → muscle stiffness, Post-Surgery → pre/post surgical, Numbness/Tingling/Weakness → neurological, Balance and Walking → balance training, Posture-Related → poor-posture post, Work-Related → ergonomics). **Open:** write proper symptom pages (common causes, when physiotherapy may help, how to book; never one fixed cause) for shoulder, hip, ankle and foot and the others, then repoint the menu.
- **Live-site fixes (all three now built; applied only at launch):**
  - **Security headers** in the theme (`functions.php`, `send_headers`): X-Content-Type-Options, Referrer-Policy, X-Frame-Options, `X-Powered-By` removed, HSTS `max-age=300` over HTTPS only. Checked on the local copy.
  - **Curated `/llms.txt`**: `wp-theme/healing-hands/llms.txt`, served by the theme. Lists all 3 branches with addresses, services, symptoms, therapies, booking and contact (Yoast's auto one had 5 pages and JP Nagar only).
  - **http→https in one hop**: `docs/launch/htaccess-redirect.conf`, to paste at the top of the live `.htaccess` at launch (the local copy runs on PHP's built-in server, so it can't be tested here).
- **Pushed:** `node scripts/build-site.mjs` + `node scripts/wp-push.mjs --local` (73 pages with new copy, including the (2) round).

### 1 Dec 2026: 9 new symptom pages, new About Us, smooth scrolling, Chiropractic + Applied Physiology retired, clinician review credits (local copy; live untouched)
Your request: write the 9 missing symptom pages, replace the About Us wording with yours, make in-page links scroll smoothly, remove everything chiropractic and applied-physiology, fix the audit's "no clinician writes or reviews any health content" (credit the relevant doctors, founder first), then update the docs and commit.
- **9 new symptom pages (new URLs; nothing renamed):** `/symptoms/shoulder-pain/`, `/symptoms/hip-pain/`, `/symptoms/ankle-foot-pain/`, `/symptoms/muscle-joint-sports-injuries/`, `/symptoms/post-surgery-pain-stiffness/`, `/symptoms/numbness-tingling-weakness/`, `/symptoms/balance-walking-difficulties/`, `/symptoms/posture-related-pain/`, `/symptoms/work-related-pain/`. Each follows the back-pain page: how we treat it (3 steps), what it feels like, **common causes (always several, never "one cause")**, when physiotherapy may help, when to see a doctor urgently (red flags; stroke warning on the numbness page), how to book an assessment, links to related posts and an FAQ. No clinic claims beyond confirmed facts (home visits within about 7–10 km). Written as copy files in `docs/content/symptoms__*.md`; `build-site.mjs` now builds copy-only pages and `wp-push` creates them as children of /symptoms/. The Symptoms menu, the symptoms hub (new "Not sure which guide fits?" section and meta) and `llms.txt` now point at them; their related reviews and posts come from new topic tags in `related.ts`.
- **About Us:** body **replaced** with your text (Our story, Our mission, How we work, What matters to us, Visit us), with links to the three branches and two button rows (Book an Assessment / Find a Clinic). H1 "About Healing Hands" → "About Us"; tagline "Helping you move better and get back to what matters" is the lede. Meta description rewritten (old: "…founded in 2017 by Dr Vinayak Jyoti to give Bangalore careful, goal-led physiotherapy at an affordable cost. Three clinics."). Title kept. **Removed:** the old Vision, Philosophy, Values, Who you'll see (credentials) and What we treat sections, and the Our Values graphic. One punctuation change: "one thing hasn't changed: good care…" → "…changed. Good care…" (a colon there would turn the line into a card). **Facts now published from your text:** "more than 12,000 patients" and "Open Monday to Saturday from 8 AM, with evening slots till 9 PM" (the homepage trust strip `HH_TRUST` is still empty).
- **Smooth scrolling:** any in-page link (cards, "On this page" lists, `#section` links) now glides to its section and stops below the sticky header; off for visitors who ask for reduced motion (`src/main.css`).
- **Chiropractic and Applied Physiology removed everywhere:** `/services/chiropractor-treatment/` and `/services/applied-physiology/` are **unpublished** (kept as drafts, so restorable) and **301** to `/therapies/manual-therapy/` and `/services/` (`docs/content/retired.json` → `inc/seo.json`; one hop, like the audit's other redirects). They are out of the menus, hubs, homepage data, sitemap and related-content data. Mentions removed from: BTM branch page (the "search for a chiropractor" line and link), Jayanagar branch page (link), manual therapy FAQ ("Is it the same as chiropractic?"), World Spine Day post ("The World Federation of Chiropractic has been conducting…" → "World Spine Day is held every year on 16 October."), the posture post ("physical therapist or chiropractor" → "physiotherapist"), the three noindexed "near me" pages ("Chiropractic Therapy" dropped from their therapy lists; copy files derived from the scrape for this). **Also removed, as asked ("anything"): Dr Vinayak Jyoti's "Diploma in Applied Physiology (Professional Kinesiology)" from the team page qualifications.** Put it back if you want his real credential listed.
- **Clinician review credits (audit E-E-A-T finding):** every blog post and every service, therapy and symptom page now shows **"Reviewed by"** in the byline and a **"Medically reviewed by"** box (photo, role, credentials, link to the team page), plus `reviewedBy` in the page schema. **Dr Vinayak Jyoti reviews by default** (all care pages and most posts: pain, posture, sports, exercise, joints, back and neck); **Dr Iba K** takes general-physiotherapy, women's-health and healthy-ageing posts (period cramps, what is physiotherapy, signs you need physio, sleep, osteoporosis, arthritis day, yoga, steps, exercise); **Dr Baijnath Agrawal** (Consultant Physician) takes nutrition and general-medical posts (food, cold drinks, weight loss, nutrition in healing, black fungus, cancer day, tobacco, food safety, quarantine, Doctors' Day). The visible author is now "Healing Hands team" instead of the marketing login, and the Article schema author is the clinic (the WordPress author field is unchanged). Rules in `inc/clinicians.php`. **Before launch each clinician must confirm they have read and agree with the pages credited to them.** Team cards now have anchors (`/our-team/#dr-vinayak-jyoti`).
- **Name check:** you wrote "Vikas Jyoti"; the site, team page and About all say **Dr Vinayak Jyoti**, so that is what is used.
- **Pushed:** build-site → export-related/home/seo → CSS → `wp-push --local`: 84 pages updated, 9 created, 2 unpublished. Checked with curl only (new pages 200 with one H1 and the reviewer; retired URLs 301; About renders the new copy). No deep tests or screenshots.

### 1 Dec 2026 (2): verified Google figures and hours, homepage trust row, glass bars, All Clinics cards, testimonial arrows, contact photo, Contact Form 7, merged posts (local copy; live untouched)
Your request, in order. Nothing was pushed to Vercel or live; checked with curl only (no screenshots, no long tests).
- **Diploma restored:** "Diploma in Applied Physiology (Professional Kinesiology)" is back under Dr Vinayak Jyoti on the team page.
- **Google figures (read from Google Maps' own embed, 1 Dec):** 4.9★ at all three clinics; JP Nagar 431, Jayanagar 231, BTM 353 reviews (1,015). **Coordinates** added to the schema for Jayanagar (12.9293187, 77.5822431) and BTM (12.9135886, 77.6031917); JP Nagar's old ones were about 1.9 km off and are **replaced** (12.9141945, 77.5789806).
- **Opening hours (from hhphysio.com's own pages):** JP Nagar and Jayanagar Mon–Sat 8 AM – 1 PM and 5 PM – 9 PM; BTM Mon–Sat 8 AM – 9 PM. Now **shown** on branch, contact, clinic cards and the side "Visit" card, added to the schema (`openingHoursSpecification`), and the 8 "call to confirm hours" placeholders in branch/contact/Bangalore copy are **replaced** with the real hours. Clinical-lead and access notes stay hidden (unconfirmed).
- **Not added:** star-rating markup (`aggregateRating`). Google ignores self-published ratings for local businesses and can penalise it.
- **Homepage trust row:** "No referral" **removed**; **added** "4.9★ Google rating at all three clinics", "1,000+ Google reviews…", "12,000+ Patients helped…" before "Since 2017". The small "No referral needed" line under the hero buttons is unchanged.
- **Top bar and therapy sub-menu:** less see-through, so scrolling text no longer collides (scrolled header 62% → 90% opaque with stronger blur; at top 60% → 80%; therapy switcher 84% → 94%).
- **All Clinics (`/bangalore/`):** the card grid is **replaced** with three full clinic cards stacked one under another, the same card as the homepage (shared `template-parts/blocks/clinic-card.php`).
- **Testimonials:** the big quote is now a row of all 5 testimonials with **left/right arrows**, a "1 / 5" counter and swipe. One H1 per page is kept.
- **Contact Us:** JP Nagar's photo was missing because it doubles as the page's featured image and was lifted out of the text; **put back** above its section.
- **Contact Form 7:** 5.4.2 → **6.1.7** on the local copy (old version saved in `.local/plugin-backup/`). 6.2.x needs PHP 8.3; the site (and live) runs 8.2. Both forms render; a real submit and the thank-you redirect are still to be tried.
- **Overlapping posts merged (6 retired, one-hop 301 each; kept as drafts, restorable).** Survivors chosen by Search Console traffic; each keeps its URL, title and byline and gained the other posts' useful points:
  - `/wallet-in-back-pocket-causes-health-issues/` → `/sitting-on-a-wallet-…/` (**added** pelvis/back mechanics and FAQ)
  - `/how-to-reach-10000-steps-a-day/` → `/what-are-the-benefits-of-walking-10000-steps-a-day/` (**added** "How to reach 10,000 steps")
  - `/importance-of-good-posture/`, `/good-or-bad-posture-…/`, `/posture-matters-…/` → `/the-importance-of-good-posture-how-physiotherapy-…/` (**added** good and poor posture signs, self-check, standing routine, sitting). The audit's cluster note suggested `/importance-of-good-posture/` as primary; it had 56 impressions against 501, so the other was kept.
  - `/the-hidden-dangers-of-poor-posture-…/` → `/how-poor-posture-causes-neck-pain-…/` (**added** wider effects, urgent warning signs, links)
  - **Dropped** as unsupported: posture "increases serotonin", wallet "restricts circulation" extras, "live a pain-free life".
  - Kept separate (different intent): desk-job posture, posture and mental health.
  - Links in other pages to retired URLs are rewritten to the survivor at build time.

### 1 Dec 2026 (3): stacked clinic cards, dark mode switch, clinic photo deck in the hero, preview redeployed (local + Vercel preview; live untouched)
- **Homepage clinics:** the pinned section with its numbered index is **replaced** by three full cards that stack over each other on scroll, the same effect as "Treatments we use". The heading stays; the 01/02/03 branch list beside it is **removed** (each card still shows its number). `/bangalore/` is unchanged.
- **Dark mode switch** (moon/sun) **added** to the top bar. Light is the default; the choice is remembered per visitor. The theme's dark styles were extended to articles, FAQ, booking form, hero panel, booking hub and service cards. Cards with photos and details stay white on the dark page. The logo is unchanged: in dark mode it sits on a white chip.
- **Hero:** the two images (the draft's stock-style "courtyard" and "hands-on care" pictures) are **removed**; **added** a stacked deck of 8 photos of the clinics (original uploads: BTM reception, gym and floor; Jayanagar reception, exercise and workout areas; JP Nagar exercise area and consultation room), each labelled with its branch, changing every 3.5 s. It pauses on hover and off-screen, and stays still for visitors who ask for reduced motion. The card caption "One-to-one care" is **removed**; the line "Hands-on care for relief, exercise for lasting change" now sits under the deck.
- **Preview redeployed:** https://healing-hands-psi.vercel.app (static, noindex; forms don't submit there).
- Checked with headless screenshots (desktop and phone, light and dark).

### 1 Dec 2026 (4): blog posts without a contents box use two columns (local + Vercel preview; live untouched)
- **Only the 17 posts with no "On this page" box** (fewer than 3 main headings) changed: the blank left column is **removed**; title, byline and photo now start at the left edge with the article (about 760px), beside one sidebar with the booking card and **3 related posts**. The related-posts row under the article is **removed** on these posts only (**moved** to the sidebar); patient reviews stay below. The other 41 posts are untouched. No wording changed.

### 2 Dec 2026: homepage team shown equally, laser and cupping wording (local only; not committed, preview not redeployed)
- **Homepage "The physiotherapists you'll see":** the black-and-white photos that turned to colour on one highlighted doctor are **replaced**: all doctors have colour photos and identical solid white cards, with darker name and role text for contrast (the old text sat on a half-transparent card and was faint). The hover spotlight script is **removed**; a card now just lifts slightly on hover.
- **Cold laser therapy, "What a session feels like":** the sentence "You and the physiotherapist wear protective glasses, because the laser must not shine into the eyes." is **removed** (the page still says laser is never used over the eyes).
- **Cupping, "How it is done", step 2:** "sliding cupping" **replaced** with "Dynamic Cupping".
- **Cupping, "Who should avoid cupping":** **added**: "Cupping can also leave round marks on the skin. They are harmless and fade within a few days, but if you would rather not have any, for any reason, just tell us and we will use a different treatment."

### 2 Dec 2026 (2): every clinic's map points at its own Google pin (local only; not committed, preview not redeployed)
- **Found:** the "Get directions" links and the map on each branch and contact page searched Google Maps for the clinic's name and address. Only BTM matched the real listing; JP Nagar and Jayanagar fell back to an address guess, which can show a nearby pin or a list.
- **Fixed:** each clinic now has one record (place ID, coordinates, label) in `inc/schema.php` (`HH_MAP_PLACES`), read from Google Maps. "Get directions" opens that clinic's own Google Maps page by place ID (JP Nagar `ChIJlbX7YHEVrjsRym48pfKydpM`, Jayanagar `ChIJWarJbUYVrjsRWsMcaAbIIt8`, BTM `ChIJKWHnJ-4VrjsRbXN0ToNCFL8`); the embedded map shows one labelled pin at the exact coordinates. Used on the 3 branch pages, the 3 contact branch pages and the Contact Us cards, and added to each clinic's schema as `hasMap`.

---

### 2 Dec 2026 (3): homepage opened up to prevention, BodyIQ "coming soon" teaser and waitlist (local only; live untouched)
Owner's brief: make the first impression welcoming to people who aren't in pain yet (posture, movement, prevention, long-term health) and introduce BodyIQ without selling it before launch. Proposal page: https://claude.ai/artifact/TGVvGnZjD98RjfTyCnbMFu. Owner picked "A's layout with B's promise" and all the BodyIQ recommendations. Dr. Vinayak Jyoti checked the health lines (2 Dec).
- **Hero, REPLACED:** H1 "Physiotherapy in Bangalore that starts with what you want back." → "Physiotherapy in Bangalore that gets you out of pain, and *keeps you moving well* for life." The supporting paragraph ("Sleeping through the night…") is **replaced** by three intent chips (I'm in pain / I'm recovering / I want to move better), each with its own line and second button (Find care for my problem → #symptoms; See the four phases → #phases; Meet BodyIQ, coming soon → #bodyiq). "Book an appointment", the photo deck, the 3D spine, the trust row and the phone line are unchanged. Wording: `HH_HERO_H1`, `HH_HERO_INTENTS` (`inc/data.php`); switch: `[data-intents]` in `main.js`.
- **BodyIQ teaser, ADDED** after the symptom map (`template-parts/home/bodyiq.php`, wording `hh_bodyiq()`): "Coming soon" label, headline, what it is, 4 benefits, an example result card (marked "Example only"), "Why it matters for life", the 10-step journey in 3 stages, the 4 pathways (Green / Yellow / Red / Doctor first) and the re-test loop. No price, date or booking. Wording comes from the clinic's BodyIQ assessor app.
- **Waitlist, ADDED:** a new CF7 form **"BodyIQ waitlist"** (local ID 15395), copied from "Physiotherapy Near Me" with the same recipients. Fields: name, phone, optional email. No thank-you redirect, just an inline thank-you. Entries are saved by CFDB7. If the form is missing, the section shows a WhatsApp button instead. "Physiotherapy Near Me" is **unchanged**.
- **Launch switch:** `HH_BODYIQ_LIVE` (false). Set to true at launch: the label becomes "New at Healing Hands", the button becomes "Book a BodyIQ visit", and the waitlist and header pill disappear.
- **Header, ADDED:** "BodyIQ · soon" pill on desktop (→ /#bodyiq).
- **Four phases, ADDED one line:** "Not injured? Your plan can start at Rebuild: we find and strengthen the weak links before they turn into pain."
- **Homepage FAQ, ADDED 2 questions** (`HH_FAQ_EXTRA`): "Do I need to be in pain to see a physiotherapist?" (2nd) and "What is BodyIQ and when can I book it?" (last).
- **Branch pages, ADDED one line** under the intro: "Not in pain? Come in to improve your posture, build strength or stay ahead of problems."
- **SEO:** the Yoast title and description are unchanged, there is one H1 that still starts with "Physiotherapy in Bangalore", and no URL changed. There's no /bodyiq/ page or BodyIQ schema until launch.
- **Checked:** home, a branch page and Contact Us return 200. Desktop and phone screenshots show no sideways scroll and no script errors. The chips switch the line and the button. A test sign-up was accepted and saved, then the test row was deleted (mail is off on the local copy, so it reported "mail_failed").

### 2 Dec 2026 (4): count-up trust row, "Verified" review badges, WhatsApp in the header and booking page, team cards and dark-mode contrast (local only; live untouched)
- **Trust row, ADDED motion:** 4.9★, 1,000+ and 12,000+ count up from 0 once the row comes into view (`[data-count]`, `main.js`). The HTML still holds the real figures for no-JS visitors, crawlers and reduced motion. "Since 2017" stays still, because a counting year reads oddly.
- **Review cards, ADDED "Verified" badge** at the bottom right (`hh_verified()`, `inc/care.php`): a green tick seal, "Verified Google review" or "Verified patient", the stars and "5/5". Used on homepage testimonials, every "In their own words" card (services, symptoms, therapies, branches, posts, landing pages) and testimonial pages. **Stars are real, not guessed:** the 9 Google reviews show 5★ on the live pages, and the 5 testimonial posts have `star_rating` 5 (`HH_REVIEW_STARS`, `inc/data.php`). **Kiran Agrawal has no rating anywhere, so that card gets the badge without stars.** The old star row on testimonial pages is **replaced** by the badge, with the same rating.
- **WhatsApp, ADDED:** a WhatsApp button in the header on every page (icon on phones and laptops, "WhatsApp" label from 1536px). It opens a chat with a pre-filled "I'd like to book" message. The booking page's small "WhatsApp us" text link is **replaced** by "Book on WhatsApp" and "Call 888 444 7808" buttons. The green is darkened (#128C4A) so white text passes contrast.
- **Header fit:** with the new button, "Book Appointment" spilled out of the bar. Now the "BodyIQ · soon" pill shows from 1536px, the phone icon is hidden at 1024–1279px (the number shows from 1280px), and menu spacing is tighter at 1024px. Measured at 1024, 1180, 1280 and 1440px (top and scrolled): everything sits inside the bar. On phones: theme, WhatsApp and menu buttons.
- **Team cards ("The physiotherapists you'll see"):** in dark mode the names were light text on white cards (invisible), and the section box stayed light under a light heading. Now each theme has its own colours (`.hh-team-box`, `.hh-team-card`, `.hh-team-name`, `.hh-team-role`): dark cards with light names in dark mode, white cards with navy names in light mode. **ADDED:** on hover or keyboard focus, a warm golden "bulb" light at the bottom centre. It is brightest in the middle of the bottom edge and fades out sideways and upwards, lighting only the lower part of the card. The border does not change (owner's request, 2 Dec; the first version's gold edge was removed). Both themes.
- **Dark-mode contrast check:** headings, eyebrows, ledes, quotes and team names on 14 page types were measured from their computed text and background colours (no screenshots), in both themes. **Fixed:** "What patients say" (1.3:1 → light heading in dark), testimonial quote text (4.2:1 → ~8:1) and the "On this page" label (3.1:1 → ~9:1). Remaining flags were checked and are fine: page titles use a light gradient fill in dark mode, and the open service card and "Your first visit" sit on a sapphire layer or a photo.

### 2 Dec 2026 (5): BodyIQ gets its own page, glass doctor section, wider hero heading, dark-mode fixes, testimonials arrows + Google reviews, services bento (local + Vercel preview; live untouched)
- **BodyIQ, MOVED to its own page.** The homepage keeps only the "coming soon" band: headline, what it is, 4 benefits and the example result card. Its buttons are "How BodyIQ works →" (to /bodyiq/) and "Join the waitlist" (to /bodyiq/#waitlist). The journey, pathways and re-test loop **moved** to the page, and the homepage waitlist form **moved** there too.
- **/bodyiq/, NEW page** (new URL; nothing renamed). Local page ID 15396. H1 "BodyIQ: a full movement check-up in Bangalore". Yoast title "BodyIQ Movement Check-up in Bangalore | Healing Hands" and a description. Template `template-parts/page/bodyiq.php`, wording `hh_bodyiq_page()`, all from the assessor app. Sections:
  - hero with the example card
  - "Most aches start years before they hurt" plus a "where it starts → where you feel it" chain (ankles, hips, upper back, deep neck muscles, calves)
  - "What BodyIQ checks": a six-area wheel diagram and one card per area with its tests and why it matters, plus daily habits and safety rules (step test waits if BP ≥160/100 or resting HR >100)
  - "How it works": the 10 steps in 3 stages with arrows
  - "Your result": a colour scale, 4 pathways, what you take home, and finding → home starter examples
  - "Check, practise, re-test": a loop diagram
  - planned versions (Core, Athlete, Active 55+, Women, Workplace)
  - 6 FAQs and the waitlist form
  - Header pill and homepage FAQ link now point to /bodyiq/. CF7 scripts load on this page.
  - **Needs Dr. Vinayak Jyoti's check (new health lines on this page):** the area "why" lines (grip strength and healthy ageing; aerobic fitness as a marker of long-term health; balance fading with age), the chain lines, and the FAQ answers.
- **Doctor section, ADDED glass effect:** soft colour orbs behind a frosted box and frosted cards (backdrop blur). Plain CSS, so it works in WordPress as is; browsers without blur get the old solid colours.
- **Hero, CHANGED:** the heading column is wider (7 of 12 columns, was 6) and the photo deck narrower (5 of 12, was 6).
- **Dark mode, FIXED:**
  - the "All therapies" chip bar on therapy pages (light text on a light glass panel)
  - the blog "On this page" list (the highlighted and hovered item was light-blue on a pale chip)
  - homepage FAQ label, numbers and counter (2.1–2.5:1)
  - badges on testimonial cards (which stay light in dark mode)
  - booking-card small print
- **Both themes, FIXED:** the selected body-map chip (dark text on blue), service-card numbers, the "Hands-on treatment" labels and "Choose your clinic". All checked from computed colours; text on photos or the sapphire layer was excluded.
- **Testimonials page, CHANGED:** the arrows sit on the left and right of the review instead of below it. **ADDED:** the 9 verified 5★ Google reviews already on the site join the 5 testimonials (14 slides, each reviewer once, letter avatar, "Verified Google review" badge). **Not done:** fetching new reviews from Google. Google loads them by script and doesn't allow reading them without a Places API key; nothing was invented. A second try with a headless browser (owner's request) also failed: signed-out Google Maps shows a "limited view" with no Reviews tab, and Google Search answers headless browsers with its "unusual traffic" captcha.
- **Preview:** `scripts/preview-snapshot.mjs` now also copies /bodyiq/ (it wasn't in the draft's page index, so the first deploy had it as a 404).
- **Services page, CHANGED:** the 11 service cards are a bento grid: 1 large (2×2), 2 wide cards with the picture beside the text, and 8 standard. No gaps on 4 or 2 columns.

### 2 Dec 2026 (6): ember orange highlights, BodyIQ in the menu, phone number out of the header, new doctor-card glow, blog search (local + Vercel preview; live untouched)
- **Ember orange, ADDED as the highlight colour** beside sapphire. Tokens are in `src/main.css`:
  - `--ember` #F07F2C for lines, dots and underlines
  - `--ember-ink` #B4500E for orange text on light, AA
  - `--ember-lt` #F59A47 on navy and in dark mode
  - `--ember-soft` #FDEBDB for tints
  - Rule: blue = action, orange = attention.
  - Used on: an orange underline under "keeps you moving well" in the hero; the ★ and + in the trust row; the "Soon" tag; BodyIQ's "coming soon" dot and label, journey and chain arrows, and loop arrows (were gold); the doctor-card hover light. The BodyIQ **Yellow** result stays yellow (it's a traffic light).
- **Header:**
  - **ADDED** "BodyIQ" to the main menu (before Blog), with an orange "Soon" tag from 1280px, and to the phone menu ("BodyIQ · Movement check-up"). The old "BodyIQ · soon" pill is **removed**.
  - **REMOVED** the phone number and phone icon from the top bar (the phone menu keeps its Call button). "Book Appointment" shows as "Book" at 1024–1279px.
  - Measured at 1024, 1180, 1280 and 1440px: everything fits.
- **Quick Booking card (bottom right), CHANGED:** "Call & Booking" became **"Call 888 444 7808"**; **ADDED** "WhatsApp us"; "Options" became "Book online". Contact Us already had the phone button, so it is unchanged.
- **Doctor cards, CHANGED hover:** the centred bulb is replaced by a warm rim light. A thin orange line along the bottom edge fades to both sides and widens on hover, with a soft wide glow over the lower card and a warm shadow under it. No border change.
- **Blog, ADDED search** on /blog/, categories and search results. Results appear as you type from a small built-in index of every post (title, summary, categories), so it also works on the static preview. Without JS it falls back to WordPress search (`?s=…&post_type=post`).
- **More orange (owner's request):**
  - Every section label (`.hh-eyebrow`, site-wide) is ember: #B4500E on light, #F59A47 in dark. Labels on sapphire panels keep their light blue, and the "On this page" label stays grey.
  - The homepage "✦ Book an appointment" and "✦ Before your visit" labels are ember too.
  - In the four phases, each "Phase N" label has an orange dot, and an orange line runs across the top of each card.
  - Checked home, a service page and the blog in both themes: all pass.
- **Contrast:** WhatsApp green darkened to #0F7A40 (white text 5.4:1). "Soon" tag text is #9A430A. BodyIQ "Starts here" labels are fixed in dark mode. /bodyiq/ and /blog/ pass in both themes.

### 2 Dec 2026 (7): heading descenders in dark mode, back-pain dot (local + Vercel preview; live untouched)
- **Fixed (dark mode):** the bottoms of letters like g and y were cut off in big headings ("Blogs", several on /bodyiq/). Dark-mode h1/h2 are painted with a gradient clipped to the text, the gradient only covers the heading's box, and with line-height 1.02 the descenders hang below it. The headings now get .15em bottom padding in dark mode (`src/main.css`). Checked by measurement on /blog/, /bodyiq/ and /symptoms/back-pain/.
- **Removed:** the blue dot on the body figure on the Back Pain page. The figure faces front, so a lower-back dot sat on the belly. The caption "Lower back · lumbar spine" stays (`template-parts/page/symptom.php`).
- **Services menu, REDESIGNED (owner chose option A; other menus unchanged):** three equal columns. Column 1 has the title, blurb, Prevention & Wellness, Home Care and "All services"; column 2 Pain & Musculoskeletal Care and Posture & Ergonomics; column 3 Rehabilitation and Sports & Performance. Group names go from 15 to 17px with an orange dot; sub-links from 13.5 to 15.5px, taller rows, darker text. File: `template-parts/blocks/menu-services.php`, with groups picked by label from `inc/nav.json`. Contrast passes in both themes.

### 2 Dec 2026 (8): founder's card line, shorter service cards, testimonials arrows at the screen edges, review snippets, darker dropdowns (local + Vercel preview; live untouched)
- **Team card, ADDED** a line for Dr Vinayak Jyoti (was blank): "Founder & Clinical Director. Leads the team at JP Nagar, Jayanagar & BTM". Facts from the Our Team page and `inc/clinicians.php` (role confirmed by the owner, 29 Nov). Edited directly in `inc/home.json`.
- **Homepage services, CHANGED:** cards are shorter (rows 310/285px, were 380/340px). Padding is tighter, the gap above the title is smaller, and the open card's description is held to 2 lines (the full text is on each service page). No title is clipped.
- **Testimonials page, CHANGED:**
  - From 768px the arrows sit at the screen's left and right edges, half-way down (they fade out once the reviews scroll away). Visible at load at 1280 and 1440px. On phones they stay beside the review.
  - "More from our patients" cards **ADDED** a 2-line quote and "Read full review →" (opens the full review). The quote was missing because the text was read before WordPress added paragraphs.
- **Dark mode, CHANGED:** dropdown menus and the phone menu are nearly solid (99% opacity, was 95%).

### 2 Dec 2026 (9): end-to-end test and smoke test (local + Vercel preview; live untouched)
- **Unit tests:** 36/36 pass. Three homepage tests were out of date and are **updated** to match what was already approved: the current hero H1, 12 FAQs (10 plus the 2 BodyIQ/prevention extras) and the trust figures verified on 1 Dec (4.9★, 1,000+, 12,000+). The test now also fails if an old unverified figure (980+, 1,400, 15,200, NABH) comes back.
- **Browser smoke test:** 25 page types (home, BodyIQ, services, therapies, symptoms, the 3 clinics, blog, a post, a category, a testimonial, contact, booking, about, team, FAQ, home care, careers, privacy, thank-you, 404) on desktop 1280px and phone 390px, light and dark. No JS errors, no failed requests, no broken images, no sideways scroll, one H1 each, and the dark/light choice holds on every page. Interactions pass: theme toggle, hero chips, count-up ending on the real figures, FAQ tabs, body map, the CF7 forms on home, /bodyiq/ (#waitlist) and booking, testimonial arrows, blog search, the JP Nagar map pin (CID), phone menu, WhatsApp and call links.
- **Fixed:** with a mouse, hovering a top menu opened it and the click that usually follows closed it again (it looked like it flashed shut). A mouse click now keeps it open; Escape, clicking outside or moving away still close it, and keyboard Enter still toggles (`assets/js/main.js`).
- **Link check on the preview:** 432/437 pages and 584 internal links/assets OK; the 5 failures are the known pagination pages that exist on live only.
- **SEO crawl of the local copy (`scripts/check-local.mjs`):** 393/437 match. Nothing new from the redesign. The rest are differences between the 1 Nov backup and live, which clear at launch because the live database stays: live has more posts (so "Page 2 of 8" vs "of 7" on archives, and the last archive page 404s locally); 5 noindex ad landing pages made on live after the backup (e.g. `/knee-pain-physiotherapy-bangalore/`); and the quarantine-post redirect that was disabled on live on 28 Nov is still on in the local database.
- **Checked, no change:** Contact Us has no form. The original page had none either.

### 2 Dec 2026 (10): Services, Therapies and Symptoms as grouped lists; BodyIQ band hidden; no salaries; review swipe on phones; DESIGN.md (local + Vercel preview; live untouched)
- **Services, Therapies and Symptoms index pages, REPLACED:** the card grids (photo, number, search title, 3-line search description and "Know More" on every card) are now **grouped lists** (option A of the draft https://claude.ai/artifact/6c2BxM5j5bAmwjaxLvH7kU, owner's choice). Each group has a plain heading and line; each row is a short name, one sentence and an arrow. A "Not sure which one fits?" strip with Book and WhatsApp closes the list. The H1 is smaller on these three pages (max 4.5rem, was 6.4rem). The intro, "How to choose" and the FAQ below are unchanged. The Clinics page keeps its clinic cards.
  - **Groups (checked against how physiotherapy is usually organised):** Services: in pain or injured (Pain Management, Orthopaedic, Sports); after surgery, a stroke or a nerve condition (Pre/Post Surgical, Neurological); children and older adults (Pediatric, Geriatric, Balance and Coordination); stay strong and prevent problems (Strength and Conditioning, Ergonomics and Posture); can't come to us (Home). Therapies: hands-on care (Manual Therapy, Sports Massage, Dry Needling, Cupping, Kinesiology Taping); electrotherapy and machines (Electrotherapy, Ultrasound, Cold Laser, PEMF); exercise (Therapeutic Exercise). Symptoms: neck, shoulders and back; hips, knees and feet; work, screens and posture; muscles and joints (injuries, stiffness, after surgery); nerves and balance.
  - **Short names, ADDED (these index pages only):** e.g. "Knee Pain" instead of "Knee Pain Physiotherapy in Bangalore", "Cold Laser Therapy" instead of "What is Cold Laser Therapy?". **SEO:** every page keeps its URL, title, H1, description and canonical; the link text still names the condition or service, and the group headings are now real H2s. **One-line descriptions, ADDED:** shortened from each page's own description, nothing new claimed (owner approved). Data: `HH_HUBS` in `inc/data.php`; a new child page not listed there still appears under "More".
- **Homepage, HIDDEN (not removed):** the BodyIQ band. Switch `HH_BODYIQ_HOME` in `inc/data.php`; the section file is untouched. The hero chip "Meet BodyIQ, coming soon" now opens the /bodyiq/ page (was the homepage section). BodyIQ stays in the menu and its page is unchanged.
- **Careers, REMOVED:** the salary lines (30K–40K, 20K–25K) from both job openings. Done in the theme (`template-parts/page/careers.php` skips "Salary" lines), so the live page content does not need editing.
- **Homepage reviews, FIXED:** swiping left or right on phones now moves to the next or previous review (there was no swipe handling; phones have no arrows). Vertical scrolling is unaffected.
- **DESIGN.md, ADDED** at the repo root (Impeccable `document`): the site's visual system written down from the theme's CSS, with the owner's choices: "The Calm Clinic", calm/clear/trustworthy, mostly flat. Sidecar `.impeccable/design.json`; design checker on (`.impeccable/config.json`; Plus Jakarta Sans and the icon font marked as intentional).
- **Checks:** unit tests 36/36; 34 hub rows all present once; contrast clean in light and dark on all three hubs; no sideways scroll at 390px; swipe tested with simulated touch.

### 2 Dec 2026 (11): new "Your first visit" photos, readable logo, tap-to-load 3D body map on phones (local + Vercel preview; live untouched)
- **"Your first visit" photos, REPLACED.** The old three were not the clinic's, one showed another clinic's logo on the therapist's top and one a sportswear logo. New photos, all from Unsplash under the Unsplash License (free for commercial use, no attribution required, edits allowed; none is an "Unsplash+" paid image):
  - Listen: physiotherapist talking with a patient at the parallel bars (unsplash.com/photos/B3qVNvZ0AHY).
  - Assess: physiotherapist examining a patient's knee (unsplash.com/photos/pbUWW-CBoqY). The small clothing-brand logo on his polo was removed (patched with the shirt's own texture).
  - Plan: physiotherapist guiding a first exercise with light dumbbells (unsplash.com/photos/inoZpsBQRqk).
  - Checked at full size for brands, uniforms and badges. Files: `assets/img/process/step1-3.webp` (1920px, 59–97 KB) and `step1-3-tall.webp` (a 960×1600 crop around the subject for portrait phones, 23–86 KB), served with `<picture>`.
- **Logo, CHANGED (owner's request: the text in the logo was unreadable).** The header used a 360×90 copy of the logo, so the tagline rendered about 4px tall and blurry. Now: the original hands mark, cut from the 1200px original (`assets/img/logo-mark.webp`, 12 KB), with the logo's own words set beside it as real text in its two blues: "HEALING HANDS" (14–18px) and "Advanced Physiotherapy Clinic" (9.5–11px, two lines). Dark mode uses lighter blues instead of the white chip. The words and colours are the original logo's; only the tagline is in sentence case so it stays readable when small. Header gaps were tightened slightly so everything fits from 360px to 1440px (measured).
- **3D body map on phones and tablets, ADDED (plan steps 1, 3, 5):**
  - Step 1: a "View in 3D" button on the still body image. Nothing 3D is downloaded until it is tapped (measured: 0 requests before the tap).
  - Step 3: phone ("lite") mode: no antialiasing, pixel ratio capped at 1.5, no auto-spin (it draws only while touched), about 30 fps, and the skeleton loads only when a region is opened.
  - Step 5: the button appears only on devices with WebGL2, 4+ CPU cores, 4 GB+ memory where the browser reports it, and no data saver or reduced-motion setting; others keep the still image.
  - Also needed for safety: vertical swipes on the model still scroll the page (tested), sideways swipes turn the body.
  - Files: `assets/js/main.js`, `src/3d/map.js` (rebuilt with `npm run 3d`).
- **Housekeeping:** stopped a leftover test proxy (port 8090) from the 30 Nov speed tests.
- **Speed and photo-quality findings (measured, recommendations given to the owner, not yet built):** homepage is 1.9 MB on a phone (0.67 s of main-thread blocking) and 5.3 MB on a laptop (2.4 MB of it is the desktop 3D: spine model 1.4 MB, lighting file 0.5 MB, three.js 0.57 MB; 1.7 s blocking; 4 canvases; ~30 blurred-glass layers). Six homepage photos are served smaller than they display (clinic photos at 390px for ~700px slots). jQuery (85 KB) still loads on the homepage. The homepage HTML is 314 KB before compression.

### 2 Dec 2026 (12): homepage speed: fewer blur layers, calmer wave, lighter desktop 3D, sharper blog cards, no jQuery (local + Vercel preview; live untouched)
Owner said "Go" on the speed plan (order 2, 3, 1, photo step 1, 4). Nothing visible was removed; the look stays the same.
- **Blurred glass, REDUCED (30 → 5 elements on the homepage):** blur is kept only where something floats over content (header bar, dropdown menus, the Quick Booking card, the phone drawer) and on the doctor section's glass panel (owner's request, 2 Dec). Removed from the hero text panel (it sat over the animated wave), the scroll fade overlays on Therapies and Clinics, the clinic badges, the FAQ and booking panels, the active review card and the ten doctor cards (blur on top of blur). Those panels are slightly more solid instead (`hero.php`, `therapies.php`, `clinics.php`, `clinic-card.php`, `faq.php`, `booking.php`, `team.php`, `src/main.css`).
- **Wave background:** phones draw one still frame (no animation loop); laptops animate at ~30 fps (was every frame) and pause while the full-screen "Your first visit" section covers it (`wave.js`, `data-wave-off`).
- **Desktop hero spine:** model simplified from 1.43 MB to 0.42 MB (64k triangles on the vertebrae, was 160k; `assets/3d/spine.glb`, licence note updated); the 512 KB HDR lighting file is replaced by three.js's built-in RoomEnvironment (no download); the per-frame GTAO ambient-occlusion pass is removed (the model's baked AO stays); pixel ratio capped at 2. `spine-hd.glb` and the HDR file are deleted from the theme.
- **Blog and related-post cards:** now `srcset` (768px, 1024px and full size) instead of always the 768px copy, so they are sharp on large screens and still light on phones (`hh_card_srcset()` in `inc/draft.php`).
- **jQuery, REMOVED from the front end:** the "Redirection for Contact Form 7" plugin's browser script (the only thing that needed jQuery) is no longer loaded; `main.js` follows the thank-you redirect itself. The plugin stays active for its server side. Its only actions here are "redirect" (forms 12654 and 14174, thank-you pages) and "save lead". Tested with a simulated "form sent" event: lands on the thank-you page.
- **Measured (median of 3 headless runs, old preview vs new):** laptop homepage download 5.3 MB → 3.7 MB; main-thread blocking phone 1.44 s → 1.07 s, laptop 2.27 s → 2.03 s; phone 1.82 MB → 1.72 MB. The graphics savings (blur, wave, spine post-pass) cannot be measured in headless Chrome (it does not paint frames); check on a real phone and laptop.
- **Photo quality, found (correct measurement):** several originals are smaller than the space they fill and need better source files from the clinic: Sports Physiotherapy (400px), About Us image (792px), therapy photos (750px: Dry Needling, Electrotherapy, Manual Therapy, Therapeutic Exercise), BTM branch photo (933px). (The earlier "6 blurry homepage photos" figure was a measuring mistake and is withdrawn.)

### 2 Dec 2026 (13): sharper phone 3D, spine clear of the trust figures, dark-mode spine lighting, phase-card shade (local + Vercel preview; live untouched)
- **Phone 3D body map, CHANGED:** after "View in 3D" it now renders with full antialiasing and up to 2× pixel density (was no antialiasing, ≤1.5×), so edges and corners are crisp. It still draws only while touched (no auto-spin, ~30 fps), so the extra quality costs nothing at rest (`src/3d/map.js`).
- **Homepage trust row, CHANGED (desktop with a mouse, where the spine loads):** the row now has a narrow empty centre column, so the spine no longer sits on "12,000+". Set in CSS from the first paint (`[data-proof]`, `src/main.css`), so nothing shifts when the spine appears. Phones, tablets and narrow screens keep the old layout.
- **Desktop spine in dark mode, IMPROVED:** dark mode now has its own lighting: lower exposure and reflections, a cool back light that traces the vertebrae edges, and a pale-blue rim instead of the warm one. It switches live with the theme toggle. Same model and passes, no extra download or render cost (`src/3d/spine.js`).
- **Four phases cards, ADDED:** a very soft, small ember shade just under each card's orange top line (`#phases .hh-card`, `src/main.css`).

### 2 Dec 2026 (14): Quick Booking card closed by default (local + Vercel preview; live untouched)
- **Quick Booking & Support Hub (bottom right), CHANGED:** it now starts closed (the round button) on every page. On the homepage it opens when the page loads at the top, closes by itself on the first scroll, and after that opens only when the button is clicked (once opened by hand it stays open until closed). Before: open on desktop, closed on phones. (`assets/js/main.js`, comment in `footer.php`.)

### 2 Dec 2026 (15): fade overlays back, solid active review card, wave background removed, smooth Quick Booking close, phase-card glow (local + Vercel preview; live untouched)
- **Scroll fade overlays, RESTORED:** the soft blurred fade on the Therapies and Clinics sections is back (owner's request; it had been removed in the speed round).
- **Homepage review cards, FIXED:** the centre (active) card was 85% opaque, so the side cards behind it showed through (their "Verified patient" badges and, in dark mode, their outlines). It is now fully solid; the side cards stay soft (`team.php`). Checked with before/after screenshots in light and dark.
- **Wave background, REMOVED** (owner: barely noticeable). `assets/js/wave.js` and its enqueue are deleted (in git history if ever wanted); the homepage test now checks it is absent.
- **Quick Booking card, CHANGED:** opening and closing now fade and slide (card ↔ round button, about 0.3 s) instead of switching at once; instant for visitors with reduced motion (`main.js`).
- **Four phases cards, CHANGED:** the orange top line's shade now rises above the card's top edge as a soft glow, like fog (replaces the inner shade from round 13).
- **Low-res photos:** prepared for upscaling (originals backed up in `.local/upscale-originals/`, not committed); not applied yet.
- **Tests:** unit tests 36/36 (booking-page test updated: the thank-you redirect now runs from `main.js`, no jQuery).

### 2 Dec 2026 (16): low-res photos upscaled with AI, lighter and wider phase-card glow (local + Vercel preview; live untouched)
- **Photos, UPSCALED (owner approved):** Real-ESRGAN (x4plus model, run locally), then resized to about 2× and lightly sharpened, saved over the original files with the same names and formats (so every page that uses them picks them up). Checked side by side: crisper edges, no invented artefacts.
  - Media library (`uploads/`): Sports-Physiotherapy.jpg 400 → 1600px (plus its .jpg.webp copy); About Us banner Untitled-design-3-1-e1636448457323.png 792 → 1584px; Dry-Needling…-1.webp, Electrotherapy-Modalities-1.webp, Therapeutic-Exercise….webp 750 → 1500px; …-BTM-Branch.webp 933 → 1600px.
  - Theme (`assets/img/therapies/`): manual-therapy, dry-needling, cupping-therapy 750 → 1500px.
  - Originals kept in `.local/upscale-originals/` (not committed). WordPress's smaller generated sizes of these images are unchanged.
- **Four phases cards, CHANGED:** the orange glow above the top line is lighter and spreads wider (`#phases .hh-card`, `src/main.css`).

## Part 3: Open decisions (need your answer)
1. **Chiropractor Treatment description:** fix the copy-paste mistake? (Services FLAG)
2. **© 2023:** keep it, or show the current year?
3. **thejointpro.com footer link:** keep or remove?
4. **Hero image:** keep the clinic photo, or bring back the original banner?
5. **Opening hours:** not on the original site. Add them only if you provide them. (Google rating: provided 29 Nov, shown as a slot until verified.)
6. **AdSense on a clinic site:** keep or remove? It slows pages and can show competitors' ads.

---

## Part 4: Launch checklist (grows as work continues)
**Only on the owner's "it's launch time". Nothing below has been done on live.** Order matters.
1. [ ] Owner sign-off on the local site (http://localhost:8080) and on the open items: unconfirmed facts in `docs/content/FACTS.md`, trust figures (`HH_TRUST`), 3D extras (not ported), Applied Physiology / Chiropractor decisions.
2. [ ] Content freeze for 1–2 days (no new posts or page edits on live).
3. [ ] Fresh hPanel backup (files + database).
4. [ ] Write the live mode of `scripts/wp-push.mjs` (REST + Application Password, GET-and-backup before every write) and review it with the owner; rehearse with `node scripts/wp-push.mjs --live --dry-run`.
5. [ ] Upload `wp-theme/healing-hands/` (includes the built CSS, fonts, images, `inc/related.json`, `inc/home.json`) and activate it. Rollback = re-activate Physio-qt.
6. [ ] Run the live content push (55 pages: new copy, H1s, Yoast descriptions, 5 Yoast title changes listed by the dry run; page-builder pages rebuilt). Rollback = `--restore` from the live backups.
7. [ ] Deactivate WPBakery and SiteOrigin (only after step 6, so no page shows raw builder code). Deactivate Click to Chat (the theme has its own WhatsApp button).
8. [ ] Update Contact Form 7 on live to **6.1.7** (done locally 1 Dec; 6.2.x needs PHP 8.3, so upgrade PHP first if you want it); submit the "Get a Call Back" form once and confirm the email and the thank-you redirect.
9. [ ] Check Appearance → Menus → Primary (the theme skips redirect hops anyway).
10. [ ] LiteSpeed → Purge All.
11. [ ] `node scripts/check-local.mjs --base=https://hhphysio.com` (titles, metas, canonicals, one H1, no shortcodes) and `node scripts/crawl-original.mjs` to compare with `original-site/`.
12. [ ] Google PageSpeed Insights on /, a service page, a branch page and a post (local Lighthouse with compression: home 93, others 95–99).
13. [ ] Search Console: submit the sitemap; check the Jayanagar branch URL again after 2–4 weeks.
14. [ ] Revoke the `claude-seo-fixes` Application Password when done; delete the Vercel preview project `healing-hands`.
15. [ ] Paste `docs/launch/htaccess-redirect.conf` at the top of the live `.htaccess`; `curl -sI http://www.hhphysio.com/services/` must show one 301 to `https://hhphysio.com/services/`. Rollback = delete the block.
16. [ ] Yoast → Settings → Site features → **llms.txt off** (removes Yoast's file so the theme's curated `/llms.txt` is served). Check https://hhphysio.com/llms.txt.
17. [ ] Check the security headers on https://hhphysio.com/ (`curl -sI`); a week later, if nothing broke, raise HSTS in `functions.php` to `max-age=31536000`.
18. [ ] The live content push must **create** the 9 new symptom pages (children of /symptoms/) and **unpublish** `/services/chiropractor-treatment/` and `/services/applied-physiology/` (the theme then 301s them). The local `wp-push` already does both; build the same into the live mode (step 4). Then submit the sitemap so Google finds the 9 new URLs.
19. [ ] Each credited clinician (Dr Vinayak Jyoti, Dr Iba K, Dr Baijnath Agrawal) confirms the pages credited to them in `inc/clinicians.php`.
20. [ ] The live content push must also **unpublish the 6 merged posts** in `docs/content/retired.json` (theme 301s them). Re-check the homepage review figures against Google that week.

21. [ ] **BodyIQ waitlist form:** on live, create a CF7 form titled exactly **"BodyIQ waitlist"** (copy "Physiotherapy Near Me": same mail recipients; subject `[_site_title] "BodyIQ waitlist"`; form: `Name [text* your-name autocomplete:name]`, `Phone [tel* tel-877 autocomplete:tel]`, `Email (optional) [email your-email autocomplete:email]`, `[submit "Join the BodyIQ waitlist"]`; no redirect). The theme finds it by title. Submit one test and check the email arrives.
22. [ ] **Create the /bodyiq/ page on live** (title "BodyIQ", slug `bodyiq`, empty content; the theme draws it). Meta: `_hh_h1` "BodyIQ: a full movement check-up in Bangalore", Yoast title "BodyIQ Movement Check-up in Bangalore | Healing Hands", Yoast description as on the local page. Check the name "BodyIQ" on the trademark register before launch.
23. [ ] **When BodyIQ opens for booking (later):** set `HH_BODYIQ_LIVE` to true; add the self-check from the proposal's option C and Service schema tied to the 3 clinics; add /bodyiq/ to `llms.txt`.
24. [ ] **Before removing jQuery's need on live:** in Contact → Redirection actions on live, confirm every form uses only "Redirect" (and "Save lead"). Any other action (popup, JavaScript, PayPal, API) needs the plugin's own script back (remove the `wp_dequeue_script( 'wpcf7-redirect-script' )` line in `functions.php`). Then submit each form once and check it lands on its thank-you page.
25. [ ] **Upload the 6 upscaled media files to live** (same paths, overwrite; originals of the live files are the same as `.local/upscale-originals/`): `2021/01/Sports-Physiotherapy.jpg` (+ `.jpg.webp`), `2021/05/Untitled-design-3-1-e1636448457323.png`, `2021/07/Dry-Needling-Healing-Hands-Advanced-Physiotherapy-Clinic-1.webp`, `2021/07/Electrotherapy-Modalities-1.webp`, `2021/07/Therapeutic-Exercise-Healing-Hands-Advanced-Physiotherapy-Clinic.webp`, `2021/07/Healing-Hands-Advanced-Physiotherapy-Clinic-BTM-Branch.webp`. Then LiteSpeed → Image Optimization: re-optimise or clear these images' WebP copies so the old low-res versions are not served.

---

## Part 5: Change log (newest last)
| Date | Change | Files |
|---|---|---|
| 2026-11-01 | Live: PHP 8.0 → 8.2 (only change ever made on live so far) | hPanel |
| 2026-11-02 | Local copy of the site from the hPanel backup | `.local/` (private) |
| 2026-11-02 | Repo set up; Stitch export saved | `design/stitch/`, `CLAUDE.md`, `README.md` |
| 2026-11-02 | Homepage v1 (Stitch content + real facts) | `wp-theme/healing-hands/` |
| 2026-11-02 | Full scrape of the live site | `original-site/`, `scripts/crawl-original.mjs` |
| 2026-11-02 | Homepage v2: original content, logo, order and the original "Get a Call Back" form. v1's newly written sections removed: three-step approach, mission, "Why Healing Hands" grid, FAQ, call-to-action band, 6-area symptom explorer, custom call-back form | `wp-theme/healing-hands/`, `inc/data.php` |
| 2026-11-02 | Calm botanical background and card restyle (design only, no content changes) | `scripts/decor.mjs`, `assets/img/`, `src/main.css`, `template-parts/home/*`, `functions.php` |
| 2026-11-02 | Scroll story (About) and Anatomical Region Selector (Treatment by Symptoms), adapted from the AI Studio draft | `about.php`, `symptoms.php`, `assets/js/main.js`, `src/main.css`, `inc/data.php` |
| 2026-11-02 | Static noindex preview of the local site deployed to Vercel (homepage + linked pages; form does not submit). Export kept in `.local/preview/` (not committed) | `.local/preview/`, Vercel project `healing-hands` |
| 2026-11-02 | README: added AI Studio draft, diary pointer and Vercel preview notes | `README.md` |
| 2026-11-13 | Services restyled as a dark glassmorphic bento (text-only cards; service photos dropped from the cards, content unchanged) | `template-parts/home/services.php`, `assets/css/main.css` |
| 2026-11-13 | Our Team: pinned "cinematic scroll" track with centre focus (GSAP + ScrollTrigger, desktop only; swipe row on phones) | `template-parts/home/team.php`, `assets/js/team.js`, `assets/js/vendor/`, `src/main.css`, `functions.php`, `package.json` |
| 2026-11-28 | Drafts deleted (3 kept for reference); live site re-scraped | `design/drafts*`, `original-site/` |
| 2026-11-28 | AI Studio draft: homepage crash fixed (clinic stack scroll ranges) | `design/ai-studio*/src/components/ClinicLocations.tsx` |
| 2026-11-28 | AI Studio draft: all 435 inner pages redesigned by page type; 3 pages keep layout options; smoke test | `design/ai-studio/` (`scripts/build-site.mjs`, `scripts/smoke.mjs`, `src/pages/*`, `PAGES.md`) |
| 2026-11-28 | AI Studio draft: WebGL failure no longer blanks the page (error boundary); original favicon added | `src/components/WebGLBoundary.tsx`, `App.tsx`, `HeroSection.tsx`, `SymptomExplorer.tsx`, `ProcessRipple.tsx`, `index.html` |
| 2026-11-28 | SEO audit of the live site (read-only) with the Claude SEO plugin; report + per-URL verdicts | `hhphysio.com-audit/` |
| 2026-11-28 | LIVE: redirect fixes, footer + /bangalore/ branch links, thank-you noindex, 5 broken booking shortcodes → Book Appointment link (all backed up; 436 URLs verified) | hhphysio.com via REST; `hhphysio.com-audit/live-changes/` |
| 2026-11-29 | AI Studio draft: patient-journey copy for the homepage + 11 top pages (approach B); copy files, facts register, FAQ accordions, four-phases section; invented draft figures removed | `docs/content/`, `design/ai-studio/scripts/build-site.mjs`, `src/pages/*`, `src/components/{HeroSection,ProcessRipple,CarePhases,SymptomExplorer,TherapyStack,SpecializedServices,ClinicLocations,TeamGrid,Testimonials,FaqSection,QuickBookingModal}.tsx`, `src/data/clinicData.ts`, `index.html` |
| 2026-11-29 | AI Studio draft: symptom-map copy, Merienda for patient quotes, topic-matched reviews and posts (`src/data/related.ts`), 32 more audit-kept pages rewritten (services, therapies, symptoms, hubs, About, FAQ, Contact, Careers); paused, see `RESUME.md` | `docs/content/`, `design/ai-studio/src/{data/related.ts,data/clinicData.ts,pages/*,components/SymptomExplorer.tsx,components/Testimonials.tsx,index.css}`, `index.html` |
| 2026-11-29 | AI Studio draft: clinic facts confirmed (fees, 2-hour cancellation + package policy, since 2017, trust strip, home-care radius, founder qualifications, alternate phone); virtual-appointment, knee landing, privacy meta; 6 blog posts rewritten | `docs/content/`, `design/ai-studio/src/{components/HeroSection,components/FounderProfile,components/SiteFooter}.tsx`, `src/data/clinicData.ts` |
| 2026-11-30 | AI Studio draft: hero photos → responsive WebP + preload, real branch photos on the location cards, Stitch placeholder images/data removed, HDR downsampled, background + layout pickers removed (local `?lab` only, not migrated) | `design/ai-studio/{public/img,public/hdri,src/lab.ts,src/App.tsx,src/pages/InnerPage.tsx,src/pages/LayoutPicker.tsx,src/components/{HeroSection,SanctuaryImage,KineticWave}.tsx,src/data/clinicData.ts,index.html}` |
| 2026-11-30 | WP theme port Task 1–2 (local only): local crawl checker; sapphire tokens; page types like the draft; one H1 per page (H1s inside old content become H2); every page renders via an article fallback; internal links skip redirects; alternate phone in the footer | `scripts/check-local.mjs`, `scripts/tests/`, `tailwind.config.js`, `wp-theme/healing-hands/` |
| 2026-11-30 | WP theme port Task 3 (local only): content-push script renders the new copy (53 pages) and rebuilds 6 page-builder pages from the scrape into local WordPress, H1 in `_hh_h1`, Yoast title only where changed, new metas; every page backed up first, `--restore` tested. **Replaced:** the removed booking plugin's code with a "Book Appointment" link (same as live, 28 Nov). Merienda self-hosted; YouTube loads on click | `scripts/wp-content.mjs`, `scripts/wp-push.mjs`, `scripts/wp/push.php`, `wp-theme/healing-hands/` |
| 2026-11-30 | WP theme port Task 4 (local only): designed service, therapy, symptom, landing and hub templates (sapphire steps band, therapy switcher, body figure, guide index, contents card); patient reviews and blog posts matched to each page's topic with the draft's own rules (quotes word for word) | `scripts/export-related.mjs`, `wp-theme/healing-hands/{inc/care.php,inc/related.json,template-parts/page,template-parts/blocks}` |
| 2026-11-30 | WP theme port Task 5 (local only): branch pages with address card (both phones, directions link), visit steps band and that branch's reviews; contact page with the three clinics; booking page with the original CF7 "Get a Call Back" form (thank-you redirect kept) and the cancellation/package policy; FAQ page as searchable accordions; team, about and careers | `wp-theme/healing-hands/template-parts/page/{branch,contact,book,faq,team,about,careers}.php`, `assets/js/main.js` |
| 2026-11-30 | WP theme port Task 6 (local only): blog post template (byline with date and "updated" date, topic chips, booking card, up to 2 on-topic reviews, related posts), testimonial pages (quote in Merienda, verbatim), archive headings without the "Category:" prefix | `wp-theme/healing-hands/template-parts/page/{post,testimonial}.php`, `functions.php` |
| 2026-11-30 | WP theme port Task 7 batch 1 (local only): homepage hero (the draft H1 and lede, responsive WebP photos with preload), "Your first visit", the four phases, the 10 homepage FAQs and "Plan your visit" with the original CF7 form. Proof strip shows only confirmed items ("Since 2017", "No referral"); rating/reviews/patients appear once verified (`HH_TRUST`). **Removed** from the homepage: the earlier theme's About, Why Us and News sections (not in the approved draft) | `wp-theme/healing-hands/{front-page.php,template-parts/home/,inc/home.json,inc/data.php,inc/care.php,functions.php}`, `scripts/export-home.mjs` |
| 2026-11-30 | WP theme port Task 7 batch 2 (local only): symptom finder (10 regions as accordions beside the body figure; 2D, the 3D map is still an open decision), "Treatments we use", "Physiotherapy services in Bangalore", the three clinics (real photos and addresses; hours and access left out until confirmed), the team roster and patient testimonials (verbatim, Merienda). **Changed:** the cupping card text drops "releasing the toxins" and "most effective", as on the rewritten cupping page. **Removed:** the GSAP team animation and its scripts (no animation libraries left) | `wp-theme/healing-hands/template-parts/home/`, `assets/img/{team,therapies}/`, `functions.php` |
| 2026-11-30 | WP theme port Task 8 (local only): the kinetic wave background as plain WebGL2 (3.7 KB gzipped, same shaders as the draft's light theme), on every page, starting after load; still frame under reduced motion; none without WebGL2 | `wp-theme/healing-hands/assets/js/wave.js`, `functions.php` |
| 2026-11-30 | WP theme port Task 9 (local only): MedicalClinic schema for each branch (real address, both phones, founded 2017, linked to the Organization; JP Nagar coordinates only; no opening hours until confirmed); Yoast Organization gets phone, email and founding year. The wrong Kivihealth "JP Nagar" block is gone (it was hard-coded in the old theme) | `wp-theme/healing-hands/inc/schema.php` |
| 2026-11-30 | WP theme port Task 10 (local only): speed pass (jQuery and form code only on form pages and never render-blocking, form-plugin CSS replaced by theme styles, wave starts on first interaction, icon boxes fixed, body font `optional`: local Lighthouse mobile 92–96 on inner pages, home 84 → 93 with compression like LiteSpeed; CLS 0); floating Book bar hides over page heroes; homepage Yoast title/meta added to the push; `--live --dry-run` launch rehearsal; launch checklist rewritten. **Fixed:** 9 copy files edited on 29 Nov had Windows line endings, so their header (URL, meta…) showed as body text in the draft and locally; both build scripts now normalise line endings and the crawler flags any leak | `wp-theme/healing-hands/`, `scripts/`, `design/ai-studio/scripts/build-site.mjs`, `docs/content/home.md` |
| 2026-11-30 | WP visual match, steps 1–4 (local only; the owner said the first port looked "way too different" from the approved draft; option b: 3D on desktop only). Theme CSS moved to Tailwind v4 with the draft's own stylesheet copied in (`src/draft.css`), so templates now reuse the draft's exact classes. Header, footer, support hub and every homepage section were **rebuilt from the draft's markup**: hero, divider, first visit (scroll-scrubbed acts; WebGL melt still to come), four phases, symptom explorer (still body image; 3D map still to come), therapy card stack, services bento with the draft's diagrams, pinned clinic stack, team grid, sliding testimonials, tabbed FAQ, booking. **Kept on purpose:** original logo instead of the draft's wordmark; no dark-mode toggle; trust figures (rating, reviews, patients) still hidden until verified; clinic hours, access and lead clinician hidden until confirmed (`HH_CLINIC_DETAILS`). **Changed:** booking uses the real CF7 form (name, email, phone) in the draft layout, because the draft's branch, date and time pickers had no backend; the support hub buttons call the clinic and open the booking page; the floating Book/WhatsApp pill is **replaced** by the draft's support hub; the paper grain is **removed** (not in the draft) | `wp-theme/healing-hands/`, `scripts/export-home.mjs`, `scripts/compare-visual.mjs`, `package.json` |
| 2026-11-30 | **Shareable preview** (owner's request, an exception to "no staging site": read-only, nothing on hhphysio.com changes). A static snapshot of the local WordPress copy (436 pages + 454 files) replaces the React draft at https://healing-hands-psi.vercel.app. Search engines are kept out (`noindex` on every page, `X-Robots-Tag`, `robots.txt` Disallow) so it can't compete with hhphysio.com. The 5 ad landing pages and the old quarantine post (live-only) redirect to hhphysio.com. The call-back form can't send from a static copy. End-to-end check: 436/436 pages, 841 links and files, 0 broken; 15 page types × desktop and phone, no script errors. **Fixed:** the service-page photo glow made phones scroll sideways. Refresh: `node scripts/preview-snapshot.mjs <dir>`, then `vercel deploy --prod` from that dir, then `node scripts/check-preview.mjs <url>` | `scripts/preview-snapshot.mjs`, `scripts/check-preview.mjs`, `template-parts/blocks/hero.php` |
| 2026-11-30 | WP visual match step 6 (local only): **every inner page type rebuilt from the draft's templates**: service, therapy, symptom, landing, branch, contact, book, post, hub, FAQ, team (branch filter), about (numbered chapters), careers (job cards), testimonial, blog/category/tag/author/search archive, plain pages, 404. Article text now styled like the draft (check-mark lists, card grids, quote cards, FAQ rows); consecutive "Lead: text" paragraphs become a card grid (content re-pushed locally). **Kept on purpose:** hours, access and lead clinician still hidden (`HH_CLINIC_DETAILS`); booking keeps the real CF7 form. **Changed:** the FAQ page no longer shows the category headings (as in the draft); branch photos move from the article into a photo mosaic. **Fixed:** the service "How we work" band swallowed the section above it | `wp-theme/healing-hands/`, `scripts/wp-content.mjs` |
| 2026-11-30 | **SEO audit applied in the theme** (owner: "keep only pages which work, are necessary and won't harm SEO"). No URL deleted, no slug changed. 307 low-value URLs (232 tags, 44 thin categories, 12 author pages, 3 thank-you pages, 5 thin testimonials, `/treatment/`, ad and "near me" landing pages) → `noindex, follow` and out of the Yoast sitemap (tags and authors by rule, so new ones too); the 138 keep / keep-improve URLs stay indexable (checked: 0 wrongly noindexed). 48 broken old URLs (`/blog/<category>/<post>/`, `/therapies/what-is-dry-needling/`) → one-hop 301, only where WordPress would 404. Goes live with the theme at launch; no database change | `wp-theme/healing-hands/inc/seo.php`, `inc/seo.json`, `scripts/export-seo.mjs` |
| 2026-11-30 | WP visual match step 5 (local only): **desktop-only 3D added**: the hero spine, the 3D symptom map (nodes, zoom, anatomy window, orbit dial) and the first-visit liquid melt, ported from the draft to vanilla three.js. They load after the page, only on screens at least 1024 px wide with a mouse or trackpad. Phones keep the still images and download none of it. No wording changed. Mobile Lighthouse on the homepage is 72–75 both before and after this step; the drop below 90 came with the step 4/6 port and is to be fixed in step 7 | `wp-theme/healing-hands/src/3d/`, `assets/3d/`, `assets/js/3d/`, `assets/js/main.js`, `template-parts/home/hero.php`, `symptoms.php`, `package.json` |
| 2026-11-30 | SEO-audit content round (copy files + theme, local only): 4 symptom pages treatment-first with Bangalore H1s, 10 therapy pages linked to symptoms/services/branches, About credentials + links, homepage map descriptive links, "Part of" hub box on every post (no tag chips), 19 blog posts rewritten or fixed (unsafe claims, dated titles, keyword stuffing, sciatica credit). All title/H1 changes listed in the 30 Nov (2) entry | `docs/content/`, `wp-theme/healing-hands/inc/hubs.json`, `inc/care.php`, `template-parts/page/post.php`, `template-parts/home/symptoms.php`, `scripts/export-hubs.mjs`, `scripts/derive-copy.mjs` |
| 2026-11-30 | Clinic's updates (local only): Dr Karthik → BTM, Dr Iba at all 3 branches, Dr Paul removed; "Treatments we use" → 4 category cards; homepage services → 8 in the clinic's order; Services menu → 5 groups with sub-items + Home Care; Symptoms menu → 12 patient-worded items + Book an assessment. Live-site fixes built for launch: security headers, curated llms.txt, one-hop https redirect block. `wp-push --local` run | `docs/content/our-team.md`, 3 branch copy files, `clinicData.ts`, `siteNav.ts`, `scripts/export-home.mjs`, theme `header.php`, `functions.php`, `llms.txt`, `inc/*.json`, `inc/draft.php`, `inc/data.php`, `template-parts/home/{therapies,services}.php`, `template-parts/page/team.php`, `assets/js/main.js`, `docs/launch/htaccess-redirect.conf` |
| 2026-12-01 | 9 new symptom pages; About Us replaced with the owner's text; smooth in-page scrolling; Chiropractic + Applied Physiology pages retired (unpublished + 301) and every mention removed; clinician review credits on all posts and care pages (byline, reviewer box, `reviewedBy` schema). `wp-push --local` run | `docs/content/symptoms__*.md` (9 new), `about-us.md`, `symptoms.md`, `retired.json`, branch/manual-therapy/spine-day/posture/near-me copy files, `our-team.md`, `scripts/wp-content.mjs`, `scripts/wp/push.php`, `scripts/wp-push.mjs`, `scripts/export-seo.mjs`, theme `inc/clinicians.php`, `inc/seo.json`, `inc/related.json`, `inc/nav.json`, `inc/data.php`, `functions.php`, `llms.txt`, `src/main.css`, `template-parts/page/{about,post,team}.php`, `template-parts/blocks/body.php`; draft `build-site.mjs`, `related.ts`, `siteNav.ts` |
| 2026-12-01 | Google rating/review figures, coordinates and hours verified and published; homepage trust row; more opaque header and therapy sub-menu; All Clinics as stacked full cards; testimonial arrows; JP Nagar contact photo; Contact Form 7 6.1.7; founder diploma restored; 6 overlapping posts merged with 301s. Local only | theme `inc/{data,schema,draft}.php`, `template-parts/{blocks/clinic-card,home/{hero,clinics},page/{hub,testimonial,contact,branch}}.php`, `header.php`, `assets/js/main.js`, `src/draft.css`, `inc/{seo,related}.json`, 4 merged copy files, branch/contact/Bangalore copy, `our-team.md`, `retired.json`, `FACTS.md`, `scripts/export-seo.mjs`, draft `build-site.mjs` |
| 2026-12-01 | Homepage clinic cards stack on scroll; light/dark switch in the top bar; hero = auto-changing deck of 8 clinic photos; Vercel preview redeployed | theme `template-parts/home/{clinics,hero}.php`, `blocks/clinic-card.php`, `header.php`, `functions.php`, `inc/data.php`, `assets/js/main.js`, `src/main.css` |
| 2026-12-01 | Posts without a contents box (17) use a two-column layout with a sidebar; others unchanged; preview redeployed | theme `template-parts/page/post.php`, `assets/css/main.css` |
| 2026-12-02 | Homepage team: equal colour cards (no spotlight); laser glasses line removed; cupping "Dynamic Cupping" and marks note. Local only | `template-parts/home/team.php`, `assets/js/main.js`, `docs/content/therapies__{cold-laser,cupping}-therapy.md` |
| 2026-12-02 | Map links and embeds use each clinic's exact Google place ID and coordinates; `hasMap` in schema. Checked on home, Contact Us and all 3 branch pages (links by place ID, embeds one pin at exact coordinates). **Follow-up:** the coordinate embed showed only a lat/long, so links and embeds now use each clinic's Google CID (`maps?cid=…`), which opens its Healing Hands business profile (the embed returns the listing name and address). Committed; Vercel preview redeployed | theme `inc/schema.php`, `template-parts/page/{branch,contact}.php` |
| 2026-12-02 | Hero opened up to prevention (new H1, 3 intent chips); BodyIQ "coming soon" teaser + CF7 waitlist; header pill; 2 FAQs; one line on four-phases and branch pages. Health lines checked by Dr. Vinayak Jyoti. Local only | theme `inc/data.php`, `template-parts/home/{hero,bodyiq,faq,phases}.php`, `front-page.php`, `header.php`, `template-parts/page/branch.php`, `assets/js/main.js`, `src/main.css` |
| 2026-12-02 | Trust row counts up; "Verified" badge + real stars on every review card; WhatsApp in header + booking page; team cards readable in dark with golden hover glow; dark-mode contrast fixes. Local only | theme `inc/{care,data,draft}.php`, `header.php`, `template-parts/home/{hero,team}.php`, `template-parts/blocks/related.php`, `template-parts/page/{book,testimonial}.php`, `assets/js/main.js`, `src/main.css` |
| 2026-12-02 | BodyIQ moved to its own /bodyiq/ page (diagrams, tests, results, FAQ, waitlist); homepage keeps the teaser band; glass doctor section; wider hero heading; dark/light contrast fixes; testimonials side arrows + 9 Google reviews; services bento | theme `template-parts/page/{bodyiq,hub,testimonial,therapy}.php`, `template-parts/home/{bodyiq,hero,team}.php`, `template-parts/blocks/bodyiq-card.php`, `inc/{data,care,draft,page-type}.php`, `functions.php`, `header.php`, `src/main.css` |
| 2026-12-02 | Ember orange highlight colour; BodyIQ in the menu; phone number out of header, into Quick Booking card; doctor-card rim light; blog search | theme `header.php`, `footer.php`, `archive.php`, `template-parts/home/{hero,bodyiq}.php`, `template-parts/page/bodyiq.php`, `assets/js/main.js`, `src/main.css` |
| 2026-12-02 | Dark-mode heading descenders no longer cut; back-pain body dot removed | theme `src/main.css`, `template-parts/page/symptom.php` |
| 2026-12-02 | Services dropdown: three columns, larger type, orange dots (option A) | theme `header.php`, `template-parts/blocks/menu-services.php`, `src/main.css` |
| 2026-12-02 | Founder line on team card; shorter service cards; testimonials arrows at screen edges + 2-line review snippets; dark dropdowns 99% opaque | theme `inc/home.json`, `template-parts/home/services.php`, `template-parts/page/testimonial.php`, `assets/js/main.js`, `src/main.css` |
| 2026-12-02 | End-to-end + smoke test: 36/36 unit tests (3 out-of-date homepage tests updated), 25 page types × desktop/phone × light/dark clean; fixed top menu closing on the click after a hover | `scripts/tests/home.test.mjs`, theme `assets/js/main.js` |
| 2026-12-02 | Services/Therapies/Symptoms as grouped lists (option A) with short names and one-liners; BodyIQ band hidden from homepage; salaries removed from Careers; homepage review swipe on phones; DESIGN.md | theme `inc/data.php`, `front-page.php`, `template-parts/page/{hub,careers}.php`, `assets/js/main.js`, built CSS; `DESIGN.md`, `.impeccable/` |
| 2026-12-02 | New Unsplash photos for "Your first visit" (brand logos removed), logo mark + readable text, tap-to-load lite 3D body map on phones | theme `template-parts/home/first-visit.php`, `assets/img/process/*`, `assets/img/logo-mark.webp`, `header.php`, `src/main.css`, `assets/js/main.js`, `src/3d/map.js`, `assets/js/3d/*`, built CSS |
| 2026-12-02 | Speed: blur layers 30 → 5, wave still on phones / 30 fps on laptops / paused under First Visit, spine model 1.43 → 0.42 MB + no HDR + no GTAO, blog cards srcset, jQuery removed (thank-you redirect in main.js) | theme `assets/js/{wave,main}.js`, `src/3d/spine.js`, `assets/3d/*`, `inc/draft.php`, `functions.php`, home templates, `src/main.css`, built CSS/JS |
| 2026-12-02 | Phone 3D antialiased at ≤2×, trust row leaves room for the spine (desktop), dark-mode spine lighting, soft ember shade under phase-card lines | theme `src/3d/{map,spine}.js`, `assets/js/3d/*`, `template-parts/home/hero.php`, `src/main.css`, built CSS |
| 2026-12-02 | Quick Booking card: closed by default; on the homepage open at load, closes on first scroll, then opens on click | theme `assets/js/main.js`, `footer.php` |
| 2026-12-02 | Fade overlays restored, active review card solid, wave background removed, Quick Booking card animates, phase-card glow above the top edge | theme `template-parts/home/{therapies,clinics,team,first-visit}.php`, `functions.php`, `assets/js/main.js`, `src/main.css`, built CSS; `scripts/tests/{home,clinic}.test.mjs` |
| 2026-12-02 | 9 low-res photos AI-upscaled (6 media files, 3 theme images); phase-card glow lighter and wider | `uploads/` (local, launch item 25), theme `assets/img/therapies/*`, `src/main.css`, built CSS |
