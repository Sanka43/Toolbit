# Toolbit design tokens: "Pixel-Bit"

Source of truth for the redesign. Mockup: `docs/design/home-mockup.html`. Brand files: `resources/images/brand/`.

## Theme rule
- Default follows `prefers-color-scheme`. A toggle stores `light` | `dark` in `localStorage('theme')` and sets `data-theme` on `<html>` (inline head script, before CSS paints, to avoid a flash).
- Tailwind: `darkMode: ['variant', ['&:where([data-theme=dark], [data-theme=dark] *)', '@media (prefers-color-scheme: dark) { &:where(:root:not([data-theme=light]), :root:not([data-theme=light]) *) }']]`, or simpler: CSS variables below + `dark:` mapped to `[data-theme=dark]` and the script always sets the attribute.

## Colour (CSS variables, map to Tailwind `colors` via `rgb(var(--x) / <alpha-value>)` or plain `var()`)

| Token | Light | Dark | Use |
|---|---|---|---|
| `--bg` | `#F7F9FC` | `#0B1220` | page |
| `--surface` | `#FFFFFF` | `#111A2E` | cards, header |
| `--surface-2` | `#EEF3FB` | `#16213A` | wells, inputs, chips |
| `--line` | `#DCE3EE` | `#22304D` | borders, hairlines |
| `--ink` | `#101828` (navy) | `#F1F5F9` | headings, body |
| `--ink-2` | `#475467` | `#A3B1C6` | secondary text (≥4.5:1 on bg) |
| `--brand` | `#2563EB` | `#3B82F6` | primary buttons, links, logo blue |
| `--brand-ink` | `#1D4ED8` | `#93C5FD` | link text on surface (AA) |
| `--brand-soft` | `#DBE7FE` | `#172B55` | badges, focus halos |
| `--accent` | `#22D3EE` | `#22D3EE` | **accent only**: pixel particles, grid glints, the active dot. Never text on white (fails contrast). |
| `--navy` | `#101828` | `#020617` | logo cut, footer bg |
| `--ok` / `--warn` | `#067647` / `#B54708` | `#47CD89` / `#FDB022` | always paired with an icon + word |

## Type
- Headings: **Space Grotesk** 600/700, `letter-spacing:-0.02em`. Body/UI: **Inter** 400/500/600. Self-host WOFF2 (latin subset) via Vite, `font-display: swap`, preload the two used most.
- Scale (px): 12 · 14 · 16 (body) · 18 · 20 · 24 · 30 · 40 · 56 (hero, `clamp(2.25rem, 6vw, 3.5rem)`).
- Numbers in badges/versions: `font-variant-numeric: tabular-nums`; mono only for `owner/repo` (`ui-monospace`).

## Space, radius, shadow
- Space: 4 · 8 · 12 · 16 · 24 · 32 · 48 · 64 · 96.
- Radius: `--r-sm 8px` (chips, inputs), `--r 14px` (cards), `--r-lg 20px` (hero search). Pill only for platform badges.
- **Signature cut**: `--cut: 14px`. Cards use one cut corner (bottom-right, like the logo's navy wedge):
  `clip-path: polygon(0 0,100% 0,100% calc(100% - var(--cut)),calc(100% - var(--cut)) 100%,0 100%)`. Border is drawn by a 1px wrapper background (clip-path removes normal borders' corner). Small cards: `--cut: 10px`.
- Shadow: `0 1px 2px rgb(16 24 40 / .06), 0 8px 24px -12px rgb(37 99 235 / .25)` on hover only. Dark: no shadow, brighter border.

## Motion
- Durations 120ms (hover) / 220ms (enter) / 600ms (pixel particles). Easing `cubic-bezier(.2,.7,.2,1)`.
- Hover on cards: lift 2px, border → `--brand`, 3 pixel blocks (6px squares, blue/cyan) pop out of the cut corner and fade.
- `@media (prefers-reduced-motion: reduce)`: no lift, no particles, no grid drift; colour change only.

## Pattern
- Hero pixel grid: 24px grid lines at 6% `--brand`, masked by a radial gradient, plus a few 24px cells filled at 10–18% brand/cyan. Pure CSS, no image.

## Components (Blade, Phase: Pixel)
`x-button` (primary/secondary/ghost, ≥40px tall) · `x-card` (cut corner, `size=sm|md`) · `x-badge` (platform, version) · `x-section-heading` (eyebrow pixel square + h2 + lead) · `x-category-chip` (compact card) · `x-search` (hero + header).

## Ads
Central ad slot sits only between SEO sections or after "How it works", labelled "Advertisement", never inside or next to a tool card or download card.
