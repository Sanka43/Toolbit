# SERP and keyword data: ventoy, yt-dlp, localsend, scrcpy, powertoys

Collected by Dredge on 2026-12-20. Market: global, English.

## Read this first (limits of the data)

- **Source of all SERP data:** a web search tool (US-based, run 2026-12-20), not Google itself. The tool returns a set of result links and short summaries. Order is not a verified Google rank. Treat "top 5" below as "first 5 distinct, relevant results returned", not Google positions 1-5.
- **Search volume, keyword difficulty, CPC:** **not available** for every keyword. No Search Console, Ahrefs, Semrush or Keyword Planner access. Nothing is estimated.
- **People Also Ask and autosuggest:** not collected (no access to a real Google SERP from this tool). Scout covers user questions.
- **Keyword status labels:** `observed` = I searched this exact query on 2026-12-20 and results were relevant. `candidate` = taken from our page titles or from the results' own titles, not validated with volume data.
- **Intent labels** are my classification (informational / navigational / transactional-download / commercial-investigation), not tool data.
- **"What they cover that we don't"** is based on result titles and summaries only, plus our page titles and descriptions in `tools/<slug>/`. I did not open every competitor page or diff our full body text. Verify before writing briefs.
- Our current pages checked: `tools/<slug>/index.md` and `how-to-install.md` front matter, and `tool.json` (2026-12-20).

---

## 1. Ventoy (`/ventoy`, `/ventoy/how-to-install`)

| Item | Keyword | Intent | Volume / difficulty | Status | Source, date |
|---|---|---|---|---|---|
| Primary, tool page | ventoy download | transactional-download | not available | observed | search tool "ventoy download", 2026-12-20 |
| Primary, how-to page | how to install ventoy on usb | informational | not available | observed | search tool, 2026-12-20 |

**Secondary keywords**

| Keyword | Intent | Volume | Status | Source |
|---|---|---|---|---|
| ventoy | navigational | not available | candidate | brand term, our title |
| ventoy download windows | transactional-download | not available | candidate | our page title |
| ventoy download linux | transactional-download | not available | candidate | our tool.json platforms |
| how to use ventoy | informational | not available | candidate | itsfoss.com result title "use-ventoy" |
| ventoy multiboot usb | informational | not available | candidate | our page title |
| ventoy non-destructive install | informational | not available | observed | result: ghacks.net article, 2026-12-20 |
| ventoy2disk | navigational | not available | candidate | install guides mention Ventoy2Disk |
| ventoy secure boot | informational | not available | candidate | Linux guide summary mentions the option |
| ventoy livecd iso | transactional-download | not available | candidate | GitHub/SourceForge release names |
| ventoy alternatives | commercial-investigation | not available | observed | AlternativeTo results, 2026-12-20 |
| ventoy vs rufus | commercial-investigation | not available | observed | AlternativeTo "?toid=rufus" result |
| ventoy vs balenaEtcher | commercial-investigation | not available | observed | search tool, 2026-12-20 |

**Top results, "ventoy download"** (search tool, 2026-12-20)

| # | URL | Page type | Covers that our page may not |
|---|---|---|---|
| 1 | https://github.com/ventoy/Ventoy/releases | official release list | SHA256 checksums, Live CD ISO, all versions |
| 2 | https://www.neowin.net/software/ventoy/ | download-site listing | version history, changelog |
| 3 | https://sourceforge.net/projects/ventoy/files/v1.1.10 | mirror | alternative mirror, Live CD ISO |
| 4 | https://chocolatey.org/packages/ventoy/1.0.96 | package-manager page | `choco install` command |
| 5 | https://portableapps.com/apps/utilities/ventoy-portable | portable-app page | portable packaging |

Note: the tool's own summary says sources disagree on the latest version (1.1.16 / 1.1.17 / 1.1.19). Our tool.json says v1.1.19.

**Top results, "how to install ventoy on usb"** (same date)

| # | URL | Page type | Covers that our page may not |
|---|---|---|---|
| 1 | https://itsfoss.com/use-ventoy | tutorial | Linux GUI and CLI steps |
| 2 | https://www.howtogeek.com/802328/how-to-boot-multiple-linux-distributions-with-ventoy/ | tutorial | multi-distro boot walkthrough |
| 3 | https://www.ghacks.net/2021/11/11/you-may-now-use-ventoy-without-deleting-data-on-usb-sticks/ | news/how-to | non-destructive install (1.0.59+) |
| 4 | https://windowsreport.com/ventoy-download/ | tutorial | Windows 10 step list |
| 5 | https://wiki.gentoo.org/wiki/User:Wuseman/Ventoy | wiki | `Ventoy2Disk.sh -i /dev/sdX` CLI, Secure Boot |

**Comparison / alternatives queries** (AlternativeTo results, 2026-12-20)
- ventoy alternatives, rufus vs ventoy, balenaEtcher vs ventoy: observed. AlternativeTo names Rufus (Windows only), balenaEtcher, YUMI exFAT, UNetbootin, Universal USB Installer. Also observed: iVentoy alternatives.
- Volume: not available.

---

## 2. yt-dlp (`/yt-dlp`, `/yt-dlp/how-to-install`)

| Item | Keyword | Intent | Volume / difficulty | Status | Source, date |
|---|---|---|---|---|---|
| Primary, tool page | yt-dlp download | transactional-download | not available | observed | search tool, 2026-12-20 |
| Primary, how-to page | how to install yt-dlp windows | informational | not available | observed | search tool, 2026-12-20 |

**Secondary keywords**

| Keyword | Intent | Volume | Status | Source |
|---|---|---|---|---|
| yt-dlp | navigational | not available | candidate | brand term |
| yt-dlp github | navigational | not available | candidate | official repo is a top result |
| yt-dlp windows | informational | not available | candidate | tool.json platforms |
| yt-dlp exe download | transactional-download | not available | candidate | our download file name |
| yt-dlp ffmpeg | informational | not available | observed | summaries stress ffmpeg needed to merge streams |
| yt-dlp winget install | informational | not available | observed | GitHub wiki lists `winget install yt-dlp` |
| yt-dlp pip install | informational | not available | observed | PyPI and guides |
| yt-dlp update | informational | not available | observed | `yt-dlp -U` in guides |
| yt-dlp nightly | informational | not available | observed | nightly-builds repo mentioned |
| yt-dlp vs youtube-dl | commercial-investigation | not available | observed | linuxconfig, VideoProc results |
| yt-dlp gui | commercial-investigation | not available | observed | AlternativeTo: ytdlp-interface, MeTube, Tartube |
| yt-dlp alternatives | commercial-investigation | not available | observed | AlternativeTo (250+ listed) |

**Top results, "yt-dlp download"**

| # | URL | Page type | Covers that our page may not |
|---|---|---|---|
| 1 | https://github.com/yt-dlp/yt-dlp | official repo/README | full option docs, nightly/master builds |
| 2 | https://pypi.org/project/yt-dlp | package page | pip install, dev (`--pre`) builds |
| 3 | https://www.rapidseedbox.com/blog/yt-dlp-complete-guide | third-party guide | usage examples, options walkthrough |
| 4 | https://man.archlinux.org/man/yt-dlp.1 | man page | full CLI option reference |
| 5 | https://videoconverter.wondershare.com/more-tips/yt-dlp-guide.html | vendor guide | beginner usage (vendor content) |

**Top results, "how to install yt-dlp windows"**

| # | URL | Page type | Covers that our page may not |
|---|---|---|---|
| 1 | https://github.com/yt-dlp/yt-dlp/wiki/Installation | official wiki | winget, Scoop, Chocolatey, pip commands |
| 2 | https://www.rapidseedbox.com/blog/yt-dlp-complete-guide | guide | Python + pip route, PATH |
| 3 | https://multimedia.easeus.com/video-download/how-to-use-yt-dlp.html | vendor guide | first-download examples |
| 4 | https://www.positioniseverything.net/how-to-use-yt-dlp-on-windows-2/ | tutorial | Windows usage |
| 5 | https://pypi.org/project/yt_dlp | package page | official note: yt-dlp.exe recommended for Windows |

**Comparison / alternatives queries**: yt-dlp vs youtube-dl, yt-dlp alternatives, youtube-dl alternatives (all observed, AlternativeTo and linuxconfig, 2026-12-20). Named alternatives: Cobalt Tools, MeTube, Seal (Android), ytdlp-interface, yt-bat, Tartube, Youtube-DLG (listed as discontinued). Volume: not available.

---

## 3. LocalSend (`/localsend`, `/localsend/how-to-install`)

| Item | Keyword | Intent | Volume / difficulty | Status | Source, date |
|---|---|---|---|---|---|
| Primary, tool page | localsend download | transactional-download | not available | observed | search tool, 2026-12-20 |
| Primary, how-to page | how to use localsend | informational | not available | observed | search tool, 2026-12-20 |

Note: our how-to page is an install guide, so "how to use localsend" is the observed query closest to it. "how to install localsend" was not searched.

**Secondary keywords**

| Keyword | Intent | Volume | Status | Source |
|---|---|---|---|---|
| localsend | navigational | not available | candidate | brand term |
| localsend github | navigational | not available | candidate | official repo result |
| localsend windows / mac / linux / android / ios | transactional-download | not available | candidate | official site platform list |
| localsend snap | informational | not available | observed | `sudo snap install localsend` in results |
| localsend flathub | informational | not available | observed | Flathub listing noted |
| localsend f-droid | transactional-download | not available | observed | F-Droid result |
| localsend firewall port | informational | not available | candidate | our how-to topic |
| localsend not finding devices | informational | not available | observed | results mention VPN / Local Network permission fixes |
| localsend quick save | informational | not available | observed | result summary |
| airdrop alternative windows | commercial-investigation | not available | observed | DEV Community, PCWorld results |
| localsend alternatives | commercial-investigation | not available | observed | AlternativeTo |
| localsend vs snapdrop | commercial-investigation | not available | observed | saashub compare result |

**Top results, "localsend download"**

| # | URL | Page type | Covers that our page may not |
|---|---|---|---|
| 1 | https://github.com/localsend/localsend | official repo | README advice: use app store/package manager (no auto-update) |
| 2 | https://www.localsend.org | official site | store links for all platforms |
| 3 | https://f-droid.org/en/packages/org.localsend.localsend_app | store page | Android F-Droid route |
| 4 | https://snapcraft.io/localsend | store page | Snap install |
| 5 | https://www.neowin.net/software/localsend/ | download-site listing | version listing |

**Top results, "how to use localsend"**

| # | URL | Page type | Covers that our page may not |
|---|---|---|---|
| 1 | https://github.com/localsend/localsend | official repo | usage and troubleshooting notes |
| 2 | https://www.pcworld.com/article/2288153/localsend-a-free-super-fast-way-to-transfer-files-over-wi-fi.html | review/how-to | usage walkthrough |
| 3 | https://tecmint.com/localsend-share-files-linux-windows | tutorial | Linux/Windows/Mac sharing steps |
| 4 | https://itsfoss.com/news/localsend.md | news/review | feature overview |
| 5 | https://localsend.org/ | official site | feature overview |

**Comparison / alternatives queries**: airdrop alternatives, localsend alternatives, localsend vs snapdrop (observed, 2026-12-20). Names that recur: PairDrop, Snapdrop, KDE Connect, Syncthing, OnionShare, Croc, Warpinator. Volume: not available.

---

## 4. scrcpy (`/scrcpy`, `/scrcpy/how-to-install`)

| Item | Keyword | Intent | Volume / difficulty | Status | Source, date |
|---|---|---|---|---|---|
| Primary, tool page | scrcpy download | transactional-download | not available | observed | search tool, 2026-12-20 |
| Primary, how-to page | how to install scrcpy on windows | informational | not available | observed | search tool, 2026-12-20 |

**Secondary keywords**

| Keyword | Intent | Volume | Status | Source |
|---|---|---|---|---|
| scrcpy | navigational | not available | candidate | brand term |
| scrcpy github | navigational | not available | candidate | official repo |
| scrcpy windows | transactional-download | not available | candidate | our title |
| scrcpy winget | informational | not available | observed | `winget install --exact Genymobile.scrcpy` |
| scrcpy mac / brew install scrcpy | informational | not available | observed | Homebrew command in results |
| scrcpy usb debugging | informational | not available | observed | setup steps in results |
| scrcpy wireless / over wifi | informational | not available | candidate | our page title mentions Wi-Fi |
| mirror android screen to pc | informational | not available | candidate | our page title |
| control android from pc | informational | not available | observed | 9to5google, Tom's Hardware titles |
| scrcpy gui | commercial-investigation | not available | observed | escrcpy, guiscrcpy, QtScrcpy |
| scrcpy alternatives | commercial-investigation | not available | observed | AlternativeTo |
| scrcpy vs vysor / airdroid cast | commercial-investigation | not available | observed | AlternativeTo, AirDroid blog |

**Top results, "scrcpy download"**

| # | URL | Page type | Covers that our page may not |
|---|---|---|---|
| 1 | https://github.com/Genymobile/scrcpy/blob/master/doc/windows.md | official doc | SHA-256 checksums, 32-bit zip, package managers |
| 2 | https://sourceforge.net/projects/scrcpy.mirror/files/v3.3.3 | mirror | older versions |
| 3 | https://www.heise.de/download/product/scrcpy | download-site listing | version info (German site) |
| 4 | https://fosshub.com/scrcpy.html | download-site listing | alternative host |
| 5 | https://community.chocolatey.org/packages/scrcpy/2.2.0.20231210 | package page | `choco install scrcpy` |

Note: results show stale versions (2.4, 3.3.x, 4.0). Our tool.json says v5.1 (2026-12-11), so version freshness is a differentiator.

**Top results, "how to install scrcpy on windows"**

| # | URL | Page type | Covers that our page may not |
|---|---|---|---|
| 1 | https://github.com/Genymobile/scrcpy/blob/master/doc/windows.md | official doc | winget, Chocolatey, Scoop |
| 2 | https://www.tomshardware.com/how-to/control-android-device-from-pc-using-scrcpy | tutorial | full walkthrough with phone setup |
| 3 | https://us.smartprix.com/bytes/how-to-set-up-scrcpy-for-mirorring-phone-on-windows/ | tutorial | setup steps |
| 4 | https://deepwiki.com/Genymobile/scrcpy/1.2-installation-and-setup | docs summary | install matrix |
| 5 | https://www.testmuai.com/blog/scrcpy/ | vendor blog | testing use case |

**Comparison / alternatives queries**: scrcpy alternatives, vysor alternatives, scrcpy reviews (AirDroid blog), escrcpy (all observed, 2026-12-20). Names: Vysor (paid), AirDroid Cast (paid), ApowerMirror, escrcpy, guiscrcpy, QtScrcpy. AirDroid and PigeonCast pages are vendor marketing. Volume: not available.

---

## 5. PowerToys (`/powertoys`, `/powertoys/how-to-install`)

| Item | Keyword | Intent | Volume / difficulty | Status | Source, date |
|---|---|---|---|---|---|
| Primary, tool page | powertoys download | transactional-download | not available | observed | search tool, 2026-12-20 |
| Primary, how-to page | how to install powertoys windows 11 | informational | not available | observed | search tool, 2026-12-20 |

**Secondary keywords**

| Keyword | Intent | Volume | Status | Source |
|---|---|---|---|---|
| powertoys | navigational | not available | candidate | brand term |
| microsoft powertoys | navigational | not available | candidate | our title |
| powertoys github | navigational | not available | candidate | repo |
| powertoys windows 10 | informational | not available | observed | titles in install results |
| powertoys winget | informational | not available | observed | `winget install --id Microsoft.PowerToys` |
| powertoys microsoft store | informational | not available | observed | Microsoft Learn install page |
| powertoys per-user vs machine-wide | informational | not available | candidate | our how-to topic |
| powertoys fancyzones | informational | not available | candidate | our page feature list |
| powertoys run | informational | not available | candidate | our page feature list |
| powertoys utilities / features | informational | not available | observed | Windows Central "9 utilities" result |
| powertoys alternatives | commercial-investigation | not available | observed | AlternativeTo, TechSpot |
| powertoys vs autohotkey / everything / flow launcher | commercial-investigation | not available | observed | alternatives roundup, 2026-12-20 |

**Top results, "powertoys download"**

| # | URL | Page type | Covers that our page may not |
|---|---|---|---|
| 1 | https://developer.microsoft.com/en-us/windows/powertoys | official page | Store link, WinGet command |
| 2 | https://www.chocolatey.org/packages/powertoys | package page | `choco install powertoys` |
| 3 | https://www.heise.de/download/product/microsoft-powertoys-446 | download-site listing | version listing (German site) |
| 4 | https://gizmodo.com/download/microsoft-powertoys | download-site listing | mirror |
| 5 | https://www.techrepublic.com/article/windows-10-powertoys-a-cheat-sheet/ | guide | feature overview |

**Top results, "how to install powertoys windows 11"**

| # | URL | Page type | Covers that our page may not |
|---|---|---|---|
| 1 | https://learn.microsoft.com/windows/powertoys/install | official doc | requirements, x64 and Arm64, install options |
| 2 | https://tomsguide.com/how-to/how-to-get-powertoys-in-windows-11 | tutorial | Windows 11 walkthrough |
| 3 | https://pureinfotech.com/install-powertoys-windows/ | tutorial | Windows 10 and 11 steps |
| 4 | https://windowsreport.com/install-powertoys-windows-11/ | tutorial | install and basic use |
| 5 | https://techradar.com/computing/windows/how-to-get-started-with-the-windows-11-utility-collection-powertoys | tutorial | getting-started tour of utilities |

**Comparison / alternatives queries**: powertoys alternatives (observed, 2026-12-20). Names: AutoHotkey, Flow Launcher, Raycast, Everything, ShareX, Ditto, Sysinternals, Linux equivalents (Tiling Assistant for FancyZones). Volume: not available.

---

## What stays unverified

1. True Google rank order and SERP features for every query.
2. All volume, difficulty and CPC numbers (no tool access). Suggested next step: Rank pulls Search Console data once the site is verified, or the owner provides a keyword-tool export.
3. Every `candidate` keyword.
4. Competitor body content (only titles and summaries were read).
5. People Also Ask and autosuggest (Scout/browser pass needed).
