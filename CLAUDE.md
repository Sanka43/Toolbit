# Toolbit (toolbit.vip): Project Rules

Read this file and `HANDOFF.md` first. Full spec: `docs/BLUEPRINT.md` (open only the section your brief names). Team/owners: `docs/TEAM.md`.

## Stack
Laravel 13 (PHP 8.3+), Blade, Tailwind, Alpine.js/vanilla JS, Vite, MySQL, Pest/PHPUnit, GitHub Actions, Nginx, Cloudflare.

## Architecture (non-negotiable)
- Each tool = independent module in `modules/<StudlyName>/` (module.json, routes/, Http/Controllers/, Services/, Views/, Assets/js|css, Content/*.md, Tests/). Namespace `Modules\<StudlyName>\` (PSR-4).
- Shared code lives in the app: `app/Core/` (ToolRegistry, ModuleLoader, SeoManager, ContentManager), `resources/views/{layouts,components}`.
- `module.json` is data, never code. ModuleLoader validates manifests; only enabled modules load; only `published` ones are public/sitemap.
- URLs are root-level: `/word-counter`, `/word-counter/how-to-use`. Never `/tools/...`.
- Every tool gets its own UI. Never one generic tool template. Shared components must not constrain tool UIs.
- Client-side processing whenever practical. Server-side only when needed (PDF, heavy image, DNS/IP/URL checks).
- Module assets go through explicit Vite entries; never serve raw source from `public/`.

## Rules
1. Laravel conventions; no unnecessary packages. Ask Atlas before adding a dependency.
2. Never touch an unrelated module. A new tool must not break existing ones.
3. Validate every input server-side; escape output; CSRF on; rate-limit server-side tools.
4. Network tools: block private/loopback/link-local IPs, re-check after DNS resolution and redirects (SSRF).
5. Uploads: check MIME + extension, size limit, random temp names, delete after processing, never execute. Store no user input unless required.
6. No fake functionality, placeholder pages, or thin/duplicate SEO pages. A page is published only when real and tested.
7. No fake ratings/reviews in structured data.
8. Ads only via the central ad component; config-switchable; no ad scripts when disabled; never over or near tool controls.
9. Analytics never send user text, files, passwords or tool inputs.
10. Never commit `.env` or secrets. No destructive DB commands in production.
11. Done = `composer lint` + `npm run build` + `php artisan test` pass, and the tool is checked on desktop + mobile width.
12. Architecture change → update CLAUDE.md/TEAM.md. Keep `HANDOFF.md` short: Done / Next / Gotchas.

## Commands (set up in Phase 1)
`composer install && npm install` · `npm run dev` / `npm run build` · `php artisan test` · `composer lint` (Pint) · `composer dump-autoload` after autoload changes · `php artisan tool:create <slug>` (Phase 2).
