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
- **References:** your reference mockup `design/Reference Images/Gemini_Generated_Image_wum4m7wum4m7wum4.png` and the AI Studio draft (`github.com/Garv1105/Healing-Hands-Draft`, cloned to `design/ai-studio/`). Their text is placeholder or invented, so **only the look was used. No wording was taken from them.**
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

---

## Part 3: Open decisions (need your answer)
1. **Chiropractor Treatment description:** fix the copy-paste mistake? (Services FLAG)
2. **© 2023:** keep it, or show the current year?
3. **thejointpro.com footer link:** keep or remove?
4. **Hero image:** keep the clinic photo, or bring back the original banner?
5. **Opening hours and Google rating:** not on the original site. Add them only if you provide them.
6. **AdSense on a clinic site:** keep or remove? It slows pages and can show competitors' ads.

---

## Part 4: Launch checklist (grows as work continues)
- [ ] Fresh hPanel backup.
- [ ] Upload `wp-theme/healing-hands/` and activate it.
  - Includes self-hosted GSAP 3.15.1 + ScrollTrigger (`assets/js/vendor/`, ~46 KB gzipped, homepage only) for the Our Team section. GSAP is free to use under its standard licence.
- [ ] Deactivate Click to Chat. The theme has its own WhatsApp button.
- [ ] Fix the old blog links. In **Redirection → Add new**, Regex ON:
  - Source: `^/blog/(?!page/)(?:[^/]+/)+([^/]+)/?$`
  - Target: `/$1/`
  - Type: 301
- [ ] Update Contact Form 7 (5.4.2 has security holes) and WPBakery.
- [ ] Check Appearance → Menus → Primary.
- [ ] Purge LiteSpeed.
- [ ] Re-crawl with `node scripts/crawl-original.mjs` and compare against `original-site/`.
- [ ] Submit the sitemap in Search Console.
- [ ] Delete the Vercel preview project `healing-hands` (https://healing-hands-psi.vercel.app). It is noindex, but it shouldn't outlive launch.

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
