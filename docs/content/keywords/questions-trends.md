# Questions and trends: ventoy, yt-dlp, localsend, scrcpy, powertoys

Collected 2026-12-20 by Scout. Market: global, English. Nothing else in the repo was edited.

## Read this first: what was and was not available
| Source | Status |
|---|---|
| Google People Also Ask | not available (no SERP access from this environment; Dredge covers Google results) |
| Reddit | not available (reddit.com returns a "Blocked" page to automated clients; not bypassed) |
| Google Trends | not available (HTTP 429 on 2026-12-20, one attempt) |
| Stack Exchange API (superuser, askubuntu, stackoverflow, android) | used. Votes and views as of 2026-12-20 |
| GitHub issues and releases (public API) | used. Dates are issue creation or release dates |
| Wikimedia pageviews API (en.wikipedia, monthly, users) | used as the only 12-month trend proxy. Weak proxy: it measures encyclopedia reading, not downloads or searches, and Wikipedia traffic is falling broadly. Treat as low confidence |

Because PAA and Reddit were unavailable, no tool reaches 12 questions. Counts are stated per tool. Question wording is the title as posted; nothing is paraphrased into a question that nobody asked.

Mapping key: FAQ = short answer on the tool page. HOW-TO = how-to-install page or its Troubleshooting. BLOG = deserves its own article.

## Cross-cutting finding: manifests are behind GitHub (2026-12-20)
| Tool | tool.json version | Latest GitHub release found | Source |
|---|---|---|---|
| localsend | v1.19.0 | v1.19.1 (2026-12-12) | https://github.com/localsend/localsend/releases |
| yt-dlp | 2026.12.06 | 2026.12.12 (2026-12-13) | https://github.com/yt-dlp/yt-dlp/releases |
| powertoys | v0.102.3290 | v0.103.3501 (2026-12-16); note v0.102.3290 is not the newest, and other 0.103.x builds appeared 2026-11-10 to 2026-12-14 | https://github.com/microsoft/PowerToys/releases |
| ventoy | v1.1.19 | v1.1.19 (2026-12-04), current | https://github.com/ventoy/Ventoy/releases |
| scrcpy | v5.1 | v5.1 (2026-12-11), current | https://github.com/Genymobile/scrcpy/releases |

Whether the sync job refreshes these is for Rank/Cog to check; I only report the mismatch.

---

## 1. Ventoy
Repo: 82,141 stars (GitHub API, 2026-12-20).

### Questions
| # | Question (as posted) | Source, date | Fit |
|---|---|---|---|
| 1 | Is it safe to boot a firmware upgrade ISO image with Ventoy | https://superuser.com/questions/1850420 (2024-07-27, 619 views) | FAQ |
| 2 | Is possible update ventoy through Linux when it was installed from the beginning through Windows 10? | https://superuser.com/questions/1826547 (2024-01-20) | HOW-TO (update section) |
| 3 | How to run any iso file by making it drag-and-droppable in a storage partition without burning the iso just like Ventoy, but without losing data? | https://superuser.com/questions/1919166 (2025-08-18) | FAQ (keep files on the drive) |
| 4 | How to boot from a USB flash drive on an older laptop with a NAPA motherboard, Intel Celeron M 440 CPU and 1024 MB RAM? (Ventoy-tagged) | https://superuser.com/questions/1940376 (2026-09-15) | BLOG (old hardware / legacy BIOS) |
| 5 | How to fix low resolution when booting from a VHD drive? (Ventoy-tagged) | https://superuser.com/questions/1939918 (2026-08-25) | BLOG (niche) |
| 6 | Machines with only 2023 UEFI Certs fail to boot with Secure Boot | https://github.com/ventoy/Ventoy/issues/3639 (2026-06-15, 18 comments) | FAQ + BLOG |
| 7 | Ubuntu 26.04 LTS ISO fails to boot on Ventoy 1.1.12 | https://github.com/ventoy/Ventoy/issues/3584 (2026-04-28, 13 comments) | BLOG |
| 8 | Fedora 45 Beta can't boot | https://github.com/ventoy/Ventoy/issues/3753 (2026-09-16, 15 comments) | BLOG |
| 9 | Squashfs I/O error ([Errno 5]) during Linux Mint Cinnamon installation | https://github.com/ventoy/Ventoy/issues/3740 (2026-08-29) | HOW-TO (troubleshooting) |

Count: 9 (target 8-12 met). Existing FAQ already covers erase, free, normal files, Mac, Secure Boot basics. Gap: updating Ventoy, ISO compatibility ("will my ISO boot"), 2023 Secure Boot certs.

### Install and boot problems
| Problem | Source | Fix status |
|---|---|---|
| Ventoy 1.1.14 "does not boot in UEFI mode" | https://github.com/ventoy/Ventoy/issues/3650 (2026-06-24, closed 2026-06-26) | Maintainer pointed to a debug menu entry (`debug_uefi_res_lock` in `INSTALL/grub/debug.cfg`). The thread does not state a clear end-user fix. Not confirmed |
| Secure Boot violation on machines with only 2023 UEFI certs | https://github.com/ventoy/Ventoy/issues/3639 (open) | One commenter (2026-06-25) reports it disappeared after installing the latest Microsoft dbx update. Single user report, not maintainer-confirmed |
| Partition holding the ISO cannot be mounted (reported in Chinese) | https://github.com/ventoy/Ventoy/issues/3497 (2026-01-31, 33 comments) | not available (no fix confirmed in what I read) |
| Ubuntu 24.04.4 install fails on 1.1.11 | https://github.com/ventoy/Ventoy/issues/3567 (2026-04-13) | not available |
| PE ISO loops on the same screen (Chinese) | https://github.com/ventoy/Ventoy/issues/3661 (2026-06-29) | not available |

### 12-month interest direction
- Wikipedia "Ventoy" monthly views: 4,220 (2025-11) to 2,907 (2026-11). **Falling**, about -31%, noisy month to month (range 2,907 to 4,459). Source: https://wikimedia.org/api/rest_v1/metrics/pageviews/per-article/en.wikipedia/all-access/user/Ventoy/monthly/20251101/20261130
- Google Trends: not available.
- News: v1.1.19 on 2026-12-04, after v1.1.18 (2026-10-09), v1.1.17 (2026-07-24), v1.1.16 and v1.1.15 (2026-06-25). Secure Boot 2023-certificate handling is the active theme in 2026.

### Blog ideas
1. **Ventoy and Secure Boot in 2026: what the 2023 certificate change means for your USB** (backed by Q6 and the 1.1.14 UEFI issue).
2. **Why your ISO won't boot from Ventoy: Ubuntu 26.04, Fedora 45 and Mint failures, and what to try** (Q7, Q8, Q9).
3. **Can you update Ventoy without reformatting? Windows to Linux and back** (Q2).

---

## 2. yt-dlp
Repo: 216,892 stars (GitHub API, 2026-12-20).

### Questions
| # | Question (as posted) | Source, date | Fit |
|---|---|---|---|
| 1 | Upgrade/update yt-dlp via pip? | https://superuser.com/questions/1769217 (2023-02-17, 76,300 views) | HOW-TO (update) + FAQ |
| 2 | Download video with yt-dlp using format id | https://stackoverflow.com/questions/75195622 (2023-01-21, 58,856 views) | BLOG |
| 3 | How to download all videos with yt-dlp from a youtube channel after the redesign? | https://superuser.com/questions/1752396 (2022-11-12, 43,539 views) | BLOG |
| 4 | Using yt-dlp in a Python script, how do I download a specific section of a video? | https://stackoverflow.com/questions/73516823 (2022-08-28, 42,573 views) | BLOG |
| 5 | How to select maximum resolution and specify a format/codec in yt-dlp? | https://superuser.com/questions/1804254 (2023-08-15, 35,035 views) | BLOG |
| 6 | how to select next best quality if specified quality is not available yt-dlp | https://askubuntu.com/questions/1447856 (2022-12-29, 24,633 views) | FAQ/BLOG |
| 7 | Getting the file name of downloaded video using yt-dlp | https://stackoverflow.com/questions/74157935 (2022-10-22, 29,753 views) | BLOG (dev-leaning) |
| 8 | How to get yt-dlp to download from YouTube Music and name the tracks based on titles... | https://superuser.com/questions/1926350 (2025-10-08, 5,450 views) | BLOG |
| 9 | yt-dlp: You are using an unsupported version of Python. Only Python versions 3.9 and above are supported | https://askubuntu.com/questions/1533112 (2024-11-16, 4,394 views) | HOW-TO (troubleshooting) |
| 10 | [Announcement] Bun support is now limited and deprecated | https://github.com/yt-dlp/yt-dlp/issues/16766 (2026-05-20, 72 comments) | BLOG (JS runtime requirement; read the issue before writing) |

Count: 10. Most are 2022-2023: high view counts but older. The existing FAQ (free, sites, ffmpeg, legal) has no sourced demand data; none of the sourced questions ask "is it legal".

### Install and run problems
| Problem | Source | Fix status |
|---|---|---|
| YouTube HTTP 403 Forbidden with `android_vr` client | https://github.com/yt-dlp/yt-dlp/issues/17456 (2026-08-18, 120 comments; closed then reopened 2026-08-19) | Fixed by yt-dlp updates in the past, recurs. Commenters wanted it open until the next stable. Generic fix: update to latest (nightly if needed). Per-incident, not permanent |
| YouTube "player response playability status: UNPLAYABLE / page needs to be reloaded" | https://github.com/yt-dlp/yt-dlp/issues/16212 (2026-03-11, 80 comments) | not confirmed in what I read |
| YouTube `web_safari` m3u8 HTTP 403 | https://github.com/yt-dlp/yt-dlp/issues/15569 (2026-01-15) | not confirmed |
| Instagram stories: "You need to log in" with logged-in cookies | https://github.com/yt-dlp/yt-dlp/issues/17755 (2026-09-29) | not confirmed |
| TikTok "Unexpected response from webpage request" | https://github.com/yt-dlp/yt-dlp/issues/17403 (2026-08-10) | not confirmed |
| Unsupported Python version (pip install on old Ubuntu) | https://askubuntu.com/questions/1533112 (2024-11-16) | Use Python 3.9+ or the standalone binary. This matches the error text; I did not verify the accepted answer |
| Bun runtime support limited/deprecated | https://github.com/yt-dlp/yt-dlp/issues/16766 | Announcement; read before advising |

Pattern: most common failures are site-side breakage fixed by `yt-dlp -U`. Tool page should say "update first".

### 12-month interest direction
- Wikipedia "Yt-dlp" monthly views: 547 (2025-11) to 233 (2026-11), low point 132 (2026-07). **Falling, then partly recovering** since July. Very small numbers, low confidence. Source: Wikimedia pageviews API, `Yt-dlp`, 20251101-20261130.
- Google Trends: not available.
- Release cadence: 2026.12.12 (2026-12-13), 2026.12.06, 2026.11.23, 2026.10.26, 2026.10.21, 2026.08.19. The site manifest lags by one release.

### Blog ideas
1. **yt-dlp "HTTP Error 403: Forbidden" on YouTube: why it keeps coming back and how to fix it** (#17456, #15569, #16212).
2. **yt-dlp format selection explained: best quality, fallback quality, specific format ID** (Q2, Q5, Q6).
3. **How to download a whole channel or playlist, or just a section, with yt-dlp** (Q3, Q4).

---

## 3. LocalSend
Repo: 104,992 stars (GitHub API, 2026-12-20). No Stack Exchange tag found for localsend.

### Questions
| # | Question (as posted) | Source, date | Fit |
|---|---|---|---|
| 1 | Web client discovers devices but transfers do not start | https://github.com/localsend/localsend/issues/2951 (2026-02-25, 19 comments) | FAQ |
| 2 | Numbers below the iPad device name disappear and Windows cannot discover it | https://github.com/localsend/localsend/issues/3319 (2026-08-15, 13) | FAQ ("can't see each other") |
| 3 | Can't send files to Arch Linux from Android | https://github.com/localsend/localsend/issues/2985 (2026-03-24, 12) | HOW-TO (Linux firewall) |
| 4 | Add support for Nintendo Switch (Horizon OS) | https://github.com/localsend/localsend/issues/3551 (2026-10-07, 20) | not suited (feature request) |
| 5 | Linux: can't receive file when starting with --hidden | https://github.com/localsend/localsend/issues/3055 (2026-05-04, 14) | HOW-TO (Linux) |
| 6 | Window position and size in macOS not retained | https://github.com/localsend/localsend/issues/3506 (2026-10-02, 18) | not suited |
| 7 | 1.18.0: Waiting for SignPath certificate for Windows | https://github.com/localsend/localsend/issues/3270 (2026-08-10, 31) | BLOG/FAQ (Windows signing, SmartScreen) |

Count: 7. Below target; PAA and Reddit were the missing sources. Existing FAQ "Why can't my devices see each other?" is backed by #2951, #3319, #2985.

### Install and run problems
| Problem | Source | Fix status |
|---|---|---|
| Windows: SocketException errno 10013 on port 53317, app won't start | https://github.com/localsend/localsend/issues/2884 (2025-12-21, still open; 14 comments, latest 2026-12-05) | not confirmed. Users report port 53317 is not in `netsh ... excludedportrange` and WSL2 is installed. Changing the port in settings is a plausible workaround but not confirmed in the thread |
| Linux Flatpak: black screen / blank window | https://github.com/localsend/localsend/issues/3734 (2026-11-19, closed 2026-11-22); also #3795 (COSMIC, 2026-12-01) | Confirmed workaround (2026-12-02): `flatpak override --user --nosocket=wayland --socket=x11 org.localsend.localsend_app`. Two users then reported a Flatpak mesa update fixed it |
| Windows 1.18.0 unsigned build / waiting for SignPath certificate | https://github.com/localsend/localsend/issues/3270 (2026-08-10) | not available (status not verified) |
| Cannot discover devices (firewall, AP isolation, guest Wi-Fi) | https://github.com/localsend/localsend/issues/2951, #3319 | not confirmed in a single thread |

### 12-month interest direction
- Wikipedia: no English article found (404 for `LocalSend`). Trend: **not available**. Google Trends: not available.
- Indirect signals only: 104,992 stars; releases v1.18.0 (2026-08-10), v1.18.1 (2026-08-12), v1.18.2 (2026-08-21), v1.19.0 (2026-11-24), v1.19.1 (2026-12-12). Previous release before August was v1.17.0 on 2025-02-20, so activity resumed in Aug 2026. This is not an interest measure.
- Manifest lags: v1.19.1 is out, tool.json has v1.19.0.

### Blog ideas
1. **LocalSend can't find my device: Wi-Fi, firewall and guest-network fixes** (#2951, #3319, #2985).
2. **LocalSend on Linux: Flatpak black screen, Wayland and firewall fixes** (#3734, #3795, #3055).
3. **LocalSend on Windows: fixing "socket error 10013" and port 53317** (#2884). Hold until a confirmed fix exists.

---

## 4. scrcpy
Repo: 158,624 stars (GitHub API, 2026-12-20).

### Questions
| # | Question (as posted) | Source, date | Fit |
|---|---|---|---|
| 1 | Use scrcpy to connect to multiple smartphones | https://android.stackexchange.com/questions/234033 (2021-02-21, 37,606 views) | BLOG |
| 2 | How can I reduce lag/crashes when mirroring a screen with scrcpy? | https://android.stackexchange.com/questions/246926 (2022-06-02, 11,372) | FAQ + BLOG |
| 3 | Warning: Killing the server while running scrcpy | https://askubuntu.com/questions/1370416 (2021-10-20, 10,582) | HOW-TO (troubleshooting) |
| 4 | What is scrcpy OTG mode and how does it work? | https://android.stackexchange.com/questions/251457 (2023-05-01, 9,141) | FAQ |
| 5 | Disable touch screen while using scrcpy | https://android.stackexchange.com/questions/224255 (2020-04-22, 6,577) | FAQ |
| 6 | Executing ADB commands while running scrcpy | https://android.stackexchange.com/questions/236328 (2021-04-11, 3,240) | FAQ |
| 7 | how to connect scrcpy 3.34? | https://github.com/Genymobile/scrcpy/issues/6553 (2025-12-22, 31 comments) | HOW-TO |
| 8 | audio not work | https://github.com/Genymobile/scrcpy/issues/6693 (2026-02-25, 12) | FAQ |
| 9 | Resolution doesn't match the command request (Texture Resolution) | https://github.com/Genymobile/scrcpy/issues/6829 (2026-05-13, 24) | BLOG (optional) |

Count: 9. The existing FAQ has "Do I need to install anything on the phone?", "Wi-Fi?", "root?", "Xiaomi"; no sourced item above asks them directly, so I cannot show demand for those. Missing from the page and sourced: lag, audio, multiple devices, OTG, touch off.

### Install and run problems
| Problem | Source | Fix status |
|---|---|---|
| "adb server version (46) doesn't match this client (41); killing..." then "Could not list ADB devices" | https://github.com/Genymobile/scrcpy/issues/6553 (2025-12-22, closed 2025-12-23) | Cause is two different adb versions. A different adb on PATH/ADB variable conflicts with the one in the scrcpy folder. Fix not stated explicitly in the thread excerpt; see #7211 |
| Windows: scrcpy uses its bundled adb.exe instead of the one on PATH | https://github.com/Genymobile/scrcpy/issues/7211 (2026-12-14, closed 2026-12-18) | Confirmed by maintainer: a same-named file in the current directory takes precedence on Windows; setting the `ADB` environment variable to the full path of adb.exe works (reporter confirmed 2026-12-15) |
| v4.0 camera crash | https://github.com/Genymobile/scrcpy/issues/6885 (2026-06-02, 15) | not available |
| v4.0 image washed out | https://github.com/Genymobile/scrcpy/issues/6830 (2026-05-13) | not available |
| Linux KDE Plasma (Wayland/X11) window not created, package 3.3.4-1.1 | https://github.com/Genymobile/scrcpy/issues/6798 (2026-04-29) | not available |
| Virtual display goes black when screen is off | https://github.com/Genymobile/scrcpy/issues/6787 (2026-04-24) | not available |
| Windows 11 recording sometimes stops without "Recording complete" | https://github.com/Genymobile/scrcpy/issues/6652 (2026-02-05) | not available |

### 12-month interest direction
- Wikipedia "Scrcpy" monthly views: 2,925 (2025-11) to 1,401 (2026-11); peak 3,167 (2026-02). **Falling**, about -52%. Source: Wikimedia pageviews API, `Scrcpy`.
- Google Trends: not available.
- News: major versions in the window: v3.3.4 (2025-12-17), v4.0 (2026-05-12), v4.1 (2026-07-12), v5.0 (2026-10-05), v5.0.1 (2026-10-08), v5.1 (2026-12-11). v3 to v5 inside a year: any guide that names a version number goes stale fast.

### Blog ideas
1. **scrcpy lag, black screen, no audio: a fix list for v5** (Q2, Q8, #6830, #6787).
2. **"adb server version doesn't match": fixing the scrcpy and adb conflict on Windows** (#6553, #7211; the maintainer-confirmed ADB variable fix).
3. **Control a phone with the screen off, over OTG, or several phones at once with scrcpy** (Q1, Q4, Q5).

---

## 5. PowerToys
Repo: 142,583 stars (GitHub API, 2026-12-20).

### Questions
| # | Question (as posted) | Source, date | Fit |
|---|---|---|---|
| 1 | Why does hitting Alt-Space open up a search window with PowerToys? | https://superuser.com/questions/1750717 (2022-11-02, 16,118 views) | FAQ |
| 2 | How to add custom shortcuts to the PowerToys Run utility? | https://superuser.com/questions/1708513 (2022-03-07, 13,099) | BLOG |
| 3 | How to increase numbers in filenames by specified value with Windows 10 PowerToys's PowerRename? | https://superuser.com/questions/1611399 (2020-12-20, 21,090) | BLOG |
| 4 | How to disable (or remap) the Office Hot-key | https://superuser.com/questions/1794759 (2023-07-08, 4,603) | BLOG |
| 5 | Is there a way to quickly view all active PowerToys hotkeys | https://superuser.com/questions/1904780 (2025-06-12) | FAQ |
| 6 | Disable window always-on-top | https://superuser.com/questions/176394 (2010-08-16, 41,764 views; PowerToys-tagged, answer likely historical) | not suited (dated) |
| 7 | how to Control PowerToys directly from Command Palette | https://github.com/microsoft/PowerToys/issues/44851 (2026-01-20, 28 comments) | FAQ/BLOG |
| 8 | Proposal: Command Palette Dock | https://github.com/microsoft/PowerToys/issues/45201 (2026-01-29, 147 comments) | not suited (proposal) |
| 9 | Command Palette: memory leak | https://github.com/microsoft/PowerToys/issues/48975 (2026-06-28, 26) | BLOG (optional) |
| 10 | PowerToys randomly exits | https://github.com/microsoft/PowerToys/issues/50169 (2026-08-27, 27) | HOW-TO (troubleshooting) |

Count: 10 (two not suited). Existing FAQ covers free, installer choice, macOS/Linux, other install methods; none appears in the sourced questions. Page text mentions PowerToys Run; the 2026 GitHub activity is about Command Palette, so check the page mentions it.

### Install and run problems
| Problem | Source | Fix status |
|---|---|---|
| "You must install .NET Desktop Runtime to run this application" (Scoop install of v0.100.0) | https://github.com/microsoft/PowerToys/issues/48432 (2026-06-10, closed 2026-11-23) | Confirmed: maintainer says fixed in #52038 and shipped after v0.102; a user confirmed on v0.102.3290 (2026-12-14). Fix: update to a current build |
| PowerToys Run VS Code plugin: no results since VS Code 1.118 | https://github.com/microsoft/PowerToys/issues/47445 (2026-04-29, 26) | not available |
| Grab and Move: ALT key not working as expected | https://github.com/microsoft/PowerToys/issues/47271 (2026-04-28, 30) | not available |
| Command Palette memory growth (v0.100.1) | https://github.com/microsoft/PowerToys/issues/48834 (2026-06-24, 40) | not available |
| Random exits | https://github.com/microsoft/PowerToys/issues/50169 | not available |

### 12-month interest direction
- Wikipedia "Microsoft PowerToys" monthly views: 4,041 (2025-11) to 2,067 (2026-11); peak 4,950 (2026-01). **Falling**, about -49%. (The `PowerToys` redirect shows 26 to 13, ignored.) Source: Wikimedia pageviews API, `Microsoft_PowerToys`.
- Google Trends: not available.
- News: v0.103.3501 on 2026-12-16, v0.103.3481 on 2026-12-14, v0.103.3431 on 2026-12-11, v0.102.3290 on 2026-12-01. Command Palette is the 2026 headline feature on GitHub (Dock proposal, 147 comments).

### Blog ideas
1. **PowerToys Command Palette vs PowerToys Run: what changed and which to use** (#44851, #45201, Q1, Q2).
2. **PowerToys won't start or keeps closing: .NET runtime, crashes and the fixes** (#48432 confirmed fix, #50169).
3. **PowerRename and other shortcuts: rename files in bulk, view all hotkeys, and fix hotkey conflicts (Alt+Space, Office key)** (Q1, Q3, Q4, Q5).

---

## Summary
| Tool | Questions found | Install problems with confirmed fix | 12-month direction (Wikipedia proxy) | Blog topics |
|---|---|---|---|---|
| ventoy | 9 | 0 of 5 (1 single-user report) | falling (-31%) | 3 |
| yt-dlp | 10 | 0 permanent; update is the recurring answer | falling, small recovery since July | 3 |
| localsend | 7 | 1 (Flatpak) | not available | 3 |
| scrcpy | 9 | 1 (ADB variable) | falling (-52%) | 3 |
| powertoys | 10 | 1 (.NET runtime) | falling (-49%) | 3 |

Priority suggestion for Nova/Rank: the strongest sourced, fix-confirmed topics are scrcpy ADB conflict, PowerToys .NET runtime and Command Palette, and the yt-dlp 403 article. Not verified: whether the falling Wikipedia trend reflects falling search interest; Google Trends should be pulled by hand.
