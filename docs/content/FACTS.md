# Facts register: slots in the new copy

These are clinic facts that the new copy needs but nobody has confirmed yet. In the copy files they appear as `[[FACT:key|neutral wording]]`.

- **On the draft:** a slot shows its neutral wording with a dotted underline. Hover it to see the key.
- **To fill a slot:** the owner confirms the value with the clinic, then the whole slot is replaced with the confirmed wording.
- **Source:** "landing pages" means the noindexed ad pages, for example `/back-neck-pain-physiotherapy-bangalore/`.

Spec: `docs/superpowers/specs/2026-11-28-patient-journey-content-design.md` §9.

| Key | Candidate value (not yet confirmed) | Source | Status |
|---|---|---|---|
| `hours-jp` | Mon–Sat 8 AM – 1 PM, 5 PM – 9 PM | hhphysio.com landing pages, owner 1 Dec 2026 | **confirmed, filled in** |
| `hours-jaya` | Mon–Sat 8 AM – 1 PM, 5 PM – 9 PM | hhphysio.com landing pages, owner 1 Dec 2026 | **confirmed, filled in** |
| `hours-btm` | Mon–Sat 8 AM – 9 PM, no break | hhphysio.com landing pages, owner 1 Dec 2026 | **confirmed, filled in** |
| `hours-all` | Monday to Saturday from 8 AM, evening slots until 9 PM | hhphysio.com landing pages, owner 1 Dec 2026 | **confirmed, filled in** |
| `access-jp` | Ground floor, no stairs | landing pages | to confirm |
| `access-jaya` | A few steps down (lower ground floor) | landing pages | to confirm |
| `access-btm` | First floor, with lift | landing pages | to confirm |
| `parking-jp` / `parking-jaya` / `parking-btm` | (none on the site) | — | need from clinic, or drop the line |
| `languages` | Kannada, Hindi and English; some physios also speak Tamil, Malayalam | landing pages | to confirm |
| `fee-consult` | ₹500 consultation + detailed assessment with a Consultant Physiotherapist; treatment charged separately | owner email 29 Nov 2026 | **confirmed, filled in** |
| `fee-specialist` | ₹800 consultation + assessment with a Specialist / Senior Consultant / Orthopaedic Surgeon | owner email 29 Nov 2026 | **confirmed, filled in** |
| `fee-home` | (none on the site) | — | need from clinic |
| `rating` / `reviews` | about 4.9★, 980+ reviews (likely higher now) | owner email 29 Nov 2026 | shown on the homepage as slots; **verify the live Google profile before launch** |
| `patients` | about 12,000+ patients treated | owner email 29 Nov 2026 | shown on the homepage as a slot; confirm against clinic records |
| `since` | Since 2017 | owner email 29 Nov 2026 | **confirmed** (2015 in old schema is wrong); used on homepage, About, founder bio |
| `female-physio` | Female physiotherapists at all three clinics | landing pages, near-me FAQ | to confirm |
| `cancel-notice` | 2 hours' notice to cancel/reschedule free; within 1 hour or no-show = 100% of session fee | owner email + package-policies doc, 29 Nov 2026 | **confirmed, filled in**; full policy on `/book-appointment/` |
| `session-length` | Sessions run 45–60 minutes | landing pages | to confirm |
| `first-treatment` | First treatment in the same visit as the assessment | landing pages | to confirm |
| `insurance` | No direct insurance claims; detailed bill to submit to the insurer | landing pages | to confirm |
| `payment` | Cash, UPI or card at the clinic | landing pages | to confirm |
| `home-areas` | about 7–10 km around the three clinics, serviceable areas of Bengaluru | owner email 29 Nov 2026 | **confirmed, filled in** |
| `home-team` | qualified physiotherapists from a dedicated home-care team | owner email 29 Nov 2026 | **confirmed, filled in** (no names until the clinician list arrives) |
| `home-hours` | early morning, evening and weekend appointments | live home-physio page | to confirm |
| `credentials` | team: BPT/MPT + certifications; Dr Vinayak Jyoti's list confirmed | owner email 29 Nov 2026 | founder **filled in** on `/our-team/`; other clinicians: waiting for the clinic's list |
| `sports-massage-branches` | (Jayanagar page lists sports massage; others not stated) | branch pages | confirm which clinics offer it |
| `branch-team` | who works at which branch | — | **waiting for the clinic's list; don't publish assignments** |


## Other confirmed details (29 Nov 2026)
- Alternate phone: 890 415 9259 (main stays 888 444 7808). Added to the footer, contact and book pages.
- Package policy (validity 2/3/6 months, 1-week extension, no refunds, payment in advance, upgrades): from the clinic's "package policies" Google Doc, published on `/book-appointment/` and summarised in `/faq-page/`.
- For the WordPress port, MedicalClinic schema per branch should use `foundingDate: 2017` and both phone numbers.

## Owner-stated 1 Dec 2026 (About Us text)
- Patients helped: "more than 12,000" (now on About Us; homepage `HH_TRUST` still empty until verified).
- Hours: "Open Monday to Saturday from 8 AM, with evening slots till 9 PM" (now on About Us). Candidate for `hours-all`; per-branch slots still unconfirmed.

## Google Maps check, 1 Dec 2026
| Clinic | Rating | Reviews | Latitude, longitude |
|---|---|---|---|
| JP Nagar | 4.9 | 431 | 12.9141945, 77.5789806 |
| Jayanagar | 4.9 | 231 | 12.9293187, 77.5822431 |
| BTM Layout | 4.9 | 353 | 12.9135886, 77.6031917 |

Total 1,015 reviews. Shown on the homepage as "4.9★" and "1,000+". The old JP Nagar coordinates (12.8978624, 77.5845084) were about 1.9 km off and are replaced.
