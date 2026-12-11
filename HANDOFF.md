# HANDOFF

## Done
- Phase 1 (M1): Laravel 13, Tailwind v4 + Alpine via Vite, layout/header/footer/search/breadcrumbs/cards/ad slot (off), routes `/`, `/all-tools`, `/categories`, `/blog`, `/about`, `/contact`, `/privacy`, `/{category}`; CI + SSH deploy workflow (`docs/DEPLOY.md`); Vera QA fixes (`b567417`).
- 2026-12-08: direction changed. Tools live in their own public GitHub repos (any account/org, `owner/repo` per tool); toolbit.vip is a catalogue with a page per tool and a download button to the GitHub release asset (repo releases page as fallback). Docs updated: BLUEPRINT §1,4–7,10,11,13,15,17–20, CLAUDE.md, TEAM.md Phase 2.

- 2026-12-11 (Pixel, tasks 2.5/2.7): default tool page (`tools/show.blade.php`): hero, per-platform download card with UA-first ordering, Play in browser, screenshot gallery and lightbox, features, install tabs taken from `how-to-install.md` H2s, escaped release notes, details, related tools. Supporting page redesigned. 2D GameHub screenshots, LICENSE and credit added.
- 2026-12-11 (Pixel): tool pages emit SoftwareApplication JSON-LD (`app/Core/StructuredData.php`) from manifest data, with no ratings and no offers, because the manifest has no free/price field. FAQPage JSON-LD comes from an index.md `## FAQ`/`## Frequently asked questions` section with `###` questions. iloader non-endorsement line added.

## Next
- `/<slug>/download` page (BLUEPRINT §12) is not built. Release resolver should fill `release_notes`. Copy button for code blocks; arrow-key nav for install tabs.
- Phase 2 (TEAM.md): manifest schema + `tools:sync`, tools table migration, ToolRegistry, tool page + download button, `tool:create`, first real tool page, staging.
- Needs from Sanka: list of existing tool repos and their platforms.

## Gotchas
- Tool data lives in `tools/<slug>/tool.json` (data only); no PHP per tool. `modules/` is not used.
- Tool routes must register before the `/{category}` catch-all.
- Don't write `@context` literally in Blade; layout uses `'@'.'context'`.
- Front matter parser is flat `key: value` only; lists go in `tool.json`, not frontmatter.
- `/blog`, `/all-tools`, empty categories and search results are `noindex`.
- `vite.config.js` `moduleEntries` spot is now for tool screenshots/per-tool assets.
- Screenshots are built through `globSync` entries in `vite.config.js` and served with `Vite::asset()`; never link `tools/*/screenshots` directly.
- `sr-only` text inside overflow/scroll containers needs a `relative` parent, or it causes horizontal overflow at 360px.
- The tool page swaps `index.md`'s H1 for an H2 "About {name}" so the page keeps one H1.
- Hero grid uses `grid-cols-[minmax(0,1fr)]`; a bare `1fr` grows with long words and overflows at 360px.
