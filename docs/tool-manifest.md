# Tool manifest (`tools/<slug>/tool.json`)

Data only, never code. Validated by `App\Core\ToolManifest` and loaded into the `tools` table by `php artisan tools:sync`. An invalid manifest makes `tools:sync` exit non-zero with the folder name and every problem.

## Fields

| Field | Req | Rules |
|---|---|---|
| `name` | yes | string, max 100 |
| `slug` | yes | `a-z0-9` + single hyphens; must equal the folder name |
| `category` | yes | an existing category slug (e.g. `games`) |
| `status` | yes | `draft` or `published`; only published tools are public / in the sitemap |
| `repo` | yes | `owner/repo` of a **public** GitHub repo, any owner (GitHub name rules) |
| `description` | yes | string, max 300 (card + meta description) |
| `download.fallback` | yes | repo releases page, e.g. `https://github.com/<owner>/<repo>/releases/latest` |
| `download.url` | no | primary download; defaults to the first `downloads[].url` |
| `downloads` | no | list, one entry per platform (below) |
| `platforms` | no | defaults to the platforms in `downloads` |
| `homepage` | no | any `https://` URL (project website / web version); shown as "Website", never as a download |
| `version`, `released_at`, `license`, `file_size` | no | strings, max 50. `released_at` is a date. Omit `license` when GitHub reports `NOASSERTION`; the page then says "See repository". |
| `license_file` | no | repo-relative path of the licence file when it is not `LICENSE` (e.g. `LICENSE.txt`). Used by the sidebar and screenshot-credit links. |
| `install_page` | no | bool, default `true`. `false` = short guide: `how-to-install.md` is shown only in the tool page's `#install` section, `/<slug>/how-to-install` 301-redirects to `/<slug>#install`, and the URL is left out of the sitemap, sidebar and links. |
| `features` | no | list of strings |
| `screenshots` | no | `[{ "file": "main.webp", "alt": "…" }]`, files in `screenshots/` |
| `featured` | no | bool (homepage "Popular") |
| `sort_order` | no | int ≥ 0 |

### `downloads[]`

```json
{ "platform": "windows", "label": "Windows installer (.exe)", "file": "App-Setup-1.0.exe",
  "url": "https://github.com/<owner>/<repo>/releases/download/v1.0/App-Setup-1.0.exe", "size_bytes": 81748318 }
```

- `platform`: `windows | macos | linux | android | ios | web`, each at most once.
- `label`, `file` required (max 150); `file` is a bare file name.
- `size_bytes` optional positive integer, copied from the GitHub release asset (`size`). Never invent it.

## Link rules (all link fields except `homepage`)

- `https://` only, no credentials in the URL.
- Host must be `github.com`, `objects.githubusercontent.com` or `release-assets.githubusercontent.com`.
- `github.com` links must start with `https://github.com/<owner>/<repo>/` of this tool (case-insensitive).

## No fake data

No download counts, ratings or reviews. Versions, sizes and platforms come from the repo's real releases.

## Commands

- `php artisan tool:create <slug> [--category=] [--repo=owner/repo]` scaffolds a `draft` folder that passes sync.
- `php artisan tools:sync` validates every folder and upserts `tools`; it is idempotent. Tools whose folder is gone are set to `draft`.

## Web versions

A web/online version is not a download. Put its address in `homepage` (any `https://` host) and add `"web"` to `platforms`; never put a non-GitHub URL in `downloads`. This keeps the download host allow-list strict.
