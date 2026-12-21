# Tool checklist: හැම tool එකකටම අනිවාර්ය දේවල්

Owner: Rank (SEO). Reference: `tools/iloader/` + `content/blog/iloader-guide.md`. Schema: `docs/tool-manifest.md`. Rule 6 (CLAUDE.md): real, tested content නැතුව publish කරන්න එපා.

## 1. Pages: මොනවද ඕන

| Page | URL | ඕනද? | විස්තරය |
|---|---|---|---|
| Tool page | `/<slug>` | **අනිවාර්ය** | `tools/<slug>/index.md` |
| How to install | `/<slug>/how-to-install` | **අනිවාර්ය** (install steps තියෙන ඕනම tool එකකට) | `how-to-install.md`. Tool එක single-click / web නම් පමණක් මඟහරින්න |
| Blog guide | `/blog/<slug>-guide` | **Tier 1 tools වලට අනිවාර්ය**, ඉතිරි ඒවාට optional | search volume හෝ error/fix topics තියෙන tools (iloader වගේ). Tier 2: tool 3-5ක් එකට "best X for Y" list post එකකින් cover කළ හැක |
| Troubleshooting | tool page එකේ FAQ + blog එකේ "fix errors" section | වෙනම page එකක් **නැහැ** | වෙනම thin page හදන්න එපා. Error codes ගොඩක් (5+) තිබුණොත් විතරක් වෙනම supporting `*.md` |
| Alternatives | `/<slug>-alternatives` | optional | ඇත්ත විකල්ප 4+ සහ තෝරන හේතු තියෙනවා නම් පමණයි |
| Comparison | `/<a>-vs-<b>` | optional | ජෝඩු දෙකේම real data තියෙන, search කරන ජෝඩු වලට පමණයි |

## 2. හැම page එකකම තියෙන්න ඕන කොටස්

**Tool page (`index.md`)**
- [ ] `title` (≤60 chars): `<Tool>: <මොකක්ද කරන්නේ>` + keyword. iloader: "iloader: Free Sideloading Tool for SideStore and IPA Apps"
- [ ] `description` (140-160 chars): download/platforms + ප්‍රධාන ප්‍රයෝජනය
- [ ] H1 එක (tool නම) සහ unique intro (60-100 words): මොකක්ද, කවුද හදන්නේ, license, version, non-endorsement line එක
- [ ] H2 "What <tool> does": සැබෑ features (bullets)
- [ ] H2 "Who it is for"
- [ ] H2 "Downloads and platforms": platform table, requirements (iTunes, usbmuxd වගේ)
- [ ] H2 "Download only from official sources" (official site + repo)
- [ ] H2 FAQ: 4-6 ප්‍රශ්න (H3 ලෙස). "Is it free?", "Does it work on <OS>?", "Is it safe?", ප්‍රධාන error එක
- [ ] Internal links: category page, how-to-install, blog guide, 2-3 related tools
- [ ] Schema: SoftwareApplication + FAQPage + BreadcrumbList (auto, `StructuredData`). Rating/review **නැහැ** (rule 7)
- [ ] Screenshots (පහත බලන්න)

**How-to-install (`how-to-install.md`)**
- [ ] `title`: "How to Install <Tool> on <OS>" + `description`
- [ ] H2 "Before you start": requirements, ඕන වෙන files/accounts
- [ ] H2 එක platform එකකට (Windows / macOS / Linux): අංකගත steps, ඇත්ත command/button නම්
- [ ] H2 "Using <tool>": පළමු භාවිතය
- [ ] H2 "If something goes wrong": 3-5 පොදු ගැටළු + විසඳුම
- [ ] Links: tool page, blog guide, official docs

**Blog post (`content/blog/<slug>-guide.md`)**
- [ ] Front matter: `title`, `meta_title`, `description`, `excerpt`, `published_at`, `updated_at`, `image`, `image_alt`, `image_credit`, `tool`
- [ ] H1 එක, intro එකේ උත්තරය පළමු පේළි 2 තුළ, "ලියපු විදිහ" note (test කළාද නැද්ද ඇත්ත කියන්න)
- [ ] H2 sections 6-9ක්, tables / steps, error-fix section
- [ ] FAQ, සහ tool page එකට අවම links 2ක් (`tool:` field සහ body)
- [ ] Schema: BlogPosting (auto)

## 3. `tool.json` fields

**අනිවාර්ය (validator අනුව):** `name`, `slug` (folder නමට සමාන), `category` (පවතින එකක්), `status`, `repo` (`owner/repo`, public), `description` (≤300), `download.fallback`.

**SEO/quality සඳහා ඇත්තටම අනිවාර්ය කරන්න (publish gate):**
- `downloads[]` (platform, label, file, url, `size_bytes` GitHub එකෙන්), `platforms`
- `version`, `released_at`, `license` (NOASSERTION නම් omit)
- `homepage` (තියෙනවා නම්), `features`, `screenshots`

**Optional:** `featured`, `sort_order`, `file_size`.
**කිසිදා නොදාන්න:** download counts, ratings, reviews, හදපු versions/sizes (rule 4).

## 4. Minimum quality bar (publish gate)

| දේ | අවම | iloader (උදාහරණය) |
|---|---|---|
| Tool page words | 500-900 | ~711 |
| How-to-install words | 350-700 | ~421 |
| Blog post words | 1,200-2,000 | ~1,963 |
| FAQ | 4-6 | 5 |
| Screenshots (tool page) | **2-4**, WebP, `alt` සහිත, width/height | ⚠ දැනට 0 (`screenshots/` නැහැ). icon.png විතරයි |
| Blog image | 1 hero + alt + credit | ✔ |
| Internal links (tool page) | 5+ | ✔ |

Publish කරන්න කලින්:
1. Content ඒ tool එකට අදාළ unique ද? (වෙන tool එකක text copy / නම් මාරු කරපු template නොවෙයි)
2. Facts (version, platforms, requirements, steps) official README/docs/release එකෙන් verify කළාද? Test කළේ නැත්නම් page එකේ ඒක කියන්න
3. `non-endorsement` line එක තියෙනවාද? Official source link තියෙනවාද?
4. `php artisan tools:sync` pass, `composer lint`, `npm run build`, `php artisan test` pass
5. Desktop + mobile (360px) වල බැලුවාද? Title/meta unique ද? Sitemap එකේ තියෙනවාද?
6. Thin ද? words අවමයට අඩු නම් හෝ unique කොටස් නැත්නම් `status: draft` එකේම තියන්න

## 5. දැනට පේන ගැප් (iloader එකේ)
- Screenshots 0 (tool page එකේ), `features` / `screenshots` fields tool.json එකේ නැහැ
- Tool.json එකේ `features` list දැමීමෙන් page එකේ bullets data-driven කළ හැක
