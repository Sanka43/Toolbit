# Tool audit (24 tools)

Date: 2026-12-20. Auditor: Rank. Bar: `docs/content/tool-checklist.md`. Read-only audit; no content or code was changed.

Method: word counts exclude front matter; FAQ = H3 count under the FAQ H2; links = internal `](/...)` links in `index.md`. Priority order is my judgement (ease of fix = gap to the word bar, plus how widely the tool is searched). It is not based on keyword data yet; Dredge/Scout should confirm it.

Verdicts: ✅ ready, ⚠️ thin (fix), ❌ move to `draft` until fixed.

**Result: ✅ 0, ⚠️ 20, ❌ 4.** Bar: tool page 500-900 words, how-to 350-700, FAQ 4-6, screenshots 2-4, internal links 5+.

| # | Tool | Verdict | Tool words | How-to words | Screenshots | FAQ | Non-endorse | Int. links | Missing tool.json fields |
|---|---|---|---|---|---|---|---|---|---|
| 1 | ventoy | ⚠️ | 472 | 343 | 0 | 5 | ✔ | 1 | features, screenshots, released_at |
| 2 | yt-dlp | ⚠️ | 413 | 300 | 0 | 4 | ✔ | 1 | features, screenshots, released_at, homepage |
| 3 | localsend | ⚠️ | 396 | 367 | 0 | 4 | ✔ | 1 | features, screenshots, released_at |
| 4 | scrcpy | ⚠️ | 337 | 215 | 0 | 4 | ✔ | 1 | features, screenshots, homepage |
| 5 | powertoys | ⚠️ | 383 | 226 | 0 | 4 | ✔ | 1 | features, screenshots, homepage |
| 6 | etcher | ⚠️ | 377 | 280 | 0 | 4 | ✔ | 1 | features, screenshots |
| 7 | rustdesk | ⚠️ | 411 | 324 | 0 | 4 | ✔ | 1 | features, screenshots, released_at |
| 8 | syncthing | ⚠️ | 395 | 253 | 0 | 4 | ✔ | 1 | features, screenshots, released_at |
| 9 | imagemagick | ⚠️ | 373 | 235 | 0 | 4 | ✔ | 1 | features, screenshots, released_at, license |
| 10 | magisk | ⚠️ | 300 | 227 | 0 | 4 | ✔ | 1 | features, screenshots, homepage |
| 11 | altstore | ⚠️ | 274 | 221 | 0 | 4 | ✔ | 2 | features, screenshots |
| 12 | sidestore | ⚠️ | 357 | 220 | 0 | 4 | ✔ | 3 | features, screenshots, homepage |
| 13 | termux | ⚠️ | 327 | 183 | 0 | 4 | ✔ | 1 | features, screenshots, license |
| 14 | impactor | ⚠️ | 440 | 316 | 0 | 4 | ✔ | 1 | features, screenshots, homepage |
| 15 | iloader | ⚠️ | 674 | 387 | 0 | 6 | ✔ | 2 | features, screenshots |
| 16 | revanced-manager | ⚠️ | 207 | 162 | 0 | 4 | ✔ | 1 | features, screenshots |
| 17 | exebundle | ⚠️ | 460 | 237 | 0 | 4 | ✔ | 1 | features, screenshots, license, homepage |
| 18 | idevice-pair | ⚠️ | 338 | 170 | 0 | 4 | ✔ | 1 | features, screenshots, license, homepage |
| 19 | app-manager | ⚠️ | 269 | 122 | 0 | 3 | ✔ | 1 | features, screenshots, license |
| 20 | material-files | ⚠️ | 266 | 138 | 0 | 3 | ✔ | 1 | features, screenshots, homepage |
| 21 | 2d-gamehub | ❌ | 336 | 241 | 7 | 0 | ✘ | 1 | license |
| 22 | artex | ❌ | 299 | 200 | 0 | 0 | ✘ | 1 | screenshots, homepage |
| 23 | heretic | ❌ | 239 | 165 | 0 | 0 | ✘ | 1 | screenshots, downloads |
| 24 | superpowers | ❌ | 211 | 165 | 0 | 0 | ✘ | 1 | screenshots, downloads, homepage |

## Findings across all tools
- Every tool page except iloader is under 500 words (range 207-472). How-to is under 350 words for 22 of 24.
- Screenshots: only 2d-gamehub has any (7). The other 23 have 0.
- `features` is missing in 20 tools, `screenshots` in 23.
- Internal links are 1-3 per tool page; the bar is 5+.
- Missing `released_at`: imagemagick, localsend, rustdesk, syncthing, ventoy, yt-dlp. Missing `license`: 2d-gamehub, app-manager, exebundle, idevice-pair, imagemagick, termux. Missing `downloads[]`: heretic, superpowers. Missing `homepage` in 11 tools, which is fine if the project has none; verify first.

## ❌ Draft candidates
- **2d-gamehub:** no FAQ, no non-endorsement or official-source section, 336/241 words. It has 7 screenshots, so it is the quickest ❌ to fix.
- **artex:** no FAQ, no non-endorsement line, 299/200 words. It is a penetration testing tool, so add an authorised-use warning.
- **heretic:** no FAQ, no non-endorsement line, no `downloads[]`; the repo is archived.
- **superpowers:** no FAQ, no non-endorsement line, no `downloads[]` or `platforms`; it is a method, not an installable tool.

## Fix order
1. **Quick wins** (gap to bar under ~150 words, FAQ and non-endorsement present): ventoy, yt-dlp, localsend, scrcpy, powertoys.
2. **Widely used tools, larger gaps:** etcher, rustdesk, syncthing, imagemagick, magisk, altstore, sidestore, termux, impactor.
3. **Niche or short:** iloader (only screenshots and `features` missing), revanced-manager, exebundle, idevice-pair, app-manager, material-files.
4. **❌ four:** fix or set to `draft`. Atlas and Sanka decide, because that changes live pages.

Screenshots can only be taken from the real tools, so they need a person with each tool installed. Do not use stock images or mock-ups (rule 4/6).
