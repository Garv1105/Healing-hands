---
name: Healing Hands
description: Physiotherapy in Bangalore, presented as a calm, clear, trustworthy clinic.
colors:
  sapphire: "#0F52BA"
  sapphire-deep: "#0C4499"
  sapphire-bright: "#2F6BD1"
  sapphire-soft: "#4F79B8"
  sapphire-tint: "#E3ECFA"
  navy-ink: "#0F2A5C"
  ink: "#0E1A2B"
  slate-muted: "#55627A"
  prose: "#2F3A4E"
  canvas-ivory: "#FBF9F5"
  surface-cream: "#F5F1E9"
  border-warm: "#E5E1D8"
  ember: "#F07F2C"
  ember-ink: "#B4500E"
  ember-light: "#F59A47"
  ember-soft: "#FDEBDB"
  whatsapp-green: "#0F7A40"
  obsidian: "#0B1220"
  dark-ink: "#EAF1FF"
  dark-muted: "#B9C3D6"
  dark-sapphire: "#7FB2FF"
  dark-sapphire-hover: "#C9DDFF"
typography:
  display:
    fontFamily: "Playfair Display, Georgia, Cambria, Times New Roman, serif"
    fontSize: "clamp(3rem, 7vw, 6.4rem)"
    fontWeight: 400
    lineHeight: 1.02
    letterSpacing: "-0.02em"
  headline:
    fontFamily: "Playfair Display, Georgia, Cambria, Times New Roman, serif"
    fontSize: "clamp(1.9rem, 3.4vw, 2.9rem)"
    fontWeight: 400
    lineHeight: 1.15
    letterSpacing: "-0.015em"
  title:
    fontFamily: "Playfair Display, Georgia, Cambria, Times New Roman, serif"
    fontSize: "1.5rem"
    fontWeight: 400
    lineHeight: 1.25
  lede:
    fontFamily: "Plus Jakarta Sans, -apple-system, BlinkMacSystemFont, Segoe UI, sans-serif"
    fontSize: "18.5px"
    fontWeight: 400
    lineHeight: 1.65
  body:
    fontFamily: "Plus Jakarta Sans, -apple-system, BlinkMacSystemFont, Segoe UI, sans-serif"
    fontSize: "17.5px"
    fontWeight: 400
    lineHeight: 1.75
  label:
    fontFamily: "ui-monospace, SFMono-Regular, Menlo, monospace"
    fontSize: "11.5px"
    fontWeight: 600
    letterSpacing: "0.14em"
  quote:
    fontFamily: "Merienda, Segoe Print, cursive"
    fontWeight: 400
rounded:
  sm: "8px"
  md: "16px"
  lg: "28px"
  band: "32px"
  pill: "9999px"
spacing:
  gutter-sm: "20px"
  gutter-md: "32px"
  gutter-lg: "48px"
  section: "80px"
  section-lg: "112px"
  container: "1320px"
components:
  button-primary:
    backgroundColor: "{colors.sapphire}"
    textColor: "#FFFFFF"
    rounded: "{rounded.pill}"
    padding: "0 1.6rem"
    height: "52px"
  button-primary-hover:
    backgroundColor: "{colors.sapphire-deep}"
  button-primary-dark:
    backgroundColor: "{colors.dark-sapphire}"
    textColor: "#0B1B3A"
    rounded: "{rounded.pill}"
  button-ghost:
    textColor: "{colors.navy-ink}"
    rounded: "{rounded.pill}"
    padding: "0 1.6rem"
    height: "52px"
  chip:
    backgroundColor: "{colors.sapphire-tint}"
    textColor: "{colors.navy-ink}"
    rounded: "{rounded.pill}"
    padding: "0.35rem 0.9rem"
    height: "36px"
  chip-selected:
    backgroundColor: "{colors.sapphire}"
    textColor: "#FFFFFF"
  eyebrow:
    textColor: "{colors.ember-ink}"
    typography: "{typography.label}"
  soon-tag:
    backgroundColor: "{colors.ember-soft}"
    textColor: "#9A430A"
    rounded: "{rounded.pill}"
---

# Design System: Healing Hands

## Overview

**Creative North Star: "The Calm Clinic"**

Healing Hands should feel like walking into a well-run clinic on a quiet morning: unhurried, plainly signposted, and reassuring. A patient arrives worried or in pain, or simply wanting to stay well. The page's first job is to lower that worry. Ivory space, a navy serif voice and one confident blue for every action do that work. Nothing competes for attention that the patient doesn't need yet.

The mood is calm, clear and trustworthy: clinical confidence without coldness. Plain language and generous space come before decoration. The serif headings carry the clinic's warmth and the sans-serif body carries its clarity. Ember orange is a small, warm signal that points at what deserves a second look. The site has two moods, Etched Ivory by day and Atmospheric Obsidian by night, and both obey the same rules.

Depth is mostly flat. Surfaces sit on the page; only things that genuinely float (the header, menus, popovers) use glass and soft shadow. Motion is gentle and optional: things fade up once, and everything respects reduced motion.

**Key Characteristics:**
- Ivory ground, navy serif headings, sapphire actions, ember highlights.
- One clear action per area; blue means "do this", orange means "notice this".
- Generous line height and spacing; body text near 65–75 characters wide.
- Flat surfaces by default; glass only where something floats.
- Full light and dark themes, both meeting AA contrast.

## Colors

A cool sapphire-and-navy palette on warm ivory, with a single warm ember accent for attention.

### Primary
- **Clinic Sapphire** (`sapphire`): the action colour. Primary buttons, links, selected chips, focus rings, active menu items. It is never used for decoration that cannot be clicked.
- **Deep Sapphire** (`sapphire-deep`): hover state of primary buttons.
- **Bright Sapphire** (`sapphire-bright`): focus outlines and small accent icons.
- **Soft Sapphire** (`sapphire-soft`) and **Sapphire Mist** (`sapphire-tint`): outlines on ghost buttons, chip and hover tints, quiet background washes.

### Secondary
- **Ember** (`ember`): fills, dots, lines and underlines only (2.8:1 on ivory, so never small text).
- **Ember Ink** (`ember-ink`): orange text on light backgrounds (4.9:1, AA). Section labels, phase names, "Coming soon".
- **Ember Light** (`ember-light`): orange text on navy and in dark mode.
- **Ember Blush** (`ember-soft`): tinted badges such as the "Soon" tag.

### Tertiary
- **WhatsApp Green** (`whatsapp-green`): the WhatsApp button only.

### Neutral
- **Canvas Ivory** (`canvas-ivory`): the page ground in light mode.
- **Surface Cream** (`surface-cream`): quiet alternating bands.
- **Warm Border** (`border-warm`): hairlines and dividers.
- **Navy Ink** (`navy-ink`): headings and the most important text.
- **Ink** (`ink`): base body colour.
- **Prose Slate** (`prose`): long-form article text.
- **Slate Muted** (`slate-muted`): secondary copy, captions, ledes.
- **Obsidian** (`obsidian`): the dark-mode ground and dark surfaces; **Night Ink** (`dark-ink`) and **Night Muted** (`dark-muted`) are its text colours; **Night Sapphire** (`dark-sapphire`, hover `dark-sapphire-hover`) replaces Clinic Sapphire for actions in dark mode.

### Named Rules
**The Blue Acts, Orange Points Rule.** Sapphire is for things you can press. Ember is for things you should notice. Never put both on one element.

**The Ember Text Rule.** Ember (`ember`) is never used for text. Text in orange is Ember Ink on light, Ember Light on dark.

**The Light Island Rule.** Light panels inside a dark page (forms, booking hub) reset to light-theme ink, so text stays readable on the island.

## Typography

**Display Font:** Playfair Display (with Georgia, Cambria, Times New Roman)
**Body Font:** Plus Jakarta Sans (with the system UI stack)
**Label Font:** the system monospace stack, for small uppercase labels
**Quote Font:** Merienda, for patient testimonials only (owner's choice)

**Character:** a gentle, literary serif for the clinic's voice, paired with a clean, open sans for everything that must be read quickly. The italic serif is used for the one emotional phrase in a heading.

### Hierarchy
- **Display** (400, `clamp(3rem, 7vw, 6.4rem)`, 1.02, -0.02em): page H1s on inner pages and the hero.
- **Headline** (400, `clamp(1.9rem, 3.4vw, 2.9rem)`, 1.15): section H2s.
- **Title** (400, ~24px, 1.25): group and card titles; menu panel titles at 30px.
- **Lede** (400, 18.5px, 1.65, max 62ch): the paragraph under a page title.
- **Body** (400, 17.5px, 1.75): articles and long-form copy; 15–16px for UI text. Never below 14px for anything a patient must read.
- **Label** (600, 11.5px, 0.14em, uppercase, monospace): section eyebrows, in Ember Ink.

### Named Rules
**The One Italic Rule.** Each heading may italicise one phrase, the part that carries the feeling. Never a whole heading.

**The Descender Rule.** Headings that clip their background (dark-mode gradient fill) keep `padding-bottom: .15em` so letters like g and y are never cut.

## Layout

Content sits in a centred container (max 1320px) with side gutters of 20px, 32px from 640px and 48px from 1024px. Sections breathe: 80px vertical padding, 112px from 640px. Page headers use a 12-column grid: title and lede across 7–8 columns, actions or an image in the rest. Running text is held near 62–75 characters.

Mobile first: rows stack to one column, touch targets are at least 44px (buttons 52px), and the page never scrolls sideways. The header switches to a drawer below 1024px.

**The Calm Clinic test.** If a first view shows more than about seven separate things competing for the eye, group them or remove some.

## Elevation & Depth

Mostly flat. Surfaces rest on the page with no shadow and are separated by space, hairlines (`border-warm`) or a quiet tonal band. Shadow and blur are reserved for things that float above content: the sticky header, dropdown menus, the phone drawer and popovers. Hover may add a soft lift on links that are whole areas.

### Shadow Vocabulary
- **Floating glass** (`box-shadow: inset 0 1px 0 rgba(255,255,255,.9), 0 10px 30px -12px rgba(15,42,92,.18)` with `backdrop-filter: blur(22px)`): the header bar.
- **Menu panel** (`box-shadow: 0 30px 70px -30px rgba(11,27,58,.45)` with `blur(18px)`): dropdown menus; in dark mode the panel is `rgba(8,13,24,.99)` with `blur(24px)`.
- **Resting surface** (`box-shadow: 0 18px 40px -28px rgba(11,27,58,.35)`): existing cards. Use sparingly on new work.
- **Hover lift** (`box-shadow: 0 26px 60px -30px rgba(15,82,186,.5)` and `translate: 0 -2px`): a linked surface on hover.

### Named Rules
**The Flat-By-Default Rule.** Surfaces are flat at rest. Shadows mean "this floats" or "you are pointing at this", nothing else.

## Shapes

Soft and friendly, never sharp. Every button, chip and tag is a full pill (`rounded.pill`). Large surfaces use generous corners: 28px for panels and cards, 32px for full-width colour bands, 16px for menu rows and small panels, 8px for compact rows. Borders are 1px hairlines; 1.5px for outlined buttons. Photos inherit the corner of the shape that holds them.

## Components

### Buttons
Confident and calm: one solid button per area, the rest outlined.
- **Shape:** full pill, 52px tall, 1.6rem side padding, 15px semibold text.
- **Primary:** Clinic Sapphire with white text; Deep Sapphire on hover, rising 2px. In dark mode: Night Sapphire with navy text.
- **Ghost:** translucent white with a hairline border and Navy Ink text; the border turns sapphire on hover.
- **WhatsApp:** WhatsApp Green with white text, used only for WhatsApp.
- **Focus:** 2px Bright Sapphire outline, 3px offset, on every interactive element.

### Chips
- **Style:** pill, 36px min height, Sapphire Mist fill, faint sapphire border, Navy Ink text.
- **State:** selected or current chips fill solid sapphire with white text (Night Sapphire with navy text in dark mode).

### Cards / Containers
- **Corner Style:** 28px.
- **Background:** white at 92% on ivory; obsidian at 90% in dark mode.
- **Shadow Strategy:** the resting surface shadow; hover lift when the whole card is a link.
- **Border:** 1px navy at 8% opacity (white at 10% in dark).
- **Internal Padding:** 24–32px.
- New index and list pages prefer grouped rows on the page over cards (see Do's and Don'ts).

### Inputs / Fields
- **Style:** Contact Form 7 fields restyled through the `hh-form` class: pill or softly rounded fields on light islands, visible labels.
- **Focus:** the standard sapphire focus ring.

### Navigation
- **Style:** floating glass bar with the original logo, menu groups with a chevron, and one primary "Book" button. Dark mode turns the bar to obsidian glass.
- **Menus:** ivory panel with a 30px serif title and a short blurb. The Services menu uses three columns of groups, each group name at 17px with an ember dot and sub-links at 15.5px. Hover opens a menu with a mouse; click and keyboard toggle it; Escape closes it.
- **Mobile:** a full drawer below 1024px.

### Section Label (Eyebrow)
A small uppercase monospace label above a heading, in Ember Ink (Ember Light in dark mode), sometimes led by an ember dot. It names the section in two or three words.

### Verified Review Badge
A small "Verified" tick with real Google stars, shown at the bottom right of every review. Stars appear only when the real rating is known.

## Do's and Don'ts

### Do:
- **Do** keep one solid sapphire button per area; secondary actions are ghost buttons or text links.
- **Do** use ember for dots, underlines, section labels and "new/soon" signals only.
- **Do** keep page titles, H1s and wording that come from the original site or the clinic, and show real figures only after they are verified.
- **Do** design every change in both light and dark mode and check contrast (AA, 4.5:1 for body text) by measuring, not by eye.
- **Do** group long lists by what the patient is looking for, with short names and one plain sentence each.
- **Do** honour `prefers-reduced-motion`: reveals and counters show their final state at once.

### Don't:
- **Don't** put sapphire and ember on the same element.
- **Don't** set text in Ember (`ember`); use Ember Ink or Ember Light.
- **Don't** add shadows or glass to surfaces that don't float.
- **Don't** fill an index page with a grid of image cards; the owner found it cluttered (2 Dec 2026).
- **Don't** use emoji as icons; use the site's Lucide line icons.
- **Don't** set patient-facing text below 14px.
