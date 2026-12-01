# Content audit and edit tracker: pages the SEO audit keeps

The source list is `hhphysio.com-audit/findings/url-verdicts.json`: 99 "keep" plus 39 "keep-improve" (138 URLs). The issues come from `hhphysio.com-audit/findings/content.md`.

The rules are the same as the top-page copy:
- the voice guide and fact slots from spec `docs/superpowers/specs/2026-11-28-patient-journey-content-design.md`;
- no invented claims;
- URLs never change;
- every title or H1 change is logged in `REDESIGN-DIARY.md` with its old value.

## How each kind of page is handled

| Kind | Count | Treatment |
|---|---|---|
| Top pages (spec §7) | 12 | Done 29 Nov: homepage, 3 branch, 3 contact-branch, book, home physio, /home-physiotherapy/, team, sports massage |
| Service, therapy and symptom pages, hubs, About, FAQ, Contact, Careers, Virtual, knee-pain landing | ~33 | Full rewrite in the patient voice. Structure: who it helps → what a session involves → how it fits the four phases → FAQ → book. Fix the audit's unsafe claims. Add one H1. Write 40–60 word answers under each H2. Titles are kept unless the audit flags them (missing or stock titles). |
| Blog posts | ~62 | Edit pass. Add a short answer up front and fix wrong or unsafe claims. Add "When to see a physiotherapist" with safe red flags, internal links to the matching service or symptom page, and an FAQ. Expand the thin posts. Drop "2021" and stock formulas from the titles of dated or templated posts; keep other titles. |
| Legacy 301 URLs | 8 | No copy: they redirect. Nothing to edit. |
| Blog pagination `/blog/page/N/` | 10 | No copy of their own (lists of posts). Nothing to edit. |
| Category archives | 5 | No body copy in the scrape. An intro line belongs in the theme template at port time. |

## Owner decisions, defaulted (overrule any of them)
- **Applied Physiology (decided 1 Dec: retired):** rewritten to a safe scope, a relaxation-focused, physiotherapist-led session for muscle tension and stress-related pain. Removed: the claims about autoimmune conditions, depression, addiction, adrenal or hormonal disorders, IBS, the immune system and detox, and chakra, flower-essence and "genealogy energy" methods. Retiring the page (noindex or 301) is still your call at launch.
- **Chiropractor Treatment:** rewritten as physiotherapist-led spinal manipulation and mobilisation. Removed "your chiropractor", X-ray diagnostics and nutritional counselling.
- **Overlapping posts** (wallet ×2, 10,000 steps ×2, posture ×9): each post is edited to its own angle and they link to each other. Merging them or adding 301s is a launch decision.
- **Off-topic or dated posts** (Black Fungus, Food Safety, No Tobacco, Cancer Day, the 2021 day posts): unsafe or outdated advice is corrected and a physiotherapy angle added where one fits. Retiring them is your call.
- **Authorship:** bylines need clinician names and credentials, which the clinic must supply. The theme shows them at port time (fact `credentials`).

## Status
Legend: ✅ copy file written in `docs/content/` · ⏳ kept as is for now · ➖ nothing to edit (redirect, pagination or archive)

| Page | Kind | Status | Notes |
|---|---|---|---|
| `/3-best-ways-to-prevent-lower-back-pain/` | post | ✅ | |
| `/5-tips-for-bike-riders-to-avoid-back-pain/` | post | ✅ | |
| `/8-tips-to-sleep-better-at-night/` | post | ✅ | |
| `/about-us/` | page | ✅ | |
| `/advanced-physiotherapy-pain-relief-wellness/` | post | ✅ | |
| `/bangalore/` | hub | ✅ | |
| `/bangalore/best-physiotherapy-clinic-in-btm-layout-bangalore/` | branch | ✅ | 30 Nov: Dr Karthik Vasan added (moved from Jayanagar); Dr Iba consults at all 3 |
| `/bangalore/best-physiotherapy-clinic-in-jayanagar-bangalore/` | branch | ✅ | 30 Nov: Dr Karthik Vasan moved to BTM; Dr Iba consults at all 3 |
| `/bangalore/best-physiotherapy-clinic-in-jp-nagar-bangalore/` | branch | ✅ | 30 Nov: Dr Iba added to the list (consults at all 3) |
| `/best-exercises-for-sciatica-pain-relief/` | post | ✅ | |
| `/best-ways-to-remember-your-physiotherapy-exercise-routine/` | post | ✅ | |
| `/book-appointment/` | page | ✅ | |
| `/careers/` | page | ✅ | |
| `/contact-us/` | contact | ✅ | |
| `/contact-us/btm-branch/` | contact | ✅ | |
| `/contact-us/jayanagar-branch/` | contact | ✅ | |
| `/contact-us/jp-nagar-branch/` | contact | ✅ | |
| `/ease-your-knee-pain-with-physiotherapy/` | post | ✅ | |
| `/faq-page/` | page | ✅ | |
| `/harmful-effects-of-cold-drinks/` | post | ✅ | |
| `/home-physiotherapy/` | page | ✅ | |
| `/how-to-reach-10000-steps-a-day/` | post | ✅ | |
| `/importance-of-good-posture/` | post | ✅ | |
| `/knee-pain-physiotherapy/` | page | ✅ | |
| `/national-doctors-day-2021-history-and-significance/` | post | ✅ | |
| `/our-team/` | page | ✅ | 30 Nov: Karthik → BTM, Iba at all 3 branches (the filter shows her under each), Paul removed |
| `/physiotherapy-can-prevent-surgery/` | post | ✅ | |
| `/privacy-policy/` | page | ✅ | |
| `/services/` | hub | ✅ | |
| `/services/applied-physiology/` | service | ✅ | |
| `/services/balance-and-coordination-training/` | service | ✅ | |
| `/services/chiropractor-treatment/` | service | ✅ | |
| `/services/ergonomics-posture-correction/` | service | ✅ | |
| `/services/geriatric-physiotherapy/` | service | ✅ | |
| `/services/neurological-physiotherapy/` | service | ✅ | |
| `/services/orthopedic-physiotherapy-bangalore/` | service | ✅ | |
| `/services/pain-management/` | service | ✅ | |
| `/services/pediatric-physiotherapy/` | service | ✅ | |
| `/services/physiotherapy-at-home-near-you-bangalore/` | service | ✅ | |
| `/services/pre-post-surgical-rehabilitation/` | service | ✅ | |
| `/services/sports-physiotherapy/` | service | ✅ | |
| `/services/strength-and-conditioning/` | service | ✅ | |
| `/sitting-on-a-wallet-the-surprising-impact-of-sitting-on-your-wallet/` | post | ✅ | |
| `/stages-of-osteoarthritis-how-physiotherapy-helps-in-osteoarthritis/` | post | ✅ | |
| `/symptoms/` | hub | ✅ | |
| `/symptoms/back-pain/` | symptom | ✅ | |
| `/symptoms/knee-pain/` | symptom | ✅ | |
| `/symptoms/muscle-stiffness/` | symptom | ✅ | |
| `/symptoms/neck-pain/` | symptom | ✅ | |
| `/the-importance-of-good-posture-how-physiotherapy-can-help-in-posture-correction/` | post | ✅ | |
| `/therapies/` | hub | ✅ | |
| `/therapies/cold-laser-therapy/` | therapy | ✅ | |
| `/therapies/cupping-therapy/` | therapy | ✅ | |
| `/therapies/dry-needling-therapy/` | therapy | ✅ | |
| `/therapies/electrotherapy-modalities/` | therapy | ✅ | |
| `/therapies/kinesiology-taping/` | therapy | ✅ | |
| `/therapies/manual-therapy/` | therapy | ✅ | |
| `/therapies/pemf-therapy/` | therapy | ✅ | |
| `/therapies/sports-massage/` | therapy | ✅ | |
| `/therapies/therapeutic-exercise/` | therapy | ✅ | |
| `/therapies/therapeutic-ultrasound/` | therapy | ✅ | |
| `/virtual-physiotherapy-appointment/` | page | ✅ | |
| `/wallet-in-back-pocket-causes-health-issues/` | post | ✅ | |
| `/what-are-the-benefits-of-walking-10000-steps-a-day/` | post | ✅ | |
| `/what-is-black-fungus-or-mucormycosis/` | post | ✅ | |
| `/what-is-physiotherapy/` | post | ✅ | |
| `/world-arthritis-day-2021-arthritis-causes-prevention-treatment/` | post | ✅ | |
| `/world-cancer-day-2023-close-the-care-gap/` | post | ✅ | |
| `/world-food-safety-day-2021-history-theme-and-significance/` | post | ✅ | |
| `/world-no-tobacco-day-2021-facts-and-tips/` | post | ✅ | |
| `/world-physiotherapy-day-2021-history-and-significance/` | post | ✅ | |
| `/world-spine-day-2021-theme-history-significance-and-physiotherapy/` | post | ✅ | |
| `/` | home | ✅ | Built by the theme; title and meta in `home.md` |
| `/10-tips-to-avoid-injuries-at-gym/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/5-effective-stretches-to-relieve-muscle-stiffness/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/5-signs-why-you-may-need-physiotherapy/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/7-healthy-food-you-should-eat-this-summer/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/7-signs-that-your-period-cramps-are-not-normal-pain/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/8-best-tips-to-avoid-back-and-neck-pain-while-working-from-home/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/best-sleeping-position-for-back-pain-relief-a-comprehensive-guide/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/can-physical-therapy-help-relieve-period-cramps/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/carpal-tunnel-syndrome-causes-symptoms-and-treatment-options/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/conditions-treated-in-physiotherapy/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/connection-between-posture-and-mental-health/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/golfers-elbow-symptoms-causes-and-physiotherapy-treatments/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/good-or-bad-posture-your-path-to-a-pain-free-and-confident-life/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/healthy-eating-is-not-dieting-stop-counting-calories-start-nourishing-your-body/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/heat-or-ice/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/hip-pain-common-causes-and-effective-physiotherapy-treatment/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/how-poor-posture-causes-neck-pain-and-back-pain-and-how-to-prevent-it/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/how-to-improve-your-performance-in-marathon/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/how-to-maintain-a-good-posture-while-doing-a-desk-job/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/how-to-sleep-with-a-frozen-shoulder/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/international-yoga-day-5-benefits-of-doing-yoga-daily/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/joint-mobilization-benefits-top-10-ways-to-improve-joint-health-and-mobility/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/joint-pain-management-in-winters/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/knee-meniscal-tears-physiotherapy-a-non-invasive-approach-for-healing/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/performance-enhancement-and-injury-prevention-for-runners-athletes/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/posture-matters-simple-steps-to-look-feel-and-live-younger/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/role-of-nutrition-in-healing-an-injury/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/should-i-protect-or-load-a-painful-area/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/tech-neck-and-screen-time-struggles-physiotherapy-tips-for-the-digital-age/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/tennis-elbow-causes-symptoms-treatment-options-and-how-physiotherapy-can-help/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/the-hidden-dangers-of-poor-posture-and-its-impact-on-your-body/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/the-road-to-recovery-how-physiotherapy-supports-cyclists-in-overcoming-injuries/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/the-role-of-physiotherapy-in-injury-prevention-a-comprehensive-guide/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/understand-and-conquer-morning-neck-stiffness/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/weight-loss-tips-for-a-healthier-you/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/what-to-do-after-a-muscle-cramp/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/why-do-we-get-pain-at-night-in-frozen-shoulder/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/why-strong-core-is-important/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/why-you-should-exercise-daily/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/world-osteoporosis-day-causes-prevention-physiotherapy-treatment/` | post | ⏳ | "keep": unchanged; linked to its hub by the theme box; clinician review still open |
| `/blog/`, `/blog/page/N/`, 5 category archives, 8 legacy 301 URLs | archive / redirect | ➖ | Nothing to edit |

## Clinic's website updates (30 Nov 2026)
Done on the local copy, logged in `REDESIGN-DIARY.md` "30 Nov 2026 (3)": doctor and branch changes (rows above), homepage "Treatments we use" in 4 category cards, homepage services in the clinic's order (8), Services menu in 5 groups + Home Care, Symptoms menu with 12 items + "Book an assessment".

**Done 1 Dec:** all 9 symptom pages written (rows below); every Symptoms-menu item now has its own page. Still no Preventive Physiotherapy service page (the homepage card links to the injury-prevention guide).

## 1 Dec 2026 round
| Page | Kind | Status | Notes |
|---|---|---|---|
| `/symptoms/shoulder-pain/` | symptom (new) | ✅ | New page; reviewed-by Dr Vinayak Jyoti |
| `/symptoms/hip-pain/` | symptom (new) | ✅ | New page |
| `/symptoms/ankle-foot-pain/` | symptom (new) | ✅ | New page |
| `/symptoms/muscle-joint-sports-injuries/` | symptom (new) | ✅ | New page |
| `/symptoms/post-surgery-pain-stiffness/` | symptom (new) | ✅ | New page |
| `/symptoms/numbness-tingling-weakness/` | symptom (new) | ✅ | New page; stroke warning up front |
| `/symptoms/balance-walking-difficulties/` | symptom (new) | ✅ | New page |
| `/symptoms/posture-related-pain/` | symptom (new) | ✅ | New page |
| `/symptoms/work-related-pain/` | symptom (new) | ✅ | New page |
| `/symptoms/` | hub | ✅ | Meta + "Not sure which guide fits?" for 13 guides |
| `/about-us/` | page | ✅ | Replaced with the owner's text (1 Dec); H1 "About Us" |
| `/services/chiropractor-treatment/` | service | ➖ retired | Owner: remove. Unpublished, 301 → `/therapies/manual-therapy/` |
| `/services/applied-physiology/` | service | ➖ retired | Owner: remove. Unpublished, 301 → `/services/` |
| `/good-or-bad-posture-your-path-to-a-pain-free-and-confident-life/` | post | ✅ | Copy file derived; "or chiropractor" removed |
| `/physiotherapy-near-me/`, `/physiotherapist-near-me/`, `/physiotherapy-clinic-near-me/` | landing (noindex) | ✅ | Copy files derived; "Chiropractic Therapy" removed |
| All posts + care pages | E-E-A-T | ✅ | Reviewed-by credit (Vinayak / Iba / Baijnath), see `inc/clinicians.php`; clinicians must confirm |

## 1 Dec 2026 (2): merges and fixes
| Page | Kind | Status | Notes |
|---|---|---|---|
| `/sitting-on-a-wallet-the-surprising-impact-of-sitting-on-your-wallet/` | post | ✅ merged into | Absorbed the 2022 wallet post |
| `/what-are-the-benefits-of-walking-10000-steps-a-day/` | post | ✅ merged into | Absorbed "how to reach" |
| `/the-importance-of-good-posture-how-physiotherapy-can-help-in-posture-correction/` | post | ✅ merged into | Absorbed 3 "why posture matters" posts |
| `/how-poor-posture-causes-neck-pain-and-back-pain-and-how-to-prevent-it/` | post | ✅ merged into | Absorbed "hidden dangers" |
| `/wallet-in-back-pocket-causes-health-issues/`, `/how-to-reach-10000-steps-a-day/`, `/importance-of-good-posture/`, `/good-or-bad-posture-your-path-to-a-pain-free-and-confident-life/`, `/posture-matters-simple-steps-to-look-feel-and-live-younger/`, `/the-hidden-dangers-of-poor-posture-and-its-impact-on-your-body/` | post | ➖ retired | One-hop 301 to the survivor |
| Branch, contact, `/bangalore/` pages | clinic | ✅ | Real opening hours; coordinates in schema |

