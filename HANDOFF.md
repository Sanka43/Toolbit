# HANDOFF

## Done
- Phase 1 (M1): Laravel 13, Tailwind v4 + Alpine via Vite, layout/header/footer/search/breadcrumbs/cards/ad slot (off), routes `/`, `/all-tools`, `/categories`, `/blog`, `/about`, `/contact`, `/privacy`, `/{category}`; CI + SSH deploy workflow (`docs/DEPLOY.md`); Vera QA fixes (`b567417`).
- 2026-12-08: direction changed. Tools live in their own public GitHub repos (any account/org, `owner/repo` per tool); toolbit.vip is a catalogue with a page per tool and a download button to the GitHub release asset (repo releases page as fallback). Docs updated: BLUEPRINT §1,4–7,10,11,13,15,17–20, CLAUDE.md, TEAM.md Phase 2.

- 2026-12-11 (Pixel, tasks 2.5/2.7): default tool page (`tools/show.blade.php`): hero, per-platform download card with UA-first ordering, Play in browser, screenshot gallery and lightbox, features, install tabs taken from `how-to-install.md` H2s, escaped release notes, details, related tools. Supporting page redesigned. 2D GameHub screenshots, LICENSE and credit added.
- 2026-12-11 (Pixel): tool pages emit SoftwareApplication JSON-LD (`app/Core/StructuredData.php`) from manifest data, with no ratings and no offers, because the manifest has no free/price field. FAQPage JSON-LD comes from an index.md `## FAQ`/`## Frequently asked questions` section with `###` questions. iloader non-endorsement line added.
- 2026-12-12 (Pixel): Pixel-Bit redesign (uncommitted). Tokens as CSS vars in `app.css` mapped onto the existing Tailwind colour names; dark = `data-theme` on `<html>` (head script, system default, saved toggle). Self-hosted Inter + Space Grotesk in `resources/fonts/`. Components: `x-card` (cut corner), `x-button`, `x-badge`, `x-section-heading`, `x-brand.logo`, `x-theme-toggle`, `x-pixel-bits`. Home uses Quill's copy; FAQ text in `config/home.php`.
- 2026-12-12 (Sanka bot): home rebuilt from Sanka's `home_desktop.html` (uncommitted): `pages/home.blade.php`, `x-home.heading`, `x-home.tool-card`. Shared header/footer, fonts (Radio Canada Big, Wix Madefor Display, Red Hat Mono, self-hosted) and 1152px content width changed site-wide; other pages keep their Pixel-Bit cards. Demo counts/posts/sponsor text from the design were not used. Mobile/tablet layout follows `home_mobile.html`; checked 320–1280px, no horizontal overflow.
- 2026-12-12 (Sanka bot): blog posts (uncommitted). Source `content/blog/<slug>.md`, `php artisan blog:sync` fills `blog_posts` (needs the new migration), page at `/blog/{slug}`, images in `resources/images/blog/`. First post `iloader-guide`. Added `/sitemap.xml`, robots Sitemap line, BlogPosting JSON-LD, og:image. iloader updated to 2.4.4.
- 2026-12-12 (Sanka bot): tool pages rebuilt from Sanka's `tool_page_vaultbox_desktop.html` (uncommitted): `tools/show.blade.php`, `tools/supporting.blade.php`, `x-tool.{panel,sidebar,download-card}`. `ToolController::overview()` splits index.md into intro / H2 cards / FAQ accordion. Design's "Requirements" card not built: the manifest has no such field.
- 2026-12-25 (Pixel, GSC plan `docs/seo/gsc-2026-12-25-plan.md`): new titles/meta (revanced-manager x2, iloader-guide, pairing-file post), internal links B1/B2, SoftwareApplication JSON-LD without `codeRepository` plus `author` (repo owner), `datePublished` (release date), `image`/`screenshot` (built assets only); JSON-LD parse test on every tool page. Depth added to termux, yt-dlp; network-tools copy rewritten to its real tools; category intro now sits above the grid (`pages/category.blade.php` splits at the first H2). Nova's ventoy/scrcpy posts linked from their tool pages.
- 2026-12-25 (Pixel, sprint B + OS detect, uncommitted): tool page shows "More in <category>" (`ToolRegistry::sameCategory`) then "Related tools" (other categories, most shared platforms first, no repeats, published only). Install guides end with a "Next step" link (`ToolRegistry::nextStep`: newest published blog post with `tool:` = slug, else a same-category tool). Download card maps each asset to a platform via `app/Core/AssetPlatform.php` (filename extension, declared platform as fallback), detects OS from `userAgentData.platform` + UA, selects and moves that asset first with "Your system"; `<noscript>` lists every download. Links unchanged and server-rendered.
- 2026-12-26 (Forge, install-page merge): `install_page: false` in tool.json (migration adds `tools.install_page`, default true). Set on heretic, 2d-gamehub, artex, exebundle, idevice-pair, imagemagick, material-files, powertoys, superpowers: guide renders in the tool page `#install` panel (intro, platform tabs, other H2s), `/<slug>/how-to-install` 301s to `/<slug>#install`, dropped from sitemap/sidebar; internal links repointed. magisk, revanced-manager, sidestore guides deepened from upstream docs. Hub intros: `content/hubs/{categories,all-tools}.md`; games + developer-tools intros rewritten to the tools actually listed.

## Next
- Deploy must run `php artisan migrate` then `tools:sync`, or merged tools keep serving their install page.
- Re-check GSC around 2027-01-05; then decide on the 5 thin guides not merged (altstore, app-manager, cinetic, scrcpy, syncthing).
- `/all-tools` is crawled but not in the sitemap (a test asserts it's absent); decide whether to add it.
- Re-check the 4 retitled URLs in Search Console after 7 and 14 days. `/scrcpy` title renders 65 chars (not in plan). Blog hero images have no `srcset` (iloader 1280px shown at ~634px).
- Deploy runs `blog:sync` but not `tools:sync` or the category seeder; run those on the server or tool pages 404.
- `/<slug>/download` page (BLUEPRINT §12) is not built. Release resolver should fill `release_notes`. Copy button for code blocks; arrow-key nav for install tabs.
- Phase 2 (TEAM.md): manifest schema + `tools:sync`, tools table migration, ToolRegistry, tool page + download button, `tool:create`, first real tool page, staging.
- Needs from Sanka: list of existing tool repos and their platforms.

## Gotchas
- Merged guides keep `how-to-install.md` as their source; don't delete it or the `#install` panel disappears.
- Asset→platform mapping lives only in `AssetPlatform::EXTENSIONS`; don't add a second map in JS or Blade.
- Use token classes (`bg-surface`, `text-ink`, `text-primary-ink`), never `bg-white`, or dark mode breaks.
- Tool data lives in `tools/<slug>/tool.json` (data only); no PHP per tool. `modules/` is not used.
- Tool routes must register before the `/{category}` catch-all.
- Don't write `@context` literally in Blade; layout uses `'@'.'context'`.
- Front matter parser is flat `key: value` only; lists go in `tool.json`, not frontmatter.
- Empty `/blog`, empty `/all-tools`, empty categories and search results are `noindex`.
- `vite.config.js` `moduleEntries` spot is now for tool screenshots/per-tool assets.
- Screenshots are built through `globSync` entries in `vite.config.js` and served with `Vite::asset()`; never link `tools/*/screenshots` directly.
- `sr-only` text inside overflow/scroll containers needs a `relative` parent, or it causes horizontal overflow at 360px.
- The tool page drops `index.md`'s H1 (the header has the H1); text before the first H2 becomes the Overview card.
- Hero grid uses `grid-cols-[minmax(0,1fr)]`; a bare `1fr` grows with long words and overflows at 360px.
