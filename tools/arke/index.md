---
title: "Arke: Free Rust File Explorer for Windows 10/11"
description: "Arke is a free, open-source Windows file explorer written in Rust. Download v0.15.0: tabs, split view, Quick Look, instant search, no telemetry."
---

# Arke

**Arke is a free, open-source file explorer for Windows 10 and 11, written in Rust, that keeps its window responsive while it lists, copies, searches and deletes files.** It is GPU-rendered, ships as one small exe, and adds tabs, split view, Quick Look previews and a file name index for instant search. It is released under the AGPL-3.0 licence by [Koimsurai](https://github.com/Koimsurai/Arke). The latest GitHub release is **v0.15.0** (24 December 2026). The project says it has no telemetry, accounts or ads.

Toolbit is not affiliated with Arke or its author. The official sources are the [GitHub repository](https://github.com/Koimsurai/Arke) and its releases page. Every figure on this page comes from the project's README, its documentation or the v0.15.0 release notes, and we have not benchmarked Arke ourselves.

## What is Arke?

Arke is an alternative to Windows File Explorer. You use it to browse folders, copy and move files, search, preview and organise, but it is a separate program with its own interface. The README sums it up as "a file explorer for Windows that never freezes".

The idea behind that sentence is that listing, sorting, thumbnails, search and file operations all run off the UI thread. According to the README, an offline network share or a folder with 100,000 files does not stop you from scrolling, typing or switching tabs. Arke is built on GPUI, the UI framework of the Zed editor, which is why it draws its interface on the GPU.

By default Arke changes nothing in Windows. The README says the installer, the optional search service and the optional "Open folders in Arke" setting write to the registry, and each change is undone when you remove it or turn it off. The project keeps a page listing every key and file it touches. Shell extensions from other programs run in a separate process, so a buggy one cannot take Arke down.

## Features in detail

These come from the README and the project's feature list:

- **Instant search.** Arke keeps a file name index of your local drives that is current the moment you open it. Search works as you type, in a folder or across the whole computer, with filters for type, size and date, and inside files. The search syntax follows the Everything search tool.
- **Many folders at once.** Tabs sit in a vertical sidebar. Workspaces remember their tabs, and split view gives two panes that browse in sync or compare their contents.
- **Quick Look.** Press Space to preview images, camera raw files, PDF, Office documents, Markdown, code, archives, videos and audio.
- **Views.** Details, List, icons, columns and Photos. Each folder remembers its view, sorting, grouping and columns. The Photos view shows pictures at their own shapes, none cropped, with the months and years beside them.
- **File jobs.** Copies run several files at once, a whole folder goes to the Recycle Bin in one step, and jobs can be paused one by one. There is undo and redo, batch rename and a Shelf for collecting files from different folders.
- **Places.** Network shares that fail fast when offline, OneDrive status, phones, SFTP, WebDAV and FTP (experimental), and zip, 7z, tar and RAR archives.
- **A fast context menu.** Arke has its own menu, with the full Windows menu one click away. Since v0.15.0 you can add your own programs and scripts to it.
- **Your layout and colours.** A layout editor lets you drag toolbar buttons and sidebar sections. There are light, dark and dark gray themes, accent colours and a background tint or image.
- **Keyboard and screen readers.** Everything can be reached from the keyboard, every shortcut can be changed, and the README says it works with screen readers (checked with NVDA).

## Requirements

- **Windows 10 version 1809, Windows Server 2019 or later**, as the README states. The release has x64 and ARM64 builds. Most PCs are x64.
- **No administrator rights to start.** The README says Arke never asks for them when it first starts, and the installer can set Arke up for your account without administrator approval or for all users.
- **A Linux preview exists** (X11 and Wayland, x86_64 and ARM64). The README says it comes with the release candidates for now, so this page covers Windows only. A macOS version is described as "later", with no date.

## Downloads and versions

The v0.15.0 release has these main files:

| File | Size on GitHub | When to pick it |
|---|---|---|
| `arke-0.15.0-setup.exe` | 21.4 MB | x64 installer. Adds Arke to the Start menu and to Settings, Apps |
| `arke-0.15.0.exe` | 67.5 MB | x64 portable single exe that runs from any folder |
| `arke-0.15.0-arm64-setup.exe` | 19.5 MB | ARM64 installer |
| `arke-0.15.0-arm64.exe` | 56.6 MB | ARM64 portable exe |

Each file also has `.sha256` and `.minisig` companions, and the release carries release notes and changelogs. The README says the two download types are the same Arke, with the same features and updates. The download button on this page uses the x64 installer. The [install guide](/arke/how-to-install) explains the portable build and the Scoop route.

The README says Arke is published only on GitHub Releases and through its Scoop bucket, with a mirror on SourceForge. It warns that other download sites are not run by the author, that their files do not match the official releases, and that two named sites serve malware. Check the repository owner before you download.

## What changed in v0.15.0

The release notes, dated 24 December 2026, list these highlights:

- **Tags.** Files and folders can have tags, and search finds them too (for example `tag:Review`).
- **Workspaces.** They are icons at the bottom of the sidebar, remember their tabs and survive a restart.
- **Favorites and Shelf.** Favorites can be grouped, folded and dragged into order, and the Shelf can copy or move several items at once.
- **Your own menu.** Custom commands for programs, batch files and PowerShell scripts, under Settings, Context menu.

Several behaviours changed as well. For example, subfolders no longer inherit the view and sort of the folder above unless you tick "Also apply to subfolders". Read the full notes on the release page before you update.

## How Arke compares

The README compares Arke with Windows File Explorer, and in one row with File Pilot and Everything. All of these numbers are the author's own, from one PC that had company-managed antivirus. The author says that slows every program down and that the gaps are smaller with Microsoft Defender alone.

| Task (Arke 0.14, per the README) | Arke | Comparison program |
|---|---|---|
| Copy 20,011 files (154 MB) into another folder | 22.2 s | File Explorer: 208.1 s |
| Send a folder of 20,011 files to the Recycle Bin | 0.2 s | File Explorer: 22.0 s |
| Extract 10,019 files from a ZIP | 7.7 s | File Explorer: 120.2 s |
| Find one file anywhere on C: | 3.4 s | File Explorer: no result after 90 s |
| Open a folder with 1,000,000 files | 2.5 s | File Pilot 0.8.5: 3.1 s; File Explorer: 5.7 s |
| Index a ReFS drive from scratch | 10.2 s | Everything 1.4.1: 118 s |

The README adds that the whole-drive search result applies outside the folders Windows Search indexes, and that inside those folders File Explorer is much faster. Treat these as vendor-reported results and test on your own PC. The full method is on the project's benchmark page.

## Limits and things to know

- **The exes are not code-signed for Windows.** The README says SmartScreen may ask for confirmation the first time, and some antivirus software blocks each new version until you allow it. Releases come with SHA-256 checksums and a VirusTotal scan.
- **Windows may still open File Explorer.** The project FAQ says that on some PCs Windows sends Win+E and the taskbar's File Explorer icon straight to File Explorer. Arke still catches Win+E, but only while it runs.
- **Open and Save dialogs stay Windows' own.** Replacing them would need code inside every other program, which Arke does not do by default.
- **Some devices are read-only.** iPhones, most cameras and locked memory cards cannot take files, as in File Explorer.
- **Search results show as a list.** Results from subfolders and the whole computer use the Details view for now.
- **Whole-computer search can miss changes** made while Arke was closed, unless you turn on the optional background search service.
- **Things it will not do.** No plugins that run inside Arke, no web browser, no telemetry, and no pull requests until around version 1.0.
- **Experimental parts.** FTP, WebDAV and SFTP support is marked experimental, and Linux is a preview.

## FAQ

### What is Arke?

Arke is a free, open-source file explorer for Windows 10 and 11, written in Rust. It replaces File Explorer for everyday browsing, with tabs, split view, Quick Look and fast search.

### Is Arke free?

Yes. The README says there is no paid version and that every feature is for everyone. It is released under the AGPL-3.0 licence. The author accepts optional donations that unlock nothing.

### Does the AGPL licence affect me if I only use it?

No, according to the README. The licence only adds obligations when you distribute a modified Arke or offer it over a network. Using it at home or inside a company carries none.

### Which Windows versions does Arke support?

Windows 10 version 1809, Windows Server 2019 or later, including Windows 11, on x64 and ARM64.

### Does Arke collect any data?

The README says Arke does not collect or send data about you or your files. It goes online only to check GitHub for a new version (which can be turned off), to download one, and to reach network locations you open yourself.

### Why does SmartScreen or my antivirus warn about Arke?

The exes are not code-signed, and a new unsigned exe has no reputation with SmartScreen. The README suggests checking the SHA-256 checksum or running `gh attestation verify` against the release, and says you can build it from source.

### Which file should I download?

Most PCs should take `arke-0.15.0-setup.exe` (the x64 installer). Choose the portable `arke-0.15.0.exe` if you want a single exe with no installation, and the ARM64 files only for ARM64 Windows PCs.

### How do I uninstall Arke?

Use Settings, About and updates, Remove Arke from this PC. The README says this removes it completely. The installer build can also be removed from Settings, Apps.

### Is there a version for Linux or macOS?

Linux is in preview with the release candidates, and macOS is planned later without a date. This page covers the Windows build.
