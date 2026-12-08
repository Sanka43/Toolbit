# HANDOFF

## Done
- Phase 1 (M1): Laravel 13, Tailwind v4 + Alpine via Vite, layout/header/footer/search/breadcrumbs/cards/ad slot (off), routes `/`, `/all-tools`, `/categories`, `/blog`, `/about`, `/contact`, `/privacy`, `/{category}`; CI + SSH deploy workflow (`docs/DEPLOY.md`); Vera QA fixes (`b567417`).
- 2026-12-08: direction changed. Tools live in their own public GitHub repos (any account/org, `owner/repo` per tool); toolbit.vip is a catalogue with a page per tool and a download button to the GitHub release asset (repo releases page as fallback). Docs updated: BLUEPRINT §1,4–7,10,11,13,15,17–20, CLAUDE.md, TEAM.md Phase 2.

## Next
- Phase 2 (TEAM.md): manifest schema + `tools:sync`, tools table migration, ToolRegistry, tool page + download button, `tool:create`, first real tool page, staging.
- Needs from Sanka: list of existing tool repos and their platforms.

## Gotchas
- Tool data lives in `tools/<slug>/tool.json` (data only); no PHP per tool. `modules/` is not used.
- Tool routes must register before the `/{category}` catch-all.
- Don't write `@context` literally in Blade; layout uses `'@'.'context'`.
- Front matter parser is flat `key: value` only; lists go in `tool.json`, not frontmatter.
- `/blog`, `/all-tools`, empty categories and search results are `noindex`.
- `vite.config.js` `moduleEntries` spot is now for tool screenshots/per-tool assets.
