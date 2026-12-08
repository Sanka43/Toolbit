# Default tool page (`/<tool-slug>`), spec v1

For Pixel. Uses tokens/components from `docs/design/system.md`. Source: BLUEPRINT §7, TEAM 2.4, CLAUDE.md (catalogue model). A tool may override this with `resources/views/tools/<slug>.blade.php`; this is the default, section-based layout. Every section renders only when its data exists (no placeholders, rule 6).

Data sources: **M** = `tool.json`/`index.md`, **G** = GitHub API (server-side, cached). Never invent versions, sizes, platforms, counts or licenses (rule 4).

## 1. Order

```
[Header]
Breadcrumbs: Home › {Category} › {Tool}
1 HERO           name, tagline, version, platforms, download block
2 SCREENSHOTS    gallery
3 FEATURES       list
[ad: content-mid]   (only here, see §8)
4 INSTALL        steps per platform (tabs)
5 RELEASE INFO   version, date, notes (changelog excerpt)
6 ABOUT          index.md prose (SEO content)
7 DETAILS        license, repo, supporting-page links
8 RELATED TOOLS
[Footer]
```
Desktop (≥lg): sections 1 full width; 2–7 in `max-w-6xl` single column (prose `max-w-prose`). No side rail ad on tool pages in v1.

## 2. Hero
- Container `bg-bg-subtle border-b border-line py-10 md:py-14`. Grid `lg:grid-cols-[1fr_380px] gap-10 items-start`.
- Left: app icon (M `icon`, 64px `rounded-xl`, else category icon tile `size-16`), H1 tool name (H1 style), tagline `text-lg text-ink-muted mt-2 max-w-xl`.
- Meta row `mt-4 flex flex-wrap gap-2 items-center text-sm text-ink-muted`: version chip `font-mono text-ink bg-white border border-line rounded-full px-2.5 py-0.5` ("v1.2.0", G latest tag, else M `version`), "Released 3 Dec 2026" (G `published_at`, `<time>`), platform badges (§4).
- Right: **Download card** (§3). At <lg it stacks under the meta row, full width.

## 3. Download card (the primary action)
`rounded-xl border border-line bg-white p-5 shadow-sm`, `id="download"`.

- **Detected platform first**: JS reads UA → if it matches a `downloads[].platform`, that entry becomes the big primary button; others listed below. No JS / no match → all entries equal, in manifest order.
- Primary button: full width, `h-12 rounded-lg bg-primary text-white font-semibold`, platform icon 20px + "Download for Windows"; sub-line inside card `text-xs text-ink-muted mt-1`: `{file} · {size}` (size only from M `size` or G asset `size`, formatted "48.2 MB"; omit if unknown).
- Other platforms: rows `h-11 flex items-center justify-between rounded-lg border border-line-strong px-3 hover:bg-bg-subtle`, left icon + `label`, right size `text-xs text-ink-muted` + `icon-download` 16px.
- **Web version** (`platform: "web"`): secondary button "Play in browser" with `icon-external-link`, opens in new tab (`rel="noopener"`), shown as the last row; if it is the only entry it becomes primary with label "Open web version".
- Divider then fallback link: ghost button "All releases on GitHub" `icon-github` + `icon-external-link`, → `https://github.com/{owner}/{repo}/releases`. Always present.
- Footnote `text-xs text-ink-muted mt-3`: "Downloads come directly from GitHub." (true by design).
- Link resolution (Forge): `url` from M or G asset `browser_download_url`; render only if host is allow-listed and path is in the declared repo, else drop that row.
- `<a download>` not used (cross-origin); plain links. Analytics event `download_click {slug, platform}` only (rule 9).

### States
| State | Card shows |
|---|---|
| Assets resolved | Buttons as above |
| Some platforms missing | Only resolved rows; badges still from M `platforms` but marked "via GitHub releases" in install tab |
| No assets / G failed, no M urls | No download rows; primary button becomes "Download from GitHub" → releases page, note "Builds are listed on the project's GitHub releases page." |
| No release at all | Primary "View on GitHub" → repo; version chip and release section hidden |
| Loading | Server-rendered from cache: no spinner. Never client-fetch GitHub. |

## 4. Platform badges
Pill `inline-flex items-center gap-1 rounded-full bg-white border border-line px-2.5 py-0.5 text-xs font-medium text-ink`, icon 14px. Only platforms in M `downloads`/`platforms`.
Inline SVG components (`components/icons/`, same stroke rules as system.md §6): `platform-windows` (4-pane window), `platform-android` (robot head with antennae), `platform-linux` (penguin-free: terminal `>_` box), `platform-macos` (rounded laptop), `platform-web` (globe, reuse `globe`). Plus `download`, `external-link`, `github` (simple mark outline).

## 5. Screenshots
- M `screenshots/` via Vite assets, with M `alt` per image (required; missing alt = not rendered).
- Mobile: horizontal scroll-snap row, `snap-x snap-mandatory overflow-x-auto gap-3`, items `w-[85%] shrink-0 rounded-xl border border-line`, `aspect` from image size (width/height attrs, no CLS).
- ≥md: grid `grid-cols-2 lg:grid-cols-3 gap-4`; first image `lg:col-span-2 lg:row-span-2`.
- Click/Enter → lightbox `<dialog>` full-screen `bg-ink/90`, image `max-h-[85vh]`, prev/next buttons 44px, Esc closes, focus trapped and restored. Lazy-load all but first.
- Phone-portrait shots (Android): show at `max-w-[240px]` so they don't dominate.

## 6. Features
H2 "Features". From M `features[]` (title + one line). Grid `sm:grid-cols-2 lg:grid-cols-3 gap-4`, item: `icon-check` in `size-8 rounded-lg bg-primary-soft text-primary`, title `font-semibold`, text `text-sm text-ink-muted`. For the games app, each included game can be a feature item.

## 7. Install steps
H2 "How to install". Tabs (`role="tablist"`), one per platform with steps; default tab = detected platform. 360px: tabs scroll horizontally. Ordered list, numbered circles `size-7 rounded-full bg-primary-soft text-primary text-sm font-semibold`. Code/commands in `font-mono text-sm bg-bg-subtle rounded-md px-3 py-2` with copy button. Include honest warnings where real (e.g. Windows SmartScreen for unsigned builds, Android "install unknown apps", Linux `chmod +x`) in `warning-soft` callout. If `how-to-install.md` exists, show short steps here + link "Full install guide →".

## 8. Ads (rule 8)
- Allowed: `content-mid` between Features and Install only; `blog` slot never on tool pages.
- Forbidden: inside/next to hero or download card, above the fold on mobile, between download rows, near any GitHub link, styled like a button. Min `mt-12` from the download card; never on `/<slug>/download`.

## 9. Release info
H2 "Latest release". Card `rounded-xl border border-line p-5`: tag (mono), date, "View release on GitHub ↗". Body = G release notes rendered as **escaped Markdown** (sanitised, no raw HTML, links `rel="nofollow noopener"`), collapsed to `max-h-64` with "Show full notes" toggle. Link to `/<slug>/changelog` if that page exists.

## 10. Details & supporting pages
`<dl>` grid `grid-cols-[auto_1fr] gap-x-6 gap-y-2 text-sm`: Version, Platforms, License (G `license.spdx_id`, linked to repo LICENSE; **row omitted** if GitHub reports none or `NOASSERTION`), Source (`owner/repo` ↗), Category.
Supporting links: list of pages that exist (How to install, Changelog, Download, per-platform) as `text-primary` links with `icon-arrow-right`.

## 11. Related tools
H2 "Related tools", 3 tool cards (system.md tool card), same category first. Hidden if none published.

## 12. `/<slug>/download` page
Breadcrumbs ... › Download. H1 "Download {Tool}". Same download card centred `max-w-md`, then table: platform, file, size, checksum (only if published in release), plus version, date, license. No ads.

## 13. Responsive summary
- 360px: hero stacks: icon+name, tagline, meta wraps, download card full width directly under (download button visible without scroll on 360×740). Gallery scrolls. Tabs scroll. Everything else single column.
- Desktop: hero two columns, download card right; content single column ≤1152px.

## 14. First tool check (6-in-1 games app)
Windows, Android, Linux rows + Web version row; features = the 6 games; Android shots portrait-sized. Versions/sizes/license only from its manifest/GitHub.

## Open questions (Atlas)
1. Does `downloads[]` support `platform: "web"` (url, no file)? Spec assumes yes.
2. Manifest fields `features[]`, `screenshots[].alt`, `icon`, `tagline` assumed; align with `docs/tool-manifest.md`.
3. UA-detected primary button: OK, or always manifest order?
