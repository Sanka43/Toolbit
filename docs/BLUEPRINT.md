# TOOLBIT.VIP — Complete Website Development Blueprint

**Project:** Toolbit · **Domain:** https://toolbit.vip · **Type:** Software tools catalogue (changed 2026-12-08)
**Goal:** Fast, SEO-friendly catalogue of Sanka's tools. The tools are built and released in their own GitHub repos; toolbit.vip gives each one a landing page and sends visitors to the GitHub download. Monetized by display ads (AdSense/Adsterra).
Audience: international, English. No accounts. Tools never run on toolbit.vip.

## 1. Objectives
1. A landing page per GitHub-hosted tool: what it does, screenshots, features, platforms, install/use steps, changelog, download. 2. Rank tool pages + supporting pages on Google. 3. Adding a tool = adding data/content, no core code change. 4. Fast & lightweight. 5. Monetize via AdSense or Adsterra. 6. GitHub-managed dev & deploy.
Download button: direct latest-release asset link (primary); repo/releases page as fallback when no asset exists.

## 2. Stack
Laravel, PHP 8.2+, Blade, Tailwind CSS, Vanilla JS / Alpine.js, MySQL, Vite, Composer + NPM, Git + GitHub, GitHub Actions deploy, Nginx, Cloudflare CDN/DNS, GA4, Google Search Console. Standard Laravel conventions; avoid unnecessary packages.

## 3. Structure
Nav: Home, All Tools, Categories, Blog, About, Contact.
Homepage: header/nav, hero with search, popular tools, recently added, categories, recommended, latest articles, footer.
Clean root-level URLs: `/`, `/all-tools`, `/categories`, `/<category-slug>`, `/<tool-slug>`, `/<tool-slug>/<page>`, `/blog`, `/about`, `/contact`. NOT `/tools/word-counter`.

## 4. Categories & tools
The 8 categories stay (text-tools, image-tools, pdf-tools, calculators, developer-tools, generators, network-tools, date-time-tools); more can be added if real tools need them.
The tool list is whatever public GitHub repos we list (any account or org; private repos are not supported because visitors cannot download from them), not a fixed list of web utilities. A tool is published only when its repo is public, it has a working release (or a documented install from the repo), and its page content is written and checked. Empty categories stay noindex.

## 5. Core architecture: content-driven tool catalogue (MOST IMPORTANT)
Each tool = one data folder `tools/<slug>/` (no PHP per tool). The app reads it, validates it and renders the tool's pages. Global app handles nav, homepage, categories, tool pages, SEO, blog, sitemap, ads, release sync.
**Why not `modules/<Tool>` per tool:** a tool here has no logic on the site, so a PHP module per tool is pure overhead; a validated data folder plus an optional Blade view gives the same independence for less code.
**Own page design per tool is kept:** the default tool page is built from sections (hero, screenshots, features, platforms, install, changelog, FAQ), and a tool may ship `resources/views/tools/<slug>.blade.php` to fully own its layout, using shared components (download button, screenshot gallery, release info). No tool is forced into a design that hides what makes it different.

## 6. Folder structure
```
app/Core/{ToolRegistry,ToolManifest,ReleaseResolver,SeoManager,ContentManager}.php
tools/<slug>/
  tool.json          # data only, validated (schema: docs/tool-manifest.md)
  index.md           # main page copy (frontmatter: title, description)
  <supporting>.md    # e.g. how-to-install.md, changelog.md (optional)
  screenshots/*.webp # copied to public via Vite/asset step, never raw source
resources/views/tools/{show,supporting}.blade.php   # default tool page
resources/views/tools/<slug>.blade.php              # optional per-tool design
```
- `tool.json` example:
```json
{"name":"Example Tool","slug":"example-tool","category":"developer-tools","status":"draft","repo":"some-owner/example-tool","download":{"url":"https://github.com/some-owner/example-tool/releases/latest/download/example-tool-win-x64.zip","fallback":"https://github.com/some-owner/example-tool/releases/latest","auto":true,"asset_pattern":"*-win-x64.zip"},"version":"1.2.0","platforms":["windows","macos","linux"],"file_size":"14 MB","license":"MIT","screenshots":[{"file":"main.webp","alt":"Main window"}],"features":["..."],"featured":false}
```
- `php artisan tools:sync` validates every manifest (required fields, slug = folder, category exists, `repo` is `owner/repo` (any GitHub owner, validated against GitHub's name rules); every link must be `https://` on an allow-listed host (`github.com`, `objects.githubusercontent.com`, `release-assets.githubusercontent.com`) and `github.com` links must start with `https://github.com/<owner>/<repo>/` of that tool (case-insensitive); private repos are rejected when the API reports them (404/private), status draft|published) and upserts the `tools` table. Invalid manifests fail CI and are skipped at runtime.
- `php artisan tool:create <slug>` scaffolds the folder with `status: draft`.

## 7. Tool URLs & supporting SEO pages
Root-level: `/<tool-slug>` main page; supporting pages `/<tool-slug>/<page>` only from real `.md` files (e.g. `/how-to-install`, `/changelog`, `/<platform>` when install steps genuinely differ). `/<tool-slug>/download` is a real page (version, platforms, size, license, checksum if published, link to GitHub) whose button goes to GitHub; never a doorway.
Each supporting page: distinct intent, original useful content, unique title+meta, one H1, links to the main page, canonical. No thin/duplicate/auto-generated pages.

## 8. SEO content
Markdown + frontmatter (title, description, slug, status, indexable, canonical, primary_keyword).
Implement: dynamic titles, meta descriptions, canonicals, OG, Twitter cards, breadcrumbs, XML sitemap, robots.txt, internal linking, alt text, structured data (WebSite, Organization, BreadcrumbList, Article, SoftwareApplication — only where qualified; never fake ratings).
Sitemap includes published tools, supporting pages, blog posts, public categories; excludes drafts, disabled, noindex, canonicalized URLs.

## 9. Design system
Primary #2563EB, Primary Dark #1D4ED8, Background #FFFFFF, Secondary BG #F8FAFC, Main Text #0F172A, Secondary Text #64748B, Border #E2E8F0.
Responsive, clear type, simple nav, consistent spacing, accessible controls, fast, clear instructions, visible actions, proper mobile.
Shared components: header, footer, search bar, breadcrumbs, tool cards, category cards, download button, platform badges, screenshot gallery, release info, related tools, SEO content sections, ad containers, cookie/privacy notice if required.

## 10. Downloads & release data
- No tool processing, uploads or user files on toolbit.vip. Downloads are served by GitHub, never re-hosted.
- Link resolution order: (1) asset URL from the cached GitHub Releases API result matching `asset_pattern`, (2) manifest `download.url`, (3) `download.fallback` / repo releases page. Prefer the stable `/releases/latest/download/<asset>` form so links stay current without a sync.
- `php artisan tools:refresh-releases` (scheduler, every 6 h; also runs on deploy) calls `GET /repos/{owner}/{repo}/releases/latest` server-side, stores version, published_at, asset URL, size and release notes in the `tools` row; on API error it keeps the last good data. Optional `GITHUB_TOKEN` (read-only, public repos) lives in server `.env` only, never in frontend or repo.
- Release notes (Markdown from GitHub) are rendered with HTML stripped/escaped.
- Show only real data: version, date, size, platforms, license from the manifest or GitHub. No invented download counts, ratings or "trusted by" claims. GitHub download counts may be shown only if read from the API and labelled as GitHub downloads.

## 11. Database (keep simple)
categories (id,name,slug,description,icon,status,sort_order); tools (id,name,slug,category_id,description,repo_url,download_url,fallback_url,version,released_at,platforms json,file_size,license,status,is_featured,sort_order,release_checked_at, release_notes text nullable); blog_posts (unchanged). `tool.json` is the source of truth; the table is a cache/index rebuilt by `tools:sync` + `tools:refresh-releases`. `module_name` column is dropped. No accounts, no admin, no analytics table.

## 12. Ads
AdSense / Adsterra after approval. Placements: homepage banner, tool page side/between content sections, blog. Never near or styled like the download button, not excessive, mobile-friendly, responsive containers, config toggle; no ad scripts when disabled. Central ad component.

## 13. Analytics
GA4 events: page_view, download_clicked (tool slug, platform, link type: asset|fallback), repo_clicked, screenshot_opened, site_search (query length only, not text). No personal data, no IP storage, no tool inputs. Outbound clicks are a plain link plus a GA4 event; no server-side redirect logging. Search Console as before.

## 14. Performance
SSR Blade, optimized Vite builds, lazy images, browser caching, gzip/brotli, Cloudflare, query optimization, HTTP caching, minimal 3rd-party scripts. Download button usable before ads/unrelated scripts load.

## 15. Security
CSRF, server validation, output escaping (including GitHub release notes), secure headers, env protection. Download/repo links only from the allow-listed GitHub hosts, `rel="noopener"`. GitHub token server-side only; API calls with timeout and cached. No uploads, no outbound URL fetching from user input. Never commit .env.

## 16. GitHub & deploy
Local → commit → push → GitHub Actions: checkout, PHP, composer, npm, tests, Vite build, deploy (SSH or host method), safe Laravel commands, cache rebuild, health check. Secrets in GitHub Secrets. Protect prod .env, DB, uploads, logs. Atomic releases + rollback if supported. No destructive prod DB commands.

## 17. Phases
1. Foundation (done): Laravel, Tailwind+Vite, layout, homepage, nav/footer, category pages, About/Contact/Privacy, CI + deploy workflow.
2. Tool catalogue core: manifest schema, `tools:sync`, ToolRegistry, tool page + supporting pages, download button, screenshot gallery, `tool:create`, first real tool page, staging deploy.
3. Release sync: `tools:refresh-releases`, scheduler, changelog page, fallback handling.
4. SEO infra: sitemap, robots, structured data (SoftwareApplication with real version/OS/license only), OG images, internal links.
5. Analytics & monetization: GA4 download events, Search Console, ads, cookie notice.
6. Testing & launch. 7. Growth: add tools as repos ship, supporting pages by real search demand.

## 18. New tools
`php artisan tool:create <slug>` scaffolds `tools/<slug>/` (draft). Fill `tool.json`, write `index.md`, add screenshots, run `tools:sync`, check the page, then set `status: published`. Never auto-publishes.

## 19. Agent rules
1 Laravel standards · 2 tool data in `tools/<slug>/`, never PHP per tool · 3 adding a tool touches only its folder (and optional view) · 4 no generic look forced; per-tool view allowed · 5 shared components in global app · 6 SSR for SEO pages · 7 validate manifests · 8 test important functionality · 9 no fake data/claims · 10 no empty/placeholder pages · 11 no thin SEO pages · 12 no secrets exposed · 13 update docs on architecture changes · 14 test production build before deploy. Check affected page on desktop + mobile.

## 20. Release criteria
Homepage; 8 categories; tool catalogue works from `tools/*` data; every published tool page has real screenshots, features, platforms, install steps and a working download link (asset or fallback) verified by a test; release sync with caching and fallback; clean URLs; SEO metadata; sitemap + robots; mobile OK; security review; GitHub deploy works; GA4 download events; ads toggle via config.

**Direction:** Toolbit is the shop window; GitHub is the warehouse. Adding a tool is a data + content change. Priorities: accurate download links, useful content, speed, long-term search visibility.
