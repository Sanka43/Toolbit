# Keyword briefs: ventoy, yt-dlp, localsend, scrcpy, powertoys

Written by Rank on 2026-12-20. Market: global, English. Briefs only: nothing in `tools/`, code or the research files was changed, and nothing here is live.

## Read this first

**Evidence limits**
- There is no search volume, difficulty, People Also Ask or true Google ranking data. Every keyword choice below is **judgement** from page titles, search-tool results (not Google) and our own pages. No numbers are given.
- Wikipedia pageviews (Scout) are a weak proxy and are not used to rank anything here.
- Dredge did not open competitor pages. I compared each claimed content gap with our real page text. Several gaps were already covered by our pages (listed per tool as "Gap check").

**What I checked myself today (2026-12-20)**
- GitHub API, latest releases: LocalSend `v1.19.1` (2026-12-12), yt-dlp `2026.12.12` (2026-12-13), PowerToys `v0.102.3290` (2026-12-01, same as `tool.json`). Asset names for LocalSend and yt-dlp keep the same pattern as the files in `tool.json`.
- scrcpy issue #7211: the maintainer (rom1v) says to set the `ADB` environment variable to the full path of `adb.exe`, filename included; the reporter confirmed it works (2026-12-15). Windows checks the current directory first, so a same-named `adb.exe` in the scrcpy folder wins over `Path`.
- Ventoy non-destructive install and yt-dlp / scrcpy package-manager commands: confirmed from search results that quote the official pages (ventoy.net, the yt-dlp wiki, scrcpy `doc/windows.md`). I did not open the full pages, so **the writer must open the linked official page and copy exact commands and requirements**.
- "how to install localsend" was searched: the results were package-manager pages (Chocolatey, Snapcraft, GitHub, an aggregator), not a step-by-step guide. That is a judgement-level opening, not a ranking fact.

**Rules for every brief**
- Titles have no version numbers. The page body keeps the version from `tool.json` and says it is a version.
- Troubleshooting lists only fixes with a confirming source. Where the source is the project's own README or docs, that is stated. Anything else stays out.
- Ratings, download counts and fake claims: none. Non-endorsement line stays on every tool page.
- Link only to pages that exist today: `/<slug>`, `/<slug>/how-to-install`, the category pages (`/system-utilities`, `/network-tools`, `/mobile-tools`), `/all-tools`, `/categories`, `/blog`. A new blog post is linked from the tool page only after it is published.
- Screenshots must be real captures of the exact release by someone who installed it. No stock or mock-ups (rules 4 and 6).

**Length check:** titles and descriptions below were counted by script (see the last section).

---

## 1. Ventoy

Current pages: tool page 506 words, how-to 384 words (`wc`, includes front matter). `tool.json` is v1.1.19, current on GitHub per Scout (2026-12-20).

### 1.1 Tool page `/ventoy`

| Item | Choice | Basis |
|---|---|---|
| Primary | `ventoy download` | Judgement. Observed in search tool 2026-12-20; the page is a download page. |
| Secondary | `ventoy`, `ventoy download windows`, `ventoy download linux`, `ventoy multiboot usb`, `ventoy secure boot`, `ventoy vs rufus`, `ventoy alternatives` | Judgement. Intent: first four navigational/transactional, last three informational/commercial. Only the page can serve the "vs" and "alternatives" ones if it carries real content (see H2 list). |

**Title (≤60):** `Ventoy Download: Free Multi-Boot USB Drive Creator`

**Meta description (140-160):** `Download Ventoy for Windows and Linux, a free open-source tool that boots many ISO, WIM, IMG and VHD files from one USB drive. Read the erase warning first.`

**H1:** Ventoy

**H2 outline**
1. What Ventoy does (keep)
2. Who it is for (keep)
3. Downloads and platforms (keep; add that checksums are on the release page only if the release page lists them: check before writing)
4. How Ventoy differs from writing one image per drive (new): facts from the README only. Link to [balenaEtcher](/etcher) as the one-image-per-drive tool in our catalogue. No claims about Rufus or others unless sourced from their own docs.
5. Updating Ventoy without losing files (new, short): README says upgrade keeps data; link to the how-to update section.
6. Frequently asked questions

**FAQ (5-6)**
1. Will Ventoy erase my USB drive? (keep; mention the experimental non-destructive option and link to the how-to section)
2. Is Ventoy free? (keep)
3. Can I still use the drive for normal files? (keep)
4. Does Ventoy work on a Mac? (keep)
5. Does it work with Secure Boot? (keep; link the official page, add no claim about 2023 certificates: not confirmed)
6. How do I update Ventoy without reformatting? (new, backed by Scout Q2: superuser.com/questions/1826547, and the README upgrade statement)

**Internal links (existing pages):** [/ventoy/how-to-install](/ventoy/how-to-install), [/etcher](/etcher), [/system-utilities](/system-utilities), [/all-tools](/all-tools), [/blog](/blog). Add the blog post once published. Target 5+ met without it.

**Gap check (Dredge claims vs our page)**
- "SHA256 checksums, Live CD ISO": the Live CD is already on our page. Checksums: not on our page, but only add them if the release page shows them.
- `choco install ventoy`: a third-party package. Skip.
- Real gaps: non-destructive install, update steps, Linux GUI front end (we only mention it).

**Target length:** 650-800 words.

### 1.2 How-to page `/ventoy/how-to-install`

| Item | Choice | Basis |
|---|---|---|
| Primary | `how to install ventoy on usb` | Observed in search tool 2026-12-20; matches the page. |
| Secondary | `how to use ventoy`, `ventoy2disk`, `ventoy non-destructive install`, `ventoy secure boot`, `ventoy update` | Judgement. First, second and third seen as result titles or page text. `ventoy update` backed by Scout Q2, not by SERP data. |

**Title (≤60):** `How to Install Ventoy on a USB Drive (Windows & Linux)`

**Meta description (140-160):** `Install Ventoy on a USB drive from Windows or Linux, copy your ISO files onto it and boot from the menu. Includes the drive-erase warning and update steps.`

**H2 outline**
1. Before you start (keep; erase warning stays first)
2. Windows (keep)
3. Linux (keep; add the graphical front end only if the official Linux GUI doc is linked: `ventoy.net/en/doc_linux_gui.html`)
4. Install without erasing the drive: experimental (new)
5. macOS and other systems (keep)
6. Use it: copy images and boot (keep)
7. Update Ventoy (expand)
8. Troubleshooting (keep, see below)
9. Frequently asked questions (new, 4)

**Install steps to add**
- Non-destructive install, from the official `ventoy.net/en/doc_non_destructive.html` (opened via search summary, not full page). Points to confirm and copy from the page: described as experimental, supported since 1.0.59 on Windows and later in the Linux script; overwrites the MBR and the first 1 MB before the first partition; Windows needs room for a new VTOYEFI partition and a first partition that is NTFS with a drive letter; Linux needs the first partition NTFS or EXT2/3/4 plus `ntfs-3g` or `e2fsprogs`; Linux command `sudo sh Ventoy2Disk.sh -i -n /dev/sdX`; the menu is disabled if Ventoy is already installed; back up anyway.
- Update: use the same install tool's update option; README says data is kept.

**Troubleshooting: confirmed fixes only**
- Keep the three existing items (boot order / Legacy vs UEFI, Secure Boot guide link, isolist link). All come from the project's own docs.
- **Do not add** any of Scout's Ventoy problems: none has a maintainer-confirmed fix (issue #3650 maintainer pointer not an end-user fix; #3639 single-user report; others "not available").

**FAQ (4)**
1. Can I install Ventoy without erasing my files? (answer from the non-destructive doc, with "experimental")
2. How do I update Ventoy? (README)
3. Do I need to install Ventoy again to add another ISO? (No: copy files; README)
4. Which ISO files work? (link the project's tested list; say the list is the project's)

**Internal links:** [/ventoy](/ventoy), [/etcher](/etcher), [/system-utilities](/system-utilities), [/all-tools](/all-tools), [/blog](/blog), the blog post once live.

**Target length:** 550-650 words.

### 1.3 Recommended blog post

- **Title (≤60):** `Update Ventoy or Install Without Erasing Your USB Drive` (55 chars)
- **Target keyword:** `ventoy non-destructive install` (judgement: observed query; also covers `ventoy update`).
- **Why this one:** the facts are on the official docs, so it can be written without unconfirmed fixes. Scout's Secure Boot post has no confirmed fix yet, so it waits (see order notes).
- **H2 outline**
  1. The short answer: install erases, upgrade does not
  2. What non-destructive install is and why it is experimental
  3. What your drive needs: Windows and Linux requirements
  4. Install without erasing, step by step (Windows, then Linux `-n`)
  5. Update an existing Ventoy drive
  6. When to back up and start fresh instead
  7. FAQ
- **Sources:** https://www.ventoy.net/en/doc_non_destructive.html, https://www.ventoy.net/en/doc_ventoy2disk.html, https://www.ventoy.net/en/doc_start.html, https://github.com/ventoy/Ventoy (README), https://superuser.com/questions/1826547 (demand only).
- **Length:** 1,200-1,500 words. Must say "we compiled this from the official docs and have not tested it" unless someone does test it.

### 1.4 Keep / add / change

| | |
|---|---|
| **Keep** | All current sections, the erase warning, the non-endorsement line, README-based facts. |
| **Add** | Non-destructive install section (how-to), update steps, a "differs from one-image-per-drive tools" section, 1 FAQ on updating, how-to FAQ block. |
| **Change** | Tool page title and description to the ones above. Nothing else. |
| **Screenshots (real, 3)** | (1) Ventoy2Disk window with a drive selected and the Install button (use a spare drive). (2) The Ventoy boot menu with 2-3 images listed. (3) The Update option in the same window. |

---

## 2. scrcpy

Current pages: tool page 381 words, how-to 246 words. `tool.json` v5.1 (2026-12-11), current. Competing results in the search tool showed older versions (2.2.0, 2.4, 3.3.x, 4.0) per Dredge: freshness is a real differentiator, but a version number in the body ages fast (v3 to v5 in a year, Scout), so the body should name the version once, from `tool.json`.

### 2.1 Tool page `/scrcpy`

| Item | Choice | Basis |
|---|---|---|
| Primary | `scrcpy download` | Judgement. Observed, search tool 2026-12-20. |
| Secondary | `scrcpy`, `scrcpy windows`, `scrcpy github`, `mirror android screen to pc`, `control android from pc`, `scrcpy wireless`, `scrcpy alternatives` | Judgement. The "mirror" and "control" phrases are from result titles (9to5google, Tom's Hardware). The `github` query serves a user the official repo answers; we serve it only by being clear that GitHub is the source. |

**Title (≤60):** `scrcpy Download: Mirror and Control Android from a PC`

**Meta description (140-160):** `Download scrcpy for Windows, macOS and Linux, the free open-source app that mirrors and controls an Android phone over USB or Wi-Fi, with no app on the phone.`

**H2 outline**
1. What scrcpy does (keep)
2. Who it is for (new, short)
3. What you need (new): Android 5.0+, USB debugging, audio Android 11+, camera Android 12+ (all from our current page, which cites the README)
4. Downloads and platforms (keep)
5. Common questions on lag, audio and several phones (new): short answers, each linking to the official doc page. Only add answers that the README or doc folder states.
6. Frequently asked questions

**FAQ (5-6)**
1. Do I need to install anything on the phone? (keep)
2. Does it work over Wi-Fi? (keep)
3. Does it need root? (keep)
4. Why can't I control my Xiaomi phone? (keep)
5. What is OTG mode? (new, Scout Q4: android.stackexchange.com/questions/251457; answer from the README, which our page already cites)
6. Can I use scrcpy with more than one phone? (new, Scout Q1: android.stackexchange.com/questions/234033; answer from the official docs only)

**Internal links:** [/scrcpy/how-to-install](/scrcpy/how-to-install), [/mobile-tools](/mobile-tools), [/localsend](/localsend) (Android file transfer, real overlap), [/termux](/termux), [/all-tools](/all-tools), [/blog](/blog).

**Gap check**
- "SHA-256 checksums, 32-bit zip": already on our pages (checksums on the tool page, 32-bit/ARM64 in the how-to). Not a gap.
- Real gaps: package-manager routes (winget, Chocolatey, Scoop per the official `doc/windows.md`), lag/audio/multi-device answers.

**Target length:** 520-650 words.

### 2.2 How-to page `/scrcpy/how-to-install`

| Item | Choice | Basis |
|---|---|---|
| Primary | `how to install scrcpy on windows` | Observed, search tool 2026-12-20. The page covers three systems, so the title keeps all three but leads with Windows in the H2 order. |
| Secondary | `scrcpy usb debugging`, `scrcpy winget`, `brew install scrcpy`, `scrcpy adb server version doesn't match` | Judgement. The adb error string is the title text of Scout's sourced issue #6553; its interest is not measured. |

**Title (≤60):** `How to Install scrcpy on Windows, macOS and Linux` (49)

**Meta description (140-160):** `Turn on USB debugging, install scrcpy with the official zip or winget, and mirror your Android phone to your PC in a few steps. Includes the adb conflict fix.`

**H2 outline**
1. Before you start: Developer options and USB debugging (keep)
2. Windows: zip, then winget (add) (keep zip steps)
3. macOS (keep; add Homebrew only after checking the official macOS doc)
4. Linux (keep)
5. Connect and first run (new): USB first, then mention Wi-Fi with a link to the official connection doc
6. Troubleshooting (expand, confirmed only)
7. FAQ (4)

**Install steps to add**
- Windows `winget install --exact Genymobile.scrcpy`, from the official `doc/windows.md` (confirmed by search result quoting the doc). The doc says winget installs adb as a dependency; Chocolatey and Scoop need adb separately. Open the doc and copy exactly.
- First run: "Allow USB debugging?" prompt on the phone, check `adb devices` shows the device (copy only if the official doc shows it).

**Troubleshooting: confirmed fixes only**
- **Keep:** device not listed (prompt, cable); Xiaomi "USB debugging (Security settings)". Both already on the page from README/docs.
- **Add (maintainer-confirmed, issue #7211, 2026-12-14 to 15):** on Windows, if scrcpy picks the wrong `adb`, set the `ADB` environment variable to the full path of `adb.exe` **including the filename** (for example `C:\tools\platform-tools\adb.exe`, not the folder). A same-named file in the current directory takes precedence over `Path` on Windows. Source: https://github.com/Genymobile/scrcpy/issues/7211. Note the reporter needed several tries because the folder was entered instead of the file.
- **Add as a symptom link only:** the "adb server version (46) doesn't match this client (41)" message (issue #6553). The cause there is two different adb versions, but the thread does not state the fix. Link #7211 for the cause; do not add a separate fix claim.
- **Do not add:** v4.0 camera crash, washed-out image, KDE window, virtual display, recording issues (all "not available").

**FAQ (4)**
1. Do I need to install adb separately? (Windows zip: no, bundled per our page; winget: installed as a dependency per the official doc; Chocolatey/Scoop: separate)
2. How do I connect over Wi-Fi? (link to official doc, no steps unless copied from it)
3. Why does scrcpy say the adb server version does not match? (cause only, link #7211 fix above)
4. How do I update scrcpy? (only if the official doc states it)

**Internal links:** [/scrcpy](/scrcpy), [/mobile-tools](/mobile-tools), [/localsend](/localsend), [/termux](/termux), [/all-tools](/all-tools), the blog post once live.

**Target length:** 500-650 words.

### 2.3 Recommended blog post

- **Title (≤60):** `scrcpy "adb server version doesn't match": Fix on Windows` (57)
- **Target keyword:** `scrcpy adb server version doesn't match` (judgement; a literal error string, which people paste into search).
- **Why this one:** only scrcpy and PowerToys have a fix confirmed by a maintainer or maintainer-accepted source.
- **H2 outline**
  1. What the error means: two different adb versions
  2. Why Windows picks the adb in the scrcpy folder first
  3. The fix: set the `ADB` variable to the full path of `adb.exe`
  4. How to set the variable on Windows step by step (real screenshots of the dialog; reporter in #7211 asked for exactly this)
  5. Check it worked (`echo %ADB%`)
  6. Other adb conflicts (ADBAppControl, Android Studio) only as examples from the issue
  7. FAQ
- **Sources:** https://github.com/Genymobile/scrcpy/issues/7211, https://github.com/Genymobile/scrcpy/issues/6553 (read its comments before writing; the thread was only partly read), https://github.com/Genymobile/scrcpy/blob/master/doc/windows.md.
- **Length:** 1,000-1,400 words.

### 2.4 Keep / add / change

| | |
|---|---|
| **Keep** | Official-source warning, FAQ, feature list, checksums line. |
| **Add** | Winget route, `ADB` variable fix, OTG and multi-phone FAQs, "What you need" section, how-to FAQ block. |
| **Change** | Titles and descriptions. How-to grows from 246 to about 550 words (the largest gap). |
| **Screenshots (real, 3-4)** | (1) scrcpy window mirroring a phone. (2) Windows environment-variable dialog with `ADB` set to a full `adb.exe` path (for the post). (3) Terminal after `winget install`. (4) Phone's USB debugging prompt. |

---

## 3. LocalSend

Current pages: tool page 431 words, how-to 400 words. **Manifest is behind:** `tool.json` says v1.19.0, GitHub's latest is v1.19.1 (2026-12-12). Update the manifest and re-check the file names on the pages before any copy change. Asset names for 1.19.1 follow the same pattern as 1.19.0.

### 3.1 Tool page `/localsend`

| Item | Choice | Basis |
|---|---|---|
| Primary | `localsend download` | Judgement. Observed, search tool 2026-12-20. |
| Secondary | `localsend`, `localsend windows`, `localsend android`, `airdrop alternative for windows`, `localsend alternatives`, `localsend vs snapdrop` | Judgement. The last three were observed as queries with relevant results, not measured. |

**Title (≤60):** `LocalSend Download: Free File Sharing for Any Device`

**Meta description (140-160):** `Download LocalSend for Windows, macOS, Linux and Android, a free open-source app that sends files between nearby devices over your Wi-Fi with no account.`

**H2 outline**
1. What LocalSend does (keep)
2. Who it is for (keep)
3. LocalSend as an AirDrop alternative (new): only what the README says (cross-platform, no cloud, encrypted); no comparison table against products we have not checked.
4. Downloads and platforms (keep)
5. Frequently asked questions

**FAQ (5-6)**
1. Is LocalSend free? (keep)
2. Does it need the internet? (keep)
3. Why can't my devices see each other? (keep; Scout #2951, #3319, #2985 confirm real demand)
4. Is it safe on public Wi-Fi? (keep)
5. Does LocalSend work between iPhone and Windows? (new, only if the README states it; our page already says iOS is supported)
6. Does LocalSend update itself? (new; the README says no, prefer an app store or package manager, per our own page)

**Internal links:** [/localsend/how-to-install](/localsend/how-to-install), [/network-tools](/network-tools), [/syncthing](/syncthing) (file sync, related), [/scrcpy](/scrcpy) (phone-to-PC), [/all-tools](/all-tools), [/blog](/blog).

**Gap check:** Dredge's "Snap, Flathub, F-Droid" gap is half false: all are already named on our pages, only the commands are missing. Commands should come from the README, not the third-party aggregator seen in results.

**Target length:** 520-650 words.

### 3.2 How-to page `/localsend/how-to-install`

| Item | Choice | Basis |
|---|---|---|
| Primary | `how to install localsend` | Chosen to match the page (it is an install guide). Searched today: results were package-manager pages and the repo, no step-by-step guide. Judgement, not measured. |
| Secondary | `localsend windows`, `localsend linux`, `localsend flatpak`, `localsend not finding devices`, `localsend firewall port` | Judgement. `not finding devices` observed; `firewall port` is our topic. |
| Not used | `how to use localsend` (Dredge's pick) | It matches a usage tutorial, not our install page. Keep it as a secondary topic for the "Send a file" section only. |

**Title (≤60):** `How to Install LocalSend on Windows, Mac, Linux, Android` (56)

**Meta description (140-160):** `Install LocalSend on Windows, macOS, Linux and Android from GitHub or a package manager, then open port 53317 and send your first file over the local network.`

**H2 outline**
1. Before you start (keep)
2. Windows (keep)
3. macOS (keep)
4. Linux (keep; add commands for Flathub and Snap only after copying from the README)
5. Android and iOS (keep)
6. Send your first file (keep)
7. Troubleshooting (restructure, see below)
8. FAQ (4)

**Troubleshooting: confirmed fixes only**
- **Keep as "from the project README":** firewall port 53317, AP isolation, Local Network permission on macOS/iOS, VPN, manual IP, 5 GHz.
- **Add, confirmed workaround (issue #3734, 2026-12-02):** Flatpak black screen on Linux:
  `flatpak override --user --nosocket=wayland --socket=x11 org.localsend.localsend_app`
  Two users later reported a Flatpak mesa update also fixed it. Say both.
- **Do not add:** Windows `SocketException 10013` on port 53317 (#2884, no confirmed fix), SignPath signing status (#3270), `--hidden` receive problem (#3055, not confirmed).

**FAQ (4)**
1. Which port does LocalSend use? (53317, from our page's README source)
2. Do both devices need LocalSend installed? (our page already says so)
3. Why does the Linux Flatpak show a black screen? (the override above)
4. Which install method is best? (README: store or package manager, because no auto-update)

**Internal links:** [/localsend](/localsend), [/network-tools](/network-tools), [/syncthing](/syncthing), [/scrcpy/how-to-install](/scrcpy/how-to-install), [/all-tools](/all-tools), the blog post once live.

**Target length:** 520-650 words.

### 3.3 Recommended blog post

- **Title (≤60):** `LocalSend Can't Find Devices: Wi-Fi and Firewall Checklist` (58)
- **Target keyword:** `localsend not finding devices` (observed query, judgement).
- **Basis for the fixes:** the project README troubleshooting list (already on our pages) plus Scout's issues #2951, #3319, #2985 as evidence that people hit it. No issue thread confirmed a single cause, so the post is a checklist, said plainly.
- **H2 outline**
  1. Quick checks (same network, app open, same version)
  2. AP isolation and guest networks
  3. Windows network profile set to public
  4. VPN blocking local traffic
  5. Local Network permission on macOS and iOS
  6. Firewall port 53317 (Windows, Linux `ufw`)
  7. Send by IP address when discovery fails
  8. Linux Flatpak black screen (the confirmed override)
  9. FAQ
- **Sources:** https://github.com/localsend/localsend (README), issues #2951, #3319, #2985, #3734.
- **Length:** 1,100-1,400 words.

### 3.4 Keep / add / change

| | |
|---|---|
| **Keep** | Non-endorsement line, README-sourced facts, FAQ, troubleshooting. |
| **Add** | AirDrop-alternative section, package-manager commands from the README, the Flatpak override, 2 FAQs, how-to FAQ block. |
| **Change** | Manifest to v1.19.1 first, then the version line and file names in both pages. Titles and descriptions. |
| **Screenshots (real, 3)** | (1) LocalSend main window with a nearby device listed. (2) The receive/accept prompt. (3) Windows Firewall rule for port 53317 (for the post). |

---

## 4. yt-dlp

Current pages: tool page 444 words, how-to 336 words. **Manifest is behind:** `tool.json` 2026.12.06, GitHub latest 2026.12.12 (2026-12-13). Update first. Legal wording stays: content you have the right to download only.

### 4.1 Tool page `/yt-dlp`

| Item | Choice | Basis |
|---|---|---|
| Primary | `yt-dlp download` | Judgement. Observed, search tool 2026-12-20. |
| Secondary | `yt-dlp`, `yt-dlp windows`, `yt-dlp exe`, `yt-dlp vs youtube-dl`, `yt-dlp gui`, `yt-dlp alternatives` | Judgement. "vs" and "gui" observed as queries with relevant results. |

**Title (≤60):** `yt-dlp Download: Free Command-Line Video Downloader`

**Meta description (140-160):** `Download yt-dlp for Windows, macOS and Linux, a free open-source command-line tool that saves audio and video from supported sites. Official builds only.`

**H2 outline**
1. What yt-dlp does (keep)
2. Who it is for (keep, with the rights wording)
3. yt-dlp and youtube-dl (new): README says it is a maintained fork; no performance claims.
4. Downloads and platforms (keep)
5. Keep it working: update first (new, short): the standing answer to site breakage, per Scout's pattern; `yt-dlp -U`, and nightly via `yt-dlp --update-to nightly` (README)
6. Frequently asked questions

**FAQ (5-6)**
1. Is yt-dlp free? (keep)
2. Which sites does it support? (keep)
3. Do I need ffmpeg? (keep)
4. Is downloading legal? (keep)
5. How do I update yt-dlp? (new; backed by Scout Q1: superuser.com/questions/1769217, 76,300 views on SU; commands from README and wiki)
6. What is the difference between yt-dlp and youtube-dl? (new; README)

**Internal links:** [/yt-dlp/how-to-install](/yt-dlp/how-to-install), [/network-tools](/network-tools), [/all-tools](/all-tools), [/categories](/categories), [/blog](/blog). The catalogue has no closely related tool, so no filler tool links.

**Gap check**
- Package managers and pip: real gap (verified on the official wiki: winget `winget install --source winget --id yt-dlp.yt-dlp`, Scoop, Chocolatey, `python3 -m pip install -U "yt-dlp[default]"`).
- Guide-style usage examples (RapidSeedbox, Wondershare): vendor content; our how-to covers usage at install-guide depth only.

**Target length:** 560-700 words.

### 4.2 How-to page `/yt-dlp/how-to-install`

| Item | Choice | Basis |
|---|---|---|
| Primary | `how to install yt-dlp` (title also names Windows) | Judgement. Dredge observed `how to install yt-dlp windows`. |
| Secondary | `yt-dlp winget`, `yt-dlp pip install`, `yt-dlp update`, `yt-dlp ffmpeg`, `yt-dlp nightly` | All "observed" by Dredge as queries with relevant results; not measured. |

**Title (≤60):** `How to Install yt-dlp on Windows, macOS and Linux` (49)

**Meta description (140-160):** `Install yt-dlp with the standalone build, winget, Scoop or pip, add ffmpeg, run your first download and keep it updated. Steps for Windows, macOS and Linux.`

**H2 outline**
1. Before you start (keep)
2. Windows: standalone `.exe`, winget, Scoop, Chocolatey (expand)
3. macOS (keep)
4. Linux (keep)
5. Install with pip (new)
6. Install ffmpeg (new)
7. Download a video (keep)
8. Update and verify (expand: pip vs standalone)
9. Troubleshooting (keep, see below)
10. FAQ (4)

**Install steps to add (copy exact text from https://github.com/yt-dlp/yt-dlp/wiki/Installation)**
- `winget install --source winget --id yt-dlp.yt-dlp`
- `scoop install yt-dlp`, update `scoop update yt-dlp`
- `choco install yt-dlp`, update `choco upgrade yt-dlp`
- `python3 -m pip install -U "yt-dlp[default]"` (also the update command)
- README: if you installed with pip, update by re-running the install command; `yt-dlp -U` is for the standalone binary.
- ffmpeg: the page already links yt-dlp/FFmpeg-Builds; add the steps only after reading that repo's README.

**Troubleshooting: confirmed fixes only**
- **Keep:** update first; install ffmpeg if audio and video are separate; report bugs per the issue guidelines. All from README guidance.
- **Add:** "install or update to nightly before reporting a bug" (README).
- **Do not add:** HTTP 403 on YouTube (#17456, recurs, fixed per release), "page needs to be reloaded" (#16212), Instagram and TikTok errors, Bun deprecation notice, the unsupported-Python error (accepted answer not verified).

**FAQ (4)**
1. How do I update yt-dlp? (depends on install method)
2. Do I need Python? (no for standalone build; yes for the zipimport file and pip; README)
3. Why are video and audio saved as separate files? (ffmpeg; README)
4. How do I check a release is genuine? (SHA2 sums and GPG signatures; page text already says so)

**Internal links:** [/yt-dlp](/yt-dlp), [/network-tools](/network-tools), [/all-tools](/all-tools), [/blog](/blog), the blog post once live.

**Target length:** 520-650 words.

### 4.3 Recommended blog post

- **Title (≤60):** `yt-dlp Format Selection: Best Quality, Fallbacks, Format IDs` (60)
- **Target keyword:** `yt-dlp format selection` (judgement; demand is shown by three sourced questions, not measured).
- **Why not the 403 post:** Scout's 403 article has no permanent fix: issue #17456 was closed and reopened, and the answer is "update, then try nightly". That is a per-incident post that ages in days. Keep it as a later post, written only if a maintainer-confirmed fix exists at that time.
- **H2 outline**
  1. How yt-dlp chooses a format by default
  2. List formats (`-F`) and read the table
  3. Download a specific format ID
  4. Best quality with a fallback (`bv*+ba/b`-style selectors, copied from the README, not typed from memory)
  5. Limit resolution
  6. Merge video and audio (needs ffmpeg)
  7. FAQ
- **Sources:** README "Format Selection" section (https://github.com/yt-dlp/yt-dlp#format-selection), https://stackoverflow.com/questions/75195622, https://superuser.com/questions/1804254, https://askubuntu.com/questions/1447856 (demand only; do not copy their answers).
- **Length:** 1,200-1,600 words. Every command must be copied from the README and run once by the author.

### 4.4 Keep / add / change

| | |
|---|---|
| **Keep** | Rights wording, non-endorsement line, download table, FAQ, verification section. |
| **Add** | Package-manager and pip routes, ffmpeg steps, update-by-method, nightly note, two FAQs. |
| **Change** | Manifest and version first. Titles and descriptions. |
| **Screenshots (real, 3)** | (1) `yt-dlp --version` in a terminal. (2) `yt-dlp -F` format table for an openly licensed video. (3) A completed download. Use only a video you have the right to download. |

---

## 5. PowerToys

Current pages: tool page 413 words, how-to 254 words. `tool.json` v0.102.3290 = GitHub latest (checked today). Do **not** reference v0.103.x builds.

### 5.1 Tool page `/powertoys`

| Item | Choice | Basis |
|---|---|---|
| Primary | `powertoys download` | Judgement. Observed, search tool 2026-12-20. |
| Secondary | `powertoys`, `microsoft powertoys`, `powertoys fancyzones`, `powertoys run`, `powertoys command palette`, `powertoys alternatives` | Judgement. Command Palette comes from Scout's sourced GitHub issues, not from a search result. |

**Title (≤60):** `PowerToys Download: Free Microsoft Utilities for Windows` (56)

**Meta description (140-160):** `Download Microsoft PowerToys, a free open-source set of Windows utilities including FancyZones, Keyboard Manager, Color Picker and PowerRename. Official builds.`

**H2 outline**
1. What PowerToys includes (keep; check the "over 30 utilities" wording against the README)
2. Command Palette and PowerToys Run (new): what each is, only from Microsoft Learn
3. Who it is for (keep)
4. Downloads and platforms (keep)
5. Frequently asked questions

**FAQ (5-6)**
1. Is PowerToys free? (keep)
2. Which installer should I pick? (keep)
3. Does it run on macOS or Linux? (keep)
4. Are there other ways to install it? (keep)
5. How do I see all PowerToys shortcuts? (new, Scout Q5: superuser.com/questions/1904780; answer only from Microsoft Learn)
6. Why does Alt+Space open a search window? (new, Scout Q1: superuser.com/questions/1750717, 2022; verify that the answer still holds for the current build before using)

**Internal links:** [/powertoys/how-to-install](/powertoys/how-to-install), [/system-utilities](/system-utilities), [/etcher](/etcher), [/exebundle](/exebundle), [/all-tools](/all-tools), [/blog](/blog).

**Gap check:** Dredge's gaps are mostly already covered. WinGet, Microsoft Store and system requirements link are all on our pages. Real gaps: a getting-started tour of utilities (TechRadar-style), the Command Palette, shortcuts.

**Competition note:** the official `developer.microsoft.com` and `learn.microsoft.com` pages are in the first results for both queries. This page cannot beat them on authority. It can win only on clear installer choice and honest, specific usage notes.

**Target length:** 560-700 words.

### 5.2 How-to page `/powertoys/how-to-install`

| Item | Choice | Basis |
|---|---|---|
| Primary | `how to install powertoys` | Observed variant: `how to install powertoys windows 11`. Use "Windows 11" in copy only after Microsoft Learn's requirements page confirms it (not opened). |
| Secondary | `powertoys winget`, `powertoys microsoft store`, `powertoys per-user vs machine-wide`, `powertoys windows 10` | `winget` and `store` observed; the rest judgement. |

**Title (≤60):** `How to Install PowerToys on Windows (GitHub, WinGet, Store)` (59)

**Meta description (140-160):** `Install Microsoft PowerToys from GitHub, WinGet or the Microsoft Store, and choose between x64, ARM64, per-user and machine-wide installers for your PC.`

**H2 outline**
1. Before you start: check x64 or ARM64 (keep)
2. From GitHub: which file to pick (keep)
3. With WinGet (keep)
4. From the Microsoft Store (keep; add the exact link from the README)
5. First run: turn on utilities and set shortcuts (expand)
6. Update PowerToys (new; per README, winget keeps your scope)
7. Troubleshooting (see below)
8. FAQ (4)

**Install steps to add**
- First-run walkthrough (open settings, Dashboard on/off per utility). Copy only what Microsoft Learn shows.
- Update section: README states updating through winget keeps the install scope (our page already says it; move it here).

**Troubleshooting: confirmed fixes only**
- **Keep:** same scope on reinstall; search the issues.
- **Add (maintainer-confirmed, issue #48432):** the "You must install .NET Desktop Runtime" error seen after a Scoop install of v0.100.0 was fixed after v0.102; a user confirmed on v0.102.3290 (2026-12-14). The fix is to update to a current build. Our `tool.json` build already includes it.
- **Do not add:** Run VS Code plugin (#47445), Grab and Move ALT (#47271), Command Palette memory growth (#48834), random exits (#50169): all "not available" or unconfirmed.

**FAQ (4)**
1. Per-user or machine-wide? (README)
2. Does PowerToys work on ARM? (yes, ARM64 installers exist; our page)
3. How do I update PowerToys? (README/winget)
4. Does PowerToys work on Windows 10? (only after Microsoft Learn's requirements are read)

**Internal links:** [/powertoys](/powertoys), [/system-utilities](/system-utilities), [/etcher](/etcher), [/all-tools](/all-tools), [/blog](/blog), the blog post once live.

**Target length:** 450-600 words.

### 5.3 Recommended blog post

- **Title (≤60):** `PowerToys Command Palette vs PowerToys Run: Which to Use` (56)
- **Target keyword:** `powertoys command palette` (judgement; backed by GitHub issue #44851 with 28 comments and #45201 with 147 comments, which signal active interest, not search volume).
- **Condition:** every statement about what each does or what changed must come from Microsoft Learn and the release notes. I did not read those pages for this brief, so this is the **least verified** of the five posts. If the author cannot source a claim, cut it.
- **H2 outline**
  1. What PowerToys Run is
  2. What Command Palette is
  3. Differences you can verify in the docs
  4. How to turn each on and set the shortcut
  5. Fix the Alt+Space conflict (only if the cause is confirmed for the current build)
  6. FAQ
- **Sources:** https://learn.microsoft.com/windows/powertoys/ (open the Run and Command Palette pages), https://github.com/microsoft/PowerToys/issues/44851, https://github.com/microsoft/PowerToys/issues/45201, https://superuser.com/questions/1750717 (demand only).
- **Length:** 1,000-1,400 words.

### 5.4 Keep / add / change

| | |
|---|---|
| **Keep** | Installer table, WinGet and Store routes, non-endorsement line, FAQ. |
| **Add** | Command Palette section, shortcuts FAQ, first-run steps, update steps, the confirmed .NET note. |
| **Change** | Titles and descriptions. The how-to grows from 254 to about 520 words. |
| **Screenshots (real, 3-4)** | (1) GitHub release Assets list with the installer chosen. (2) PowerToys settings dashboard. (3) Command Palette open. (4) FancyZones layout editor. |

---

## Order to do the five tools

Basis: how close the page is to the bar (`tool-checklist.md`), whether the manifest is current, whether the blog topic has a confirmed source, and how much real content the writer can add without a fresh source read. Search demand is not measured, so it is not a factor.

| # | Tool | Reason |
|---|---|---|
| 1 | **ventoy** | Tool page is already over the bar (506 words), manifest is current, and the blog post rests on official docs. Lowest risk, fastest win. |
| 2 | **scrcpy** | Manifest current at v5.1, the only maintainer-confirmed fix with a ready topic (`ADB` variable), and competing pages show older versions. The how-to has the biggest gap (246 words), so it is the most work. |
| 3 | **localsend** | Good how-to (400 words) and a clear opening for `how to install localsend`. Blocked until the manifest moves to v1.19.1. The blog post is a checklist from README guidance, not a confirmed single fix. |
| 4 | **yt-dlp** | Manifest must move to 2026.12.12 first. Content is straightforward (wiki commands), but the topic needs the strictest rights wording, and the 403 post is deliberately not written. |
| 5 | **powertoys** | Manifest is current, but the official Microsoft pages hold the top results, most gaps Dredge listed are already covered, and the blog post needs the most source reading. Do it last, after the Microsoft Learn pages have been read. |

**Dependencies before any writing**
- Atlas or Cog: refresh `tool.json` for localsend (v1.19.1) and yt-dlp (2026.12.12). Not done by me.
- Someone who has installed each tool: the screenshots above. Without them, publish the text-only version only if the page still meets the bar (checklist says 2-4 screenshots, so these stay `draft`-gated).
- Dredge or Scout (optional): a People Also Ask pass for the primary keywords, and Search Console data once toolbit.vip is verified, to confirm or change the choices above.

**What stays unverified**
- Every keyword's demand, difficulty and true Google position.
- Whether "how to install localsend" has the opening I describe (a search tool, not Google).
- Exact text of the official pages I only saw through search summaries (Ventoy non-destructive, yt-dlp wiki, scrcpy `windows.md`), and Microsoft Learn's requirements, Command Palette and Run pages.
- scrcpy issue #6553: only the title and the other thread were checked; its fix is not stated.
- Windows 10 and 11 support wording for PowerToys.

## Length check (titles ≤60, descriptions 140-160)

Counted by script on 2026-12-20. All 25 strings pass.

| Tool | Tool page title / meta | How-to title / meta | Blog title |
|---|---|---|---|
| ventoy | 50 / 156 | 54 / 155 | 55 |
| scrcpy | 53 / 158 | 49 / 158 | 57 |
| localsend | 52 / 153 | 56 / 158 | 58 |
| yt-dlp | 51 / 153 | 49 / 156 | 60 |
| powertoys | 56 / 160 | 59 / 152 | 56 |

The blog meta descriptions and front matter are for the blog writer to set when the post is drafted; none is proposed here.
