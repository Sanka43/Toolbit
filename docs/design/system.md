# Toolbit design system (v1)

For Pixel: implement in Tailwind (`tailwind.config.js` `theme.extend`) + Blade components in `resources/views/components/`. Source: BLUEPRINT §3, §9, §12. Light theme only for v1.

## 1. Colour tokens

| Token | Hex | Use |
|---|---|---|
| `primary` | #2563EB | Primary buttons, links, active nav, focus ring |
| `primary-dark` | #1D4ED8 | Primary hover/pressed, link hover |
| `primary-soft` | #EFF6FF | Icon tiles, selected chips, active nav bg |
| `bg` | #FFFFFF | Page, cards |
| `bg-subtle` | #F8FAFC | Alternating sections, footer, inputs at rest |
| `ink` | #0F172A | Headings, body text (16.7:1 on white) |
| `ink-muted` | #64748B | Secondary text, meta (4.8:1, AA body OK) |
| `ink-faint` | #94A3B8 | Placeholders and disabled text only, never info |
| `line` | #E2E8F0 | Borders, dividers |
| `line-strong` | #CBD5E1 | Input borders, card hover border |
| `success` / `success-soft` | #15803D / #F0FDF4 | Copied, valid, done |
| `warning` / `warning-soft` | #B45309 / #FFFBEB | Soft limits, notices |
| `danger` / `danger-soft` | #B91C1C / #FEF2F2 | Errors, invalid input |

Text on `primary` is always white (5.2:1). Status colours pair text colour on its `-soft` bg with a 1px border of the same hue at 30% (`border-success/30`). Never convey state by colour alone: add an icon or word.

## 2. Typography

Font: system stack `ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif` (no web font, fastest). Mono for code/tool output: `ui-monospace, SFMono-Regular, Menlo, Consolas, monospace`.

| Role | Mobile | ≥md | Weight | Tailwind |
|---|---|---|---|---|
| Display (hero H1) | 30/36 | 48/56 | 800 | `text-3xl md:text-5xl font-extrabold tracking-tight` |
| H1 (page) | 28/34 | 36/44 | 700 | `text-[28px] leading-[34px] md:text-4xl font-bold tracking-tight` |
| H2 (section) | 22/28 | 28/36 | 700 | `text-[22px] leading-7 md:text-[28px] md:leading-9 font-bold` |
| H3 (card title) | 16/24 | 18/28 | 600 | `text-base md:text-lg font-semibold` |
| Body | 16/26 | 16/26 | 400 | `text-base leading-[26px]` |
| Small / meta | 14/20 | 14/20 | 400–500 | `text-sm` |
| Caption / label | 12/16 | 12/16 | 600 | `text-xs font-semibold uppercase tracking-wide` |

Prose (SEO content): `max-w-prose`, body size, `ink`; headings use H2/H3.

## 3. Spacing, layout, radius, shadow

- Base unit 4px; use Tailwind scale only: 1, 2, 3, 4, 6, 8, 12, 16, 20.
- Container: `mx-auto max-w-6xl px-4 sm:px-6 lg:px-8` (1152px content).
- Section rhythm: `py-12 md:py-16`; section heading to content `mb-6 md:mb-8`.
- Grid gaps: cards `gap-4 md:gap-6`.
- Radius: `rounded-md` (6px) inputs/small buttons, `rounded-lg` (8px) buttons, `rounded-xl` (12px) cards, `rounded-full` chips/search.
- Shadow: cards flat (`border border-line`); hover `shadow-sm` + `border-line-strong`. Dropdown/menu `shadow-lg`. No other shadows.
- Breakpoints: Tailwind defaults (`sm 640, md 768, lg 1024, xl 1280`). Design floor 360px: nothing may scroll horizontally at 360.

## 4. Interaction & focus

- Focus (all interactive): `focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 focus-visible:ring-offset-white`. Never remove focus without this.
- Hit target min 44×44px on mobile (`min-h-11`).
- Buttons: primary `bg-primary text-white hover:bg-primary-dark active:bg-primary-dark`, `h-11 px-5 rounded-lg font-semibold`; secondary `bg-white border border-line-strong text-ink hover:bg-bg-subtle`; ghost `text-primary hover:bg-primary-soft`. Disabled `opacity-50 cursor-not-allowed`.
- Inputs: `h-11 rounded-md border border-line-strong bg-white px-3 text-base` (16px avoids iOS zoom); error `border-danger` + message `text-sm text-danger` below, linked via `aria-describedby`.
- Links in prose: `text-primary underline underline-offset-2 hover:text-primary-dark`.
- Motion: `transition-colors duration-150`; respect `motion-reduce:transition-none`.

## 5. Components

### Header (`x-header`)
- `sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-line`, height `h-16`.
- Left: wordmark **Toolbit**: `text-xl font-extrabold tracking-tight text-ink`, the "bit" in `text-primary`; links to `/`, `aria-label="Toolbit home"`. Optional 24px logo mark (`icon-logo`) before it.
- Centre/right (≥lg): nav Home `/`, All Tools `/all-tools`, Categories `/categories`, Blog `/blog`, About `/about`, Contact `/contact`. Items `text-sm font-medium text-ink-muted hover:text-ink px-3 py-2 rounded-md`; current page `text-primary bg-primary-soft` + `aria-current="page"`.
- Right (≥md): compact search icon button → focuses hero search on `/`, else opens search overlay (same component as hero search).
- <lg: hamburger button (`icon-menu`, 44×44, `aria-expanded`, `aria-controls="mobile-menu"`).
- Mobile menu: full-width panel under header, `bg-white border-b border-line shadow-lg`; search field on top, then nav as stacked rows `h-12 px-4 text-base font-medium border-b border-line`. Esc and link click close it; focus returns to the toggle; body scroll locked while open. Alpine `x-data="{open:false}"`.

### Footer (`x-footer`)
- `bg-bg-subtle border-t border-line mt-16`, `py-12`.
- Grid: `grid-cols-2 md:grid-cols-4 gap-8`. Col 1 (full width on mobile, `col-span-2 md:col-span-1`): wordmark + one-line tagline `text-sm text-ink-muted`. Cols: **Categories** (8 links), **Popular tools** (6 links), **Company** (About, Contact, Blog, Privacy Policy, Terms).
- Column title: caption style `text-ink`. Links `text-sm text-ink-muted hover:text-primary`, `space-y-2`.
- Bottom bar `border-t border-line mt-10 pt-6 text-sm text-ink-muted`: "© 2026 Toolbit", right: "Files are processed in your browser where possible." (only true claims).

### Hero search (`x-search`)
- Form `role="search"`, GET `/all-tools?q=` (works without JS); JS adds instant suggestions.
- Field: `h-14 w-full rounded-full border border-line-strong bg-white pl-12 pr-28 text-base shadow-sm`, `icon-search` 20px at left `text-ink-faint`. Submit button inside right: primary, `h-10 rounded-full px-5`, label "Search". At <sm label hidden, icon only (`aria-label="Search tools"`).
- Visible `<label class="sr-only">Search tools</label>`; placeholder "Search 50+ free tools, e.g. word counter".
- Suggestions: listbox under field, `rounded-xl border border-line bg-white shadow-lg mt-2 max-h-80 overflow-auto`, max 8 rows: category icon 20px + tool name + category `text-xs text-ink-muted`. Arrow keys move, Enter opens, Esc closes (`role="combobox"` pattern). Empty: "No tools match "x". Browse all tools →".
- Header/overlay variant: same, `h-11`, no shadow.

### Breadcrumbs (`x-breadcrumbs`)
- `<nav aria-label="Breadcrumb"><ol>`; `text-sm text-ink-muted flex flex-wrap items-center gap-1`, separator `icon-chevron-right` 14px `text-ink-faint` (`aria-hidden`).
- Links `hover:text-primary`; last item `text-ink font-medium`, `aria-current="page"`, not a link.
- Pattern: Home › {Category} › {Tool} (› How to use). At 360px truncate the middle item `max-w-[10rem] truncate`.
- Emits BreadcrumbList JSON-LD via SeoManager (same items).
- Placement: top of page under header, `pt-6 pb-2`.

### Tool card (`x-tool-card`)
- Whole card is one `<a>`: `group flex gap-4 rounded-xl border border-line bg-white p-4 md:p-5 hover:border-line-strong hover:shadow-sm` + focus ring.
- Icon tile: `size-10 rounded-lg bg-primary-soft text-primary grid place-items-center`, category icon 20px (tool may supply its own icon).
- Text: name H3 `text-ink group-hover:text-primary`; description `text-sm text-ink-muted line-clamp-2 mt-1`.
- Optional badge top-right: "New" `text-xs font-semibold text-primary bg-primary-soft rounded-full px-2 py-0.5`. No ratings, no fake usage counts.
- Grid: `grid-cols-1 sm:grid-cols-2 lg:grid-cols-3` (4 cols `xl:` on All Tools only).

### Category card (`x-category-card`)
- `<a>`: `flex flex-col rounded-xl border border-line bg-white p-5 hover:border-primary hover:shadow-sm` + focus ring.
- Icon tile `size-12 rounded-xl bg-primary-soft text-primary`, icon 24px; name H3 `mt-4`; tool count `text-sm text-ink-muted` ("12 tools", from published modules only); arrow `icon-arrow-right` 16px `text-primary` bottom, nudges `group-hover:translate-x-0.5`.
- Grid: `grid-cols-2 md:grid-cols-4 gap-4`. At 360px: padding `p-4`, icon tile `size-10`, description hidden.

### Ad slot (`x-ad-slot name="..."`)
- Renders **nothing** (no element, no script) when `config('ads.enabled')` is false (default) or the slot is disabled.
- When on: `<aside aria-label="Advertisement" class="my-8 mx-auto w-full max-w-[728px] text-center">` with label "Advertisement" `text-xs text-ink-faint mb-1`, inner reserved box `min-h-[100px] md:min-h-[90px] bg-bg-subtle rounded-md` (reserve height: no layout shift).
- Allowed slots: `home-banner` (between Popular tools and Recently added), `tool-below-results` (after results panel, ≥ 32px / `mt-8` below the last control), `tool-side` (≥lg only, sticky right rail, 300 wide, outside tool column), `content-mid` (between SEO sections), `blog`.
- Never: inside or adjacent to the tool panel/controls, above the tool on mobile, styled like a button, or more than 3 per page.

## 6. Category icons (inline SVG Blade components)

24×24 viewBox, `fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"`, `aria-hidden="true"`. Hand-drawn in `resources/views/components/icons/`, no library.

| Category | Slug | Component | Motif |
|---|---|---|---|
| Text & Writing | `text-tools` | `<x-icons.type>` | Letter "T" with baseline |
| Image | `image-tools` | `<x-icons.image>` | Frame, sun dot, mountain |
| PDF | `pdf-tools` | `<x-icons.file-text>` | Page with folded corner + 2 lines |
| Math & Calculators | `calculators` | `<x-icons.calculator>` | Calculator body, screen, 4 keys |
| Developer | `developer-tools` | `<x-icons.code>` | `</>` brackets |
| Generators | `generators` | `<x-icons.sparkles>` | One large + one small 4-point star |
| Internet & Network | `network-tools` | `<x-icons.globe>` | Circle, meridian, equator |
| Date & Time | `date-time-tools` | `<x-icons.clock>` | Circle with hands at 10:10 |

Utility icons: `search`, `menu`, `x` (close), `chevron-right`, `arrow-right`, `copy`, `check`, `alert-circle`, `logo`. Slugs other than `text-tools`, `image-tools`, `developer-tools` are proposals; Atlas confirms.

## 7. Homepage wireframe (§3 order)

```
[Header: Toolbit | Home All Tools Categories Blog About Contact | search ]
-------------------------------------------------------------------------
HERO  bg-subtle, py-16 md:py-24, centred, max-w-2xl
  H1 "Free online tools that just work"
  p  ink-muted "Text, image, PDF, developer and everyday tools. Fast, private, no sign-up."
  [ (search) Search 50+ free tools...                      [Search] ]
  chips: Word Counter · JSON Formatter · QR Code · Image Compressor
-------------------------------------------------------------------------
POPULAR TOOLS      H2 + "View all →" right          tool cards 1/2/3 cols (6)
[ad: home-banner]  (only when ads enabled)
RECENTLY ADDED     H2, tool cards with "New" badge (3–6)
CATEGORIES   bg-subtle   H2 + "All categories →"   category cards 2/4 cols (8)
RECOMMENDED  H2   tool cards (6), editorially picked
LATEST ARTICLES  H2 + "Blog →"   article cards 1/3 cols (3): title, 2-line excerpt, date
-------------------------------------------------------------------------
[Footer]
```
- Hide a section entirely if it has no published items (no empty placeholders, rule 6).
- 360px: hero `py-12`, H1 30px, chips scroll horizontally in one row (`overflow-x-auto snap-x`, the only allowed horizontal scroll), all card grids single column except categories (2 cols).

## 8. Category page wireframe (`/text-tools` etc.)

```
[Header]
Breadcrumbs: Home › Text & Writing
HEAD  flex: icon tile 48 + H1 "Text & Writing Tools"
      p ink-muted intro (1–2 sentences), "7 tools"
FILTER  small search input "Filter text tools" (client-side, h-11, max-w-sm)
GRID    tool cards 1 / 2 / 3 cols, alphabetical or curated order
[ad: content-mid]
ABOUT   SEO prose section (H2s, max-w-prose), real content only
OTHER CATEGORIES  H2, category cards row (other 7), 2/4 cols
[Footer]
```
- Filter empty state: "No text tools match "x"." + link "Search all tools".
- Desktop: content `max-w-6xl`; no side rail on category pages.

## 9. States (shared)

- Loading lists/suggestions: skeleton blocks `bg-line/60 rounded-md animate-pulse motion-reduce:animate-none`, same size as final cards.
- Empty: icon 32px `text-ink-faint`, one line `text-ink-muted`, one action link.
- Error: `danger-soft` box, `alert-circle` icon, plain message + retry action. `role="alert"`.
- Success (copied etc.): button label swaps to `check` + "Copied" for 2s, `aria-live="polite"`.
