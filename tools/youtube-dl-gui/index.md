---
title: Open Video Downloader (youtube-dl-gui): Free GUI
description: Open Video Downloader is a free, open-source GUI for yt-dlp on Windows, macOS and Linux. See features, files, licence and limits.
---

# Open Video Downloader (youtube-dl-gui)

Open Video Downloader, also known by its repository name youtube-dl-gui, is a free, open-source desktop app for Windows, macOS and Linux. According to its README, it is "a simple, cross-platform desktop application that lets you download videos, audio, subtitles and metadata from hundreds of supported websites, not just YouTube". It gives yt-dlp a graphical interface, so you do not have to use the command line. The latest GitHub release is app-v3.2.1, published on 5 July 2026.

The short answer: download the file for your system from this page (the Windows x64 setup is about 4.3 MiB), run it like a normal installer, paste a link and pick a format. The project recommends the GitHub download over the Microsoft Store build.

Open Video Downloader is an independent project. It is not made by, endorsed by or affiliated with YouTube or Google, and Toolbit is not affiliated with it either. Respect the terms of the sites you use and the copyright of the content you download; the project's own disclaimer says the same, and Toolbit makes no statement about what is legal where you live.

## What Open Video Downloader is

The project README says the app "provides an easy-to-use interface around yt-dlp". yt-dlp is the command-line downloader that does the actual work; Open Video Downloader adds a window, a queue, format choices and settings on top of it. The interface is built with Vue 3 and the backend is Rust with Tauri, according to the README. When you add a video or playlist, the app asks yt-dlp for information, processes your options, starts the download and shows progress and any errors.

This page is a catalogue entry. It summarises what the project says about itself and links to its official downloads. Toolbit does not host the app or run downloads.

## Features in detail

Everything below comes from the project README. Toolbit has not tested every item.

### Audio or video downloads

You can grab full videos or extract only the audio track. The README also says the app saves available captions and video information automatically.

### Quality control

You choose the resolution, the frame rate and an output format such as MP4 or MKV. What is available depends on the site and the video.

### Playlists and queueing

The README says you can download entire playlists in one go. A "smart queueing" feature balances several downloads so that your computer does not slow down; Toolbit has not measured that effect.

### Output and filenames

You set the download folder and control filenames with presets or custom templates.

### Authentication

For sites that need it, the app supports browser cookie files, basic authentication and video passwords.

### Automatic updates

The README says both the app and yt-dlp are kept up to date automatically. It adds that the Microsoft Store build does not support automatic yt-dlp updates and that Store updates arrive more slowly, which is why the project recommends the GitHub download.

### Interface

The app has light and dark modes that follow the system theme, progress and error messages, notifications and keyboard shortcuts to queue and start downloads.

## Which file should I download?

The README lists one file per system. The names in the v3.2.1 release are:

| Your computer | File |
|---|---|
| Windows, Intel or AMD | `Open.Video.Downloader_3.2.1_x64-setup.exe` (also a portable `x64-portable.zip`) |
| Windows on ARM | `Open.Video.Downloader_3.2.1_arm64-setup.exe` |
| Mac, Apple silicon (M1 and newer) | `Open.Video.Downloader_3.2.1_aarch64.dmg` |
| Mac, Intel | `Open.Video.Downloader_3.2.1_x64.dmg` |
| Linux x64, any distribution | `Open.Video.Downloader_3.2.1_amd64.AppImage` |
| Linux Debian or Ubuntu | `.deb` for amd64 or arm64 |
| Linux Fedora or RHEL | `.rpm` for x86_64 or aarch64 |

Files ending in `.sig` and the `latest.json` file belong to the updater, not to you. The buttons on this page point to the Windows x64 setup, the macOS Apple silicon disk image and the Linux x64 AppImage.

## Other ways to install

The README also gives a Homebrew cask on macOS (`brew install --cask open-video-downloader`), a WinGet command on Windows (`winget install -e --id jely2002.youtube-dl-gui`) and a Microsoft Store listing. These routes are outside GitHub, so Toolbit shows them as text only. The README recommends the GitHub download over the Store.

## System requirements

The README lists the platforms (Windows, macOS and Linux) and file types, but it does not state minimum operating system versions, memory or disk space. Developers need Node.js 24 or newer and Rust to build the app from source, according to the README. The release files for Linux are an AppImage of about 112 MiB and packages of about 13 MiB; the Windows setup is about 4.3 MiB.

## Licence

Open Video Downloader is distributed under the GNU Affero General Public License v3.0 (AGPL-3.0). The licence file in the repository is `LICENSE`. The source code is public, and the README welcomes contributions.

## Open Video Downloader compared with the command line

| Approach | What it is | Where Open Video Downloader differs |
|---|---|---|
| yt-dlp on the command line | The downloader itself | A window with queue, presets and settings on top of yt-dlp |
| Browser extensions | Run inside a browser | A separate desktop app |
| Other graphical front ends | Different scopes and trust models | Compare features and read the source before you choose |

This comparison is general. It makes no claim about speed or reliability.

## Limits and things to know

- **Depends on yt-dlp.** The app is an interface around it. What can be downloaded depends on yt-dlp and on each site.
- **Sites change.** If a site changes, downloads may fail until yt-dlp is updated. The README says yt-dlp updates automatically in the GitHub build.
- **Store build differs.** The Microsoft Store build does not support automatic yt-dlp updates, according to the README.
- **Use it responsibly.** The README says the maintainers cannot be held liable for misuse, that they do not condone using the software to violate local laws or platform terms of service, and that users are responsible for using it within legal boundaries. Respect site terms and copyright.
- **No thumbnails here.** Toolbit shows no screenshots because the README has none.

## Where to get help

The README points to the project website and the GitHub repository. Start with the [project repository](https://github.com/jely2002/youtube-dl-gui) and its issue tracker. A contribution guide (`CONTRIBUTING.md`) is in the repository.

## FAQ

### What is Open Video Downloader?

A free, open-source desktop app that gives yt-dlp a graphical interface, so you can download video, audio, subtitles and metadata without the command line.

### Is Open Video Downloader the same as youtube-dl-gui?

Yes. The repository is named youtube-dl-gui, and the app is called Open Video Downloader in the README.

### Is it free?

Yes. It is open source under AGPL-3.0, and the README does not describe a paid version.

### Is it made by YouTube or Google?

No. It is independent, and Toolbit is not affiliated with it.

### Which systems does it support?

Windows, macOS and Linux, according to the README.

### Where do I download it?

Use the buttons on this page, which link to the GitHub release files. The README also lists Homebrew, WinGet and the Microsoft Store.

### Do I need the command line or yt-dlp installed?

The README says no command-line setup is required. The app works with yt-dlp and keeps it up to date in the GitHub build.

### Which sites does it work with?

The README says "hundreds of supported websites". The list depends on yt-dlp, so check its documentation.

### Is it legal to use?

Toolbit makes no legal claim. The project says users are responsible for following local laws, site terms and copyright rules.

### Which licence does it use?

The GNU Affero General Public License v3.0.
