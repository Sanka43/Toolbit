# TOOLBIT.VIP — Complete Website Development Blueprint

**Project:** Toolbit · **Domain:** https://toolbit.vip · **Type:** Global Online Tools Platform
**Goal:** Fast, SEO-friendly platform of free online utilities, monetized by display ads (AdSense/Adsterra).
Audience: international, English. No accounts, no installs.

## 1. Objectives
1. Useful online tools. 2. Rank tools + supporting pages on Google. 3. Scalable architecture for new tools. 4. Fast & lightweight. 5. Monetize via AdSense or Adsterra. 6. GitHub-managed dev & deploy.

## 2. Stack
Laravel, PHP 8.2+, Blade, Tailwind CSS, Vanilla JS / Alpine.js, MySQL, Vite, Composer + NPM, Git + GitHub, GitHub Actions deploy, Nginx, Cloudflare CDN/DNS, GA4, Google Search Console. Standard Laravel conventions; avoid unnecessary packages.

## 3. Structure
Nav: Home, All Tools, Categories, Blog, About, Contact.
Homepage: header/nav, hero with search, popular tools, recently added, categories, recommended, latest articles, footer.
Clean root-level URLs: `/`, `/all-tools`, `/categories`, `/text-tools`, `/image-tools`, `/developer-tools`, `/word-counter`, `/image-compressor`, `/qr-code-generator`, `/blog`, `/about`, `/contact`. NOT `/tools/word-counter`.

## 4. Categories & tools
- **Text & Writing:** Word Counter, Character Counter, Case Converter, Remove Duplicate Lines, Text Reverser, Lorem Ipsum Generator, Text Compare
- **Image:** Image Compressor, Image Resizer, JPG to PNG, PNG to JPG, WebP Converter, Image Cropper, Base64 to Image
- **PDF:** PDF to JPG, JPG to PDF, Merge PDF, Split PDF, Compress PDF, Rotate PDF
- **Math & Calculators:** Percentage, Age, Discount, BMI, Loan, Date Difference
- **Developer:** JSON Formatter, JSON Validator, Base64 Enc/Dec, URL Enc/Dec, HTML Formatter, CSS Minifier, UUID Generator, Regex Tester
- **Generators:** QR Code, Password, Random Number, Username, Color Palette, Fake Data
- **Internet & Network:** IP Lookup, DNS Lookup, URL Checker, HTTP Status Checker, User Agent Checker
- **Date & Time:** Unix Timestamp Converter, Time Zone Converter, Countdown, Working Days, Age in Days

**First 15:** Word Counter, Character Counter, Case Converter, JSON Formatter, JSON Validator, Base64 Enc/Dec, URL Enc/Dec, Percentage Calc, Age Calc, Discount Calc, Password Gen, QR Code Gen, Random Number Gen, Image Compressor, Image Resizer.
A tool is published only when main functionality is implemented and tested.

## 5. Core architecture — Hybrid feature-based modular (MOST IMPORTANT)
Each tool = independent module with its own controller, services, routes, config, Blade views, JS, CSS, SEO content, tests. Global app handles nav, homepage, categories, SEO infra, blog, sitemap, ads.
**Do not force one generic tool UI.** Each tool gets a UI built for its function, e.g.:
- Word Counter: large textarea, live word/char/sentence/paragraph counts, reading time
- Image Compressor: drag-drop, preview, quality control, original vs compressed size, download
- QR Generator: inputs, type select, live preview, colors, PNG/SVG download
- JSON Formatter: code-editor input, format/validate, syntax errors, copy/download
Shared components allowed but must not restrict tool designs.

## 6. Folder structure
```
app/Core/{ToolRegistry,ModuleLoader,SeoManager,ContentManager}.php
modules/<ToolName>/
  module.json
  routes/web.php
  Http/Controllers/<Tool>Controller.php
  Services/
  Views/index.blade.php, Views/pages/
  Assets/js/, Assets/css/
  Content/index.md, how-to-use.md
  Tests/
resources/views/{layouts,components,homepage,categories,blog,static}
.github/workflows/deploy.yml
```
- PSR-4: `Modules\\WordCounter\\` → `modules/WordCounter/`; run `composer dump-autoload`.
- **ModuleLoader:** scan trusted modules dir → read & validate module.json → register enabled routes → register view namespaces → feed ToolRegistry → exclude disabled/unpublished. Never execute code from JSON/Markdown; validate controller refs against trusted config.
- Manifest example:
```json
{"name":"Word Counter","slug":"word-counter","category":"text-writing","version":"1.0.0","enabled":true,"published":true,"indexable":true,"processing":"client","controller":"Modules\\WordCounter\\Http\\Controllers\\WordCounterController","view":"word-counter::index","assets":{"js":"modules/word-counter/word-counter.js","css":"modules/word-counter/word-counter.css"}}
```
- **Assets:** Vite with explicit entry strategy so module JS/CSS are in production builds; shared global entries + per-tool entries. Don't load raw source from public/.

## 7. Tool URLs & supporting SEO pages
One primary URL per tool + supporting pages, e.g.
- `/image-compressor` + `/how-to-use`, `/download`, `/without-losing-quality`, `/jpg`, `/png`, `/online`
- `/qr-code-generator` + `/how-to-use`, `/download`, `/wifi`, `/url`, `/png`, `/svg`
- `/word-counter` + `/how-to-use`, `/online`, `/character-count`, `/essay`, `/social-media`
Each supporting page: distinct intent, original useful content, unique title+meta, clear H1, explains use case, links to tool, internal links, canonical, mobile-friendly. No thin/doorway/duplicate/auto-published low-value AI pages.

## 8. SEO content
Markdown + frontmatter (title, description, slug, status, indexable, canonical, primary_keyword).
Implement: dynamic titles, meta descriptions, canonicals, OG, Twitter cards, breadcrumbs, XML sitemap, robots.txt, internal linking, alt text, structured data (WebSite, Organization, BreadcrumbList, Article, SoftwareApplication — only where qualified; never fake ratings).
Sitemap includes published tools, supporting pages, blog posts, public categories; excludes drafts, disabled, noindex, canonicalized URLs.

## 9. Design system
Primary #2563EB, Primary Dark #1D4ED8, Background #FFFFFF, Secondary BG #F8FAFC, Main Text #0F172A, Secondary Text #64748B, Border #E2E8F0.
Responsive, clear type, simple nav, consistent spacing, accessible controls, fast, clear instructions, visible actions, proper mobile.
Shared components: header, footer, search bar, breadcrumbs, tool cards, category cards, related tools, SEO content sections, ad containers, cookie/privacy notice if required.

## 10. Processing
Client-side where practical (text, JSON, Base64, URL, calculators, password, QR, random number).
Server-side when required (PDF, advanced image, DNS/IP lookup, URL checks) with validation, timeouts, size limits, error handling.
Network tools: SSRF protection — block private/loopback/link-local/internal; validate DNS resolution and redirects.
Uploads: validate MIME + extension, size limit, random temp names, safe temp storage, delete after processing, never execute. Don't store user input unless genuinely needed.

## 11. Database (keep simple)
Tables as needed: categories (id,name,slug,description,icon,status,sort_order); tools (id,name,slug,category_id,description,module_name,status,is_featured,sort_order); blog_posts (id,title,slug,excerpt,content,featured_image,meta_title,meta_description,status,published_at); analytics_events only if clearly needed. No user accounts, no complex admin.

## 12. Ads
AdSense / Adsterra after approval. Placements: homepage banner, tool top/side, between long content, below results, blog. Never obstruct tools, never look like tool buttons, not excessive, mobile-friendly, responsive containers, config toggle; no ad scripts when disabled. Central ad component.

## 13. Analytics
GA4 events: page_view, tool_opened, tool_used, processing_completed, download_clicked, copy_clicked, site_search. Never collect user text, files, passwords, sensitive inputs. Search Console for indexing, impressions, clicks, positions, queries, sitemap, issues.

## 14. Performance
SSR Blade, optimized Vite builds, lazy images, browser caching, gzip/brotli, Cloudflare, query optimization, HTTP caching, minimal 3rd-party scripts. Tool usable before ads/unrelated scripts load.

## 15. Security
CSRF, server validation, output escaping, secure uploads, rate limiting, secure sessions, safe URL validation, SSRF protection, temp cleanup, env protection. No secrets in frontend; never commit .env.

## 16. GitHub & deploy
Local → commit → push → GitHub Actions: checkout, PHP, composer, npm, tests, Vite build, deploy (SSH or host method), safe Laravel commands, cache rebuild, health check. Secrets in GitHub Secrets. Protect prod .env, DB, uploads, logs. Atomic releases + rollback if supported. No destructive prod DB commands.

## 17. Phases
1. Foundation: Laravel, MySQL, Tailwind+Vite, global layout, homepage, nav/footer, category pages, GitHub repo.
2. Modular architecture: ToolRegistry, ModuleLoader, PSR-4, manifest format, module routes, view namespaces, module assets, sample module.
3. First 15 tools: functional UI, logic, responsive, errors, SEO meta, instructions, related links, tests.
4. SEO infra: Markdown content, supporting routes, metadata, breadcrumbs, canonicals, sitemap, robots, structured data, internal links.
5. Analytics & monetization: GA4, Search Console, ad component, network after approval, privacy/cookies.
6. Testing & launch: functional, mobile, browsers, security, performance, SEO, sitemap, prod deploy.
7. Growth: keyword research, demand-led tools, supporting pages, improve content, monitor GSC, fix low-CTR pages, expand categories.

## 18. New tools
`php artisan tool:create image-compressor` scaffolds the module structure with working example config + dev instructions. Never auto-publishes; module validated before public.

## 19. Agent rules
1 Laravel standards · 2 modular architecture · 3 tools independent · 4 no generic UI · 5 shared components in global app · 6 tool CSS/JS inside module · 7 SSR for SEO pages · 8 client-side when practical · 9 validate inputs · 10 test important functionality · 11 no fake functionality · 12 no empty/placeholder pages · 13 no thin SEO pages · 14 no secrets exposed · 15 don't break existing tools · 16 readable code · 17 update docs on architecture changes · 18 test production build before deploy. Verify affected tool on desktop + mobile before completing.

## 20. Release criteria
Homepage done; all 8 categories; modular architecture works; 15 tools functional with own UIs; clean URLs; SEO metadata; Markdown content; sitemap + robots; mobile OK; security checks; GitHub deploy works; analytics configured; ads toggle via config.

**Direction:** Every tool independent on shared infrastructure; adding a tool must not touch homepage or unrelated modules. Priorities: working tools, useful content, speed, long-term search visibility.
