# Toolbit (toolbit.vip): Project Rules

Read this file and `HANDOFF.md` first. Full spec: `docs/BLUEPRINT.md` (open only the section your brief names). Team/owners: `docs/TEAM.md`.

## Stack
Laravel 13 (PHP 8.3+), Blade, Tailwind, Alpine.js/vanilla JS, Vite, MySQL, Pest/PHPUnit, GitHub Actions, Nginx, Cloudflare.

## Architecture (non-negotiable, changed 2026-12-08)
- Toolbit is a **catalogue**: tools are built and released in their own public GitHub repos, under any account or org (`owner/repo` in `tool.json`). Private repos are not supported. No tool runs on toolbit.vip; no uploads, no tool processing.
- Each tool = data folder `tools/<slug>/` (`tool.json` + `index.md` + optional supporting `*.md` + `screenshots/`). No PHP per tool. Schema: `docs/tool-manifest.md` (Phase 2).
- Shared code: `app/Core/` (ToolRegistry, ToolManifest, ReleaseResolver, SeoManager, ContentManager), `resources/views/{layouts,components,tools}`.
- `tool.json` is data, never code. `tools:sync` validates it into the `tools` table; only `published` tools are public/sitemap.
- Download button: latest-release asset URL (primary) → repo releases page (fallback). Links only to allow-listed GitHub hosts (`github.com`, `objects.githubusercontent.com`, `release-assets.githubusercontent.com`) and must belong to the tool's declared repo. GitHub API only server-side, cached; token only in server `.env`.
- Each tool may own its design via optional `resources/views/tools/<slug>.blade.php`; the default page is section-based. Never force one look that hides a tool's differences.
- URLs are root-level: `/<tool-slug>`, `/<tool-slug>/how-to-install`. Never `/tools/...`. Tool routes register before the `/{category}` catch-all.
- Screenshots go through the build/asset step; never serve raw source from `public/`.

## Rules
1. Laravel conventions; no unnecessary packages. Ask Atlas before adding a dependency.
2. Adding a tool touches only `tools/<slug>/` (and its optional view). It must not break other tool pages.
3. Validate every input server-side; escape output (incl. GitHub release notes); CSRF on.
4. No fake download counts, ratings, versions or platforms: show only manifest or GitHub API data.
5. Store no personal data; no uploads.
6. No fake functionality, placeholder pages, or thin/duplicate SEO pages. A page is published only when real and tested.
7. No fake ratings/reviews in structured data.
8. Ads only via the central ad component; config-switchable; no ad scripts when disabled; never near or styled like the download button.
9. Analytics: download/repo click events with slug + platform only; no personal data or search text.
10. Never commit `.env` or secrets. No destructive DB commands in production.
11. Done = `composer lint` + `npm run build` + `php artisan test` pass, and the page is checked on desktop + mobile width.
12. Architecture change → update CLAUDE.md/TEAM.md. Keep `HANDOFF.md` short: Done / Next / Gotchas.

## Commands (set up in Phase 1)
`composer install && npm install` · `npm run dev` / `npm run build` · `php artisan test` · `composer lint` (Pint) · `composer dump-autoload` after autoload changes · `php artisan tool:create <slug>` · `php artisan tools:sync` · `php artisan tools:refresh-releases` (Phase 2/3).
