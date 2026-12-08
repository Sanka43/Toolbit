# HANDOFF

## Done
- Phase 1.3/1.5 (Pixel): Tailwind v4 tokens + Alpine via Vite; layout, header (Alpine mobile menu), footer, hero search, breadcrumbs (+ BreadcrumbList JSON-LD), tool/category/post cards, ad slot (`config/ads.php`, off by default).
- Routes: `/`, `/all-tools`, `/categories`, `/blog`, `/about`, `/contact`, `/privacy`, `/{category}` (published DB categories only, else 404). Markdown via `App\Core\ContentManager` (content/*.md).

## Next
- Phase 2: module Vite entries go in `moduleEntries` in `vite.config.js`; tool routes must register before the `/{category}` catch-all.
- Search suggestions (combobox) once tools exist; header search overlay.

## Gotchas
- Don't write `@context` literally in Blade (it's a directive); layout uses `'@'.'context'`.
- Front matter is parsed by a tiny flat `key: value` parser (no symfony/yaml installed).
- `/blog` and `/all-tools` are `noindex` while empty; search results always `noindex`.
