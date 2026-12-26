---
name: "Portal Pusat Inovasi & HKI"
description: "Clean institutional design system for a university Innovation & Intellectual Property (HKI) portal, balancing academic authority with modern clarity across public catalogs and admin workflows."
---

## Overview

**Portal Pusat Inovasi & HKI** is designed for a university's Innovation and Intellectual Property center. Its audience spans academic researchers, inventors, industry partners, students, and internal HKI administrators. The interface must feel trustworthy, authoritative, and effortless to scan—never cluttered or overly ornamental.

The visual direction follows a **Clean Institutional UI** approach: generous whitespace on crisp white (`#FFFFFF`) and cool slate (`#F8FAFC`) surfaces, anchored by deep academic navy (`#0F172A` and `#1E3A8A`) and a decisive bright blue action accent (`#2563EB`). Structural clarity relies on consistent 1px hairline borders, clear typographic hierarchy, and unmistakable color-coded HKI status badges across both public discovery pages (`1366px` desktop, `360px` mobile) and the internal Admin Dashboard.

## Colors

The color system preserves the portal's institutional palette while providing full semantic light and dark role pairs that meet WCAG AA contrast (`>= 4.5:1`).

- **Brand & Institutional Anchors:** `navy-ink` (`#0F172A`) for high-authority headings and primary ink, `navy-primary` (`#1E3A8A`) for institutional headers and navigation anchors, and `accent-blue` (`#2563EB`) for primary call-to-action buttons and interactive focus states.
- **Surfaces:** Crisp white (`#FFFFFF`) for cards and elevated containers over a subtle cool-gray canvas (`#F8FAFC`) to separate content blocks without heavy shadows.
- **HKI Status Semantics:** Consistent across the public catalog, innovation detail pages, and the Admin CRUD table—Green (`terdaftar`) for *Terdaftar*, Amber (`proses`) for *Proses*, Blue (`diajukan`) for *Diajukan*, and Red (`ditolak` / `error`) for *Ditolak*. Always pair status color with a clear text label or icon.

```yaml
colors:
  navy-ink: "#0F172A"
  navy-primary: "#1E3A8A"
  accent-blue: "#2563EB"
  surface-white: "#FFFFFF"
  surface-subtle: "#F8FAFC"
  border-hairline: "#E2E8F0"
  light:
    primary: "#1E3A8A"
    on-primary: "#FFFFFF"
    primary-container: "#DCE1FF"
    on-primary-container: "#00164E"
    secondary: "#2563EB"
    on-secondary: "#FFFFFF"
    secondary-container: "#DBE1FF"
    on-secondary-container: "#00174B"
    tertiary: "#4B1C00"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#FFDBCB"
    on-tertiary-container: "#341100"
    error: "#BF0715"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000B"
    background: "#F8FAFC"
    on-background: "#0F172A"
    surface: "#FFFFFF"
    surface-dim: "#E2E8F0"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F8FAFC"
    surface-container: "#F1F5F9"
    surface-container-high: "#E2E8F0"
    surface-container-highest: "#CBD5E1"
    on-surface: "#0F172A"
    surface-variant: "#F1F5F9"
    on-surface-variant: "#475569"
    outline: "#64748B"
    outline-variant: "#CBD5E1"
    inverse-surface: "#0F172A"
    inverse-on-surface: "#F8FAFC"
    inverse-primary: "#B6C4FF"
    terdaftar: "#006D30"
    on-terdaftar: "#FFFFFF"
    terdaftar-container: "#DCFCE7"
    on-terdaftar-container: "#00210A"
    proses: "#9B4500"
    on-proses: "#FFFFFF"
    proses-container: "#FEF3C7"
    on-proses-container: "#331200"
    diajukan: "#2151DA"
    on-diajukan: "#FFFFFF"
    diajukan-container: "#DBEAFE"
    on-diajukan-container: "#001551"
  dark:
    primary: "#B6C4FF"
    on-primary: "#05297A"
    primary-container: "#1E3A8A"
    on-primary-container: "#DCE1FF"
    secondary: "#B4C5FF"
    on-secondary: "#002A78"
    secondary-container: "#0053DB"
    on-secondary-container: "#EFF0FF"
    tertiary: "#FFB691"
    on-tertiary: "#552000"
    tertiary-container: "#6E2C00"
    on-tertiary-container: "#FFDBCB"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000B"
    on-error-container: "#FFDAD6"
    background: "#031427"
    on-background: "#E2E8F0"
    surface: "#0B1C30"
    surface-dim: "#031427"
    surface-bright: "#2A3A4F"
    surface-container-lowest: "#031427"
    surface-container-low: "#0B1C30"
    surface-container: "#102034"
    surface-container-high: "#1B2B3F"
    surface-container-highest: "#26364A"
    on-surface: "#F1F5F9"
    surface-variant: "#1E293B"
    on-surface-variant: "#CBD5E1"
    outline: "#94A3B8"
    outline-variant: "#334155"
    inverse-surface: "#F1F5F9"
    inverse-on-surface: "#0F172A"
    inverse-primary: "#1E3A8A"
    terdaftar: "#79DB8D"
    on-terdaftar: "#003916"
    terdaftar-container: "#005323"
    on-terdaftar-container: "#C5FFCA"
    proses: "#FFB68E"
    on-proses: "#532200"
    proses-container: "#763300"
    on-proses-container: "#FFDBCA"
    diajukan: "#B7C4FF"
    on-diajukan: "#002682"
    diajukan-container: "#0039B5"
    on-diajukan-container: "#DCE1FF"
```

## Typography

Typography pairs **Plus Jakarta Sans** for crisp geometric authority in headlines and navigation with **Instrument Sans** for highly legible body copy, table cells, and form controls. **Spline Sans Mono** is reserved for HKI registration numbers, application IDs, and tabular dates so alphanumeric codes align cleanly.

Every display level above `32px` defines a corresponding `-mobile` token (`<= 32px`) for `360px` viewports. Use tabular numerals (`font-variant-numeric: tabular-nums`) in KPI stat cards and admin data tables.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: -0.15px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 16px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.3px
  mono-md:
    fontFamily: "Spline Sans Mono"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

The portal uses a **Responsive Fixed-Max-Width Grid** on desktop (`1366px` viewport, max container width `1240px`, 12 columns, `24px` gutters) and a **Fluid Single-Column Grid** on mobile (`360px` viewport, 4 columns, `16px` page margins, `16px` gutters).

- **Reflow Rules:** 3-column innovation catalog grids and 4-column stat cards collapse cleanly to 1-column stacks on `360px` mobile. Search bars and HKI filter dropdowns stack vertically at `100%` width on mobile with zero horizontal overflow, while the top navbar collapses into a hamburger drawer.
- **Admin Dashboard:** Uses a fixed `240px` left sidebar on desktop and a collapsible top/drawer navigation on smaller viewports, paired with a comfortable table density (`12px` vertical cell padding) for scanning `innovations` records.
- **Spacing Rhythm:** Built on an `8px` base scale (with a `4px` micro-step). Keep internal component padding (`gutter-sm`, `gutter-md`) distinct from section and page margins (`section`, `page-margin`).

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 56px
  page-margin: 24px
```

## Elevation & Depth

Hierarchy is conveyed primarily through **Tonal Layering** and **Low-Contrast Hairline Borders** rather than heavy drop shadows:

- **Base Canvas vs. Cards:** Place `#FFFFFF` cards (`surface`) on `#F8FAFC` (`background` / `surface-container-low`) with a crisp `1px solid` border (`outline-variant`).
- **Interactive Hover & Popovers:** Cards may lift subtly on hover using a diffused, low-opacity navy-tinted ambient shadow (`0 8px 24px -4px rgba(15, 23, 42, 0.08)`). Dropdowns, modals, and mobile navigation drawers use `0 16px 32px -8px rgba(15, 23, 42, 0.12)` paired with a `1px` hairline border.
- **Flat Tables & Badges:** Data tables and status badges remain completely flat, relying on subtle background fills and hairline dividers.

## Shapes

The shape language is crisp, structured, and modern—avoiding overly playful pill cards while keeping interactive controls approachable.

- **Cards & Containers:** `12px` (`md`) for innovation cards, KPI stat cards, and admin panels; `16px` (`lg`) for hero media frames and modals.
- **Buttons & Inputs:** `8px` (`DEFAULT`) for action buttons, search inputs, and filter dropdowns.
- **Badges & Chips:** `9999px` (`full`) for HKI status pills (*Terdaftar*, *Proses*, *Diajukan*, *Ditolak*) and `6px` (`sm`) for rectangular HKI type tags (*Paten*, *Hak Cipta*, *Desain Industri*, *Merek*).

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Motion is crisp, purposeful, and understated—reinforcing institutional reliability.

- **Interactive Feedback:** Button hovers, focus rings, and filter selections respond within `120ms` (`state-change`) so the portal feels immediate.
- **Surface Transitions:** Mobile hamburger drawers, filter dropdowns, and detail tabs enter over `220ms` (`surface-enter`) with a smooth deceleration curve and exit over `150ms` (`surface-exit`).
- **Restraint:** Never animate layout-triggering properties; animate only `transform`, `opacity`, `background-color`, and `border-color`. Always respect `prefers-reduced-motion`.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

All interface copy is written in clear, formal yet accessible **Bahasa Indonesia** suited to a university research and HKI office.

- **Tone of Voice:** Objective, supportive, and institutional—clear and encouraging for inventors without marketing hype or bureaucratic jargon.
- **Capitalisation:** Use Title Case for primary navigation, page headers, and CTA buttons (*Jelajahi Katalog Inovasi*, *Ajukan Konsultasi HKI*, *Login Admin*), and Sentence case for descriptions, table cells, and helper text.
- **Terminology:** Standardize core domain terms: *Inovasi*, *Inventor*, *Program Studi*, *Jenis HKI* (*Paten*, *Hak Cipta*, *Desain Industri*, *Merek*), *Status HKI* (*Terdaftar*, *Proses*, *Diajukan*, *Ditolak*), and *Nomor Permohonan / Sertifikat*.
- **Button Labels:** Use specific verb-object phrases (*Lihat Detail*, *Tambah Inovasi*, *Simpan Perubahan*, *Hapus Data*) rather than generic labels like *OK* or *Kirim*.
- **Empty & Error States:** Explain clearly what happened and offer a direct next step (e.g., *"Tidak ada inovasi yang sesuai dengan filter. Reset filter untuk melihat seluruh katalog."*).
- **Numbers & Dates:** Format dates in Indonesian long or medium style (`14 Mei 2026`) and use periods for thousand separators (`1.240 Inovasi`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
