# Toolbit Team

Lead: **Atlas** (architecture, task breakdown, dependency approval, final sign-off). Human owner: **Sanka** (decisions below).

## Roles and owned areas

| Member | Role | Owns |
|---|---|---|
| **Iris** | Design system + per-tool UI design | Design tokens (blueprint §9 colours), component specs, a distinct UI spec per tool, mobile layouts. `docs/design/` |
| **Pixel** | Frontend | `resources/views/**`, `resources/css`, `resources/js`, Tailwind/Alpine setup, each module's `Views/` + `Assets/`, client-side tool logic |
| **Forge** | Laravel core + backend | `app/Core/**`, providers, routing, module autoload, `tool:create` command, SEO infra (meta, canonical, sitemap, robots, schema), migrations, server-side tools, module `Http/` + `Services/` |
| **Vera** | QA | Test strategy, Pest/PHPUnit + browser tests, mobile/browser matrix, release criteria (§20). Reviews diff at milestone end only |
| **Bolt** | DevOps | GitHub repo, branch protection, `.github/workflows/`, server/Nginx, Cloudflare, secrets, atomic deploy + rollback, health check |
| **Quill** | SEO content + docs | Module `Content/*.md` (frontmatter per §8), supporting-page intents, blog seed, About/Contact/Privacy copy, README |
| **Aegis** | Security review | SSRF/upload/header review before deploy (diff only) |
| **Dax** | Database (on call) | Review of categories/tools/blog_posts migrations if Forge asks |

Small tasks go to ONE owner end-to-end. Vera/Aegis review only at milestone end.

## Phase 1: Foundation (milestone M1)

| # | Task | Owner | Done when |
|---|---|---|---|
| 1.1 | Create GitHub repo, `main` protection, `.gitignore` (no `.env`) | Bolt | Repo exists, Sanka has admin |
| 1.2 | Laravel 11 + PHP 8.2 skeleton, MySQL config, Pint, Pest, composer scripts `lint`/`test` | Forge | `php artisan test` + `composer lint` pass |
| 1.3 | Tailwind + Vite + Alpine setup, global/module entry strategy | Pixel | `npm run build` passes |
| 1.4 | Design tokens + specs: header, footer, search, breadcrumbs, tool/category cards, homepage wireframe | Iris | `docs/design/system.md` approved by Atlas |
| 1.5 | Global layout, header, footer, homepage sections (§3), All Tools, Categories, 8 category pages | Pixel | Renders on 360px + desktop |
| 1.6 | categories/tools/blog_posts migrations + seeders for 8 categories | Forge | Migrations run clean |
| 1.7 | About, Contact, Privacy copy; category descriptions | Quill | Markdown in repo |
| 1.8 | CI workflow: install, lint, test, build (no deploy yet) | Bolt | Green on PR |
| 1.9 | M1 QA pass on the diff | Vera | Checklist signed |

## Phase 2: Modular architecture (milestone M2)

| # | Task | Owner | Done when |
|---|---|---|---|
| 2.1 | PSR-4 `Modules\\` autoload, ModuleLoader (scan, validate manifest, register routes + view namespaces, skip disabled) | Forge | Unit tests for valid/invalid/disabled manifests |
| 2.2 | ToolRegistry feeding homepage, categories, search, related tools | Forge | Homepage lists published modules only |
| 2.3 | Manifest JSON schema + docs | Forge | `docs/module-manifest.md` |
| 2.4 | Vite module entries (auto-collect `modules/*/Assets`) | Pixel | Module JS/CSS in production build |
| 2.5 | `php artisan tool:create <slug>` scaffold (unpublished by default) | Forge | Generates working module that passes tests |
| 2.6 | Sample module: **Word Counter** end-to-end (own UI, live counts) | Iris spec → Pixel build, Forge wiring | Works desktop + mobile, tests pass |
| 2.7 | Word Counter content: index + how-to-use | Quill | Unique title/meta/H1, canonical |
| 2.8 | Deploy workflow to staging (SSH, atomic release, health check) | Bolt | Staging URL serves Word Counter |
| 2.9 | M2 review: QA + security on the diff | Vera, Aegis | Signed off |

Phase 3 (15 tools) is planned at the M2 retro.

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
