---
name: "ISBN — Contemporary Dark Gallery"
description: "Editorial dark museum gallery design system for Institut Seni dan Budaya Nusantara (ISBN), pairing warm alabaster typography with emerald and muted brass accents on charcoal and obsidian surfaces."
---

## Overview

Institut Seni dan Budaya Nusantara (ISBN) adopts a **Contemporary Dark Gallery** aesthetic: a quiet, museum-grade dark environment engineered so vibrant contemporary paintings, sculptures, textiles, and stage photography command full visual attention. Surfaces step subtly from deep obsidian headers to charcoal galleries and elevated `#262626` exhibition cards framed by crisp `#383838` hairline borders.

The tone is curatorial, authoritative, and culturally grounded—written entirely in formal, evocative Bahasa Indonesia. Editorial serif headings (`Playfair Display`) establish institutional gravitas and literary warmth, while `Plus Jakarta Sans` delivers crisp legibility for curatorial metadata, filter controls, and administrative tables across both 1366 px desktop viewports and 360 px mobile screens.

## Colors

The palette is anchored in neutral charcoal (`#1e1e1e`) and obsidian (`#141414`) grounds paired with warm alabaster (`#f5f2eb`) ink so artwork photography never competes with harsh pure-white backgrounds or pure-black halation.

- **Surface & Elevation:** `#141414` (`surface-deep`) grounds the top navigation, footer, and sidebar; `#1e1e1e` (`surface`) serves as the primary gallery canvas; `#262626` (`surface-card`) elevates cards and modals with `1px` hairline `#383838` (`outline`) borders.
- **Primary Accent (Emerald):** `#10b981` (`primary`) drives primary CTAs, active navigation indicators, and live exhibition status badges, darkening to `#059669` (`primary-hover`) on hover. Paired with `#002113` (`on-primary`) text for high-contrast accessibility.
- **Secondary Editorial Accent (Muted Brass):** `#c8a97e` (`secondary`) highlights exhibition dates, creation years, curatorial metadata labels, and fine editorial dividers.

```yaml
colors:
  surface: "#1e1e1e"
  surface-deep: "#141414"
  surface-card: "#262626"
  surface-hover: "#2e2e2e"
  outline: "#383838"
  outline-subtle: "#2c2c2c"
  on-surface: "#f5f2eb"
  on-surface-muted: "#b8b2a8"
  primary: "#10b981"
  primary-hover: "#059669"
  on-primary: "#002113"
  primary-container: "#003824"
  on-primary-container: "#6ffbbe"
  secondary: "#c8a97e"
  on-secondary: "#281800"
  secondary-container: "#402d0c"
  on-secondary-container: "#ffddb0"
  error: "#ff5449"
  on-error: "#410002"
```

## Typography

A dual-font editorial hierarchy pairs **Playfair Display** for hero titles, section headings, and curatorial pull-quotes with **Plus Jakarta Sans** for navigation, body copy, metadata tables, and interactive filters. Tabular numerals (`tabular-nums`) are applied to dates, dimensions, and dashboard metrics.

```yaml
typography:
  display-lg:
    fontFamily: "Playfair Display"
    fontSize: 56px
    fontWeight: 600
    lineHeight: 64px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Playfair Display"
    fontSize: 32px
    fontWeight: 600
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Playfair Display"
    fontSize: 40px
    fontWeight: 600
    lineHeight: 48px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Playfair Display"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Playfair Display"
    fontSize: 28px
    fontWeight: 500
    lineHeight: 36px
    letterSpacing: -0.15px
  headline-sm:
    fontFamily: "Playfair Display"
    fontSize: 22px
    fontWeight: 500
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0.15px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0.15px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0.2px
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0.35px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.45px
```

## Layout & Spacing

The portal targets a **1366 px** desktop container (`max-w-[1280px]` inside `1366px` viewport with generous horizontal breathing room) and collapses cleanly into a single-column layout at **360 px** mobile with zero horizontal overflow. Spacing follows an 8 px base grid with a 4 px half-step for micro-alignments.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarchy relies on **tonal layering** (`#141414` → `#1e1e1e` → `#262626`) and crisp **1 px hairline borders** (`#383838`) rather than heavy drop shadows. Overlays and image scrims use subtle dark gradients to preserve text legibility over vibrant artwork photography without glassmorphic blur.

## Shapes

Corners are architectural and restrained: sharp-edged museum framing for artwork photographs (`2px`–`4px`) paired with subtle `6px`–`8px` radii on interactive buttons, inputs, and cards, and pill badges (`9999px`) reserved strictly for status pills and filter chips.

```yaml
rounded:
  sm: 4px
  DEFAULT: 6px
  md: 8px
  lg: 12px
  xl: 16px
  full: 9999px
```

## Motion & Micro-interaction

Transitions are quiet and deliberate. Hover states on gallery cards and buttons respond in `150ms` using `ease-out` on color, opacity, and subtle image scale (`scale-[1.02]`), while mobile navigation drawers slide smoothly in `250ms`.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

All visible UI copy, navigation, badges, and curatorial descriptions are written in **Bahasa Indonesia** with a refined academic-curatorial register.
- **Capitalisation:** Title Case for navigation items, section headings, and CTA buttons (`Jelajahi Galeri`, `Agenda Pameran`); sentence case for descriptions and curatorial notes.
- **Dates & Numbers:** Indonesian format (`12–28 Jan 2027`, `15 Desember 2026`) with `tabular-nums` for years, dimensions, and counts.
- **Do's and Don'ts:**
  - **Do:** Keep artwork photography uncropped or cleanly framed with generous dark negative space.
  - **Do:** Use `#c8a97e` (`secondary`) exclusively for editorial metadata, years, and fine dividers—never as a primary button fill.
  - **Don't:** Use pure `#000000` backgrounds, neon glow blobs, or English placeholder copy.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
