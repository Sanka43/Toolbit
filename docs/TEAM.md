# Toolbit Team

Lead: **Atlas** (architecture, task breakdown, dependency approval, final sign-off). Human owner: **Sanka** (decisions below).

## Roles and owned areas

| Member | Role | Owns |
|---|---|---|
| **Iris** | Design system + per-tool UI design | Design tokens, component specs, tool page sections (hero, gallery, download button, platform badges), per-tool page designs when a tool needs its own, mobile layouts. `docs/design/` |
| **Pixel** | Frontend | `resources/views/**` (incl. `tools/`), `resources/css`, `resources/js`, Tailwind/Alpine, screenshot gallery, GA4 click events |
| **Forge** | Laravel core + backend | `app/Core/**`, routing, manifest validation, `tools:sync`, `tools:refresh-releases` (GitHub API + cache), `tool:create`, SEO infra (meta, canonical, sitemap, robots, schema), migrations |
| **Vera** | QA | Test strategy, Pest/PHPUnit + browser tests, mobile/browser matrix, release criteria (§20). Reviews diff at milestone end only |
| **Bolt** | DevOps | GitHub repo, branch protection, `.github/workflows/`, server/Nginx, Cloudflare, secrets, atomic deploy + rollback, health check |
| **Quill** | SEO content + docs | `tools/<slug>/*.md` page copy (frontmatter per §8), supporting-page intents, blog seed, About/Contact/Privacy copy, README |
| **Aegis** | Security review | Link allow-list, release-notes escaping, token handling, headers before deploy (diff only) |
| **Dax** | Database (on call) | Review of categories/tools/blog_posts migrations if Forge asks |

Small tasks go to ONE owner end-to-end. Vera/Aegis review only at milestone end.

## Phase 1: Foundation (milestone M1)

| # | Task | Owner | Done when |
|---|---|---|---|
| 1.1 | Create GitHub repo, `main` protection, `.gitignore` (no `.env`) | Bolt | Repo exists, Sanka has admin |
| 1.2 | Laravel 13 + PHP 8.3+ skeleton, MySQL config, Pint, Pest, composer scripts `lint`/`test` | Forge | `php artisan test` + `composer lint` pass |
| 1.3 | Tailwind + Vite + Alpine setup, global/module entry strategy | Pixel | `npm run build` passes |
| 1.4 | Design tokens + specs: header, footer, search, breadcrumbs, tool/category cards, homepage wireframe | Iris | `docs/design/system.md` approved by Atlas |
| 1.5 | Global layout, header, footer, homepage sections (§3), All Tools, Categories, 8 category pages | Pixel | Renders on 360px + desktop |
| 1.6 | categories/tools/blog_posts migrations + seeders for 8 categories | Forge | Migrations run clean |
| 1.7 | About, Contact, Privacy copy; category descriptions | Quill | Markdown in repo |
| 1.8 | CI workflow: install, lint, test, build (no deploy yet) | Bolt | Green on PR |
| 1.9 | M1 QA pass on the diff | Vera | Checklist signed |

## Phase 2: Tool catalogue core (milestone M2, plan changed 2026-12-08)

Tools are built in their own GitHub repos; toolbit.vip only hosts their pages (BLUEPRINT §1, §5–§7, §10).

| # | Task | Owner | Done when |
|---|---|---|---|
| 2.1 | `docs/tool-manifest.md` (schema per BLUEPRINT §6) + `ToolManifest` validator (required fields, `owner/repo` any owner, GitHub host allow-list, link must match declared repo) | Forge | Unit tests: valid, missing field, bad host, link to other repo, slug≠folder |
| 2.2 | Migration: tools table per §11 (drop `module_name`, add repo/download/version/platforms/…); `tools:sync` | Forge | Sync idempotent; invalid manifest fails with message |
| 2.3 | ToolRegistry feeding homepage, categories, All Tools, search, related tools; tool routes before `/{category}` | Forge | Only published tools listed; category goes indexable when it has one |
| 2.4 | Tool page section specs + download button, platform badges, screenshot gallery, release info | Iris | `docs/design/tool-page.md` approved by Atlas |
| 2.5 | Default tool page + supporting pages + components; per-tool view override; screenshots via Vite; GA4 `download_clicked` | Pixel | 360px + desktop; button resolves asset → fallback |
| 2.6 | `php artisan tool:create <slug>` scaffold (draft) | Forge | Generated folder passes sync |
| 2.7 | First real tool: data + copy (index, how-to-install) from a real public tool repo (any owner) | Quill (Forge fills tool.json) | Real screenshots, working download link |
| 2.8 | Staging deploy + `tools:sync` in deploy | Bolt | Staging serves the first tool page |
| 2.9 | M2 review on the diff | Vera, Aegis | Signed off |

Phase 3 (release sync via GitHub API, scheduler, changelog) is planned at the M2 retro.

## Open questions for Sanka

1. **Hosting**: VPS (which provider? DigitalOcean/Hetzner/Contabo) or shared hosting/cPanel? Determines atomic deploy + Nginx control. *Default: Ubuntu VPS with Nginx, PHP-FPM 8.3, MySQL.*
2. **GitHub**: account/org and repo name, public or private? *Default: private `toolbit` under your account.*
3. **Ads**: AdSense or Adsterra first? *Default: AdSense, applied after launch with content; component built disabled.*
4. **Domain/DNS**: is toolbit.vip already on Cloudflare? Who holds access?
5. **Staging**: want a `staging.toolbit.vip` subdomain? *Default: yes.*
6. **Laravel version**: OK with Laravel 11 (or 12 if current stable)? *Default: latest stable.*
7. **Analytics**: existing GA4 property / Search Console, or create new?
8. **Brand**: any logo, or should Iris design one? *Default: Iris makes a simple wordmark.*
9. **Contact page**: form (needs mail provider) or plain email address?
