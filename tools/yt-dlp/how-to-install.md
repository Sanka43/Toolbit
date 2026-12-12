---
title: "How to Install and Use yt-dlp on Windows, macOS and Linux"
description: "Install yt-dlp for your system, add ffmpeg, and run your first download. Includes update commands and verification of the release files."
---

# How to install yt-dlp

These steps use version 2026.12.06. Download only from the [official GitHub releases page](https://github.com/yt-dlp/yt-dlp/releases/latest). Use yt-dlp only on content you have the right to download.

## Before you start

yt-dlp is a command-line program. Open a terminal (PowerShell on Windows, Terminal on macOS or Linux). The README strongly recommends installing ffmpeg and ffprobe, which are needed to merge video and audio. The project also builds ffmpeg at [yt-dlp/FFmpeg-Builds](https://github.com/yt-dlp/FFmpeg-Builds). It also recommends `yt-dlp-ejs` and a JavaScript runtime for full YouTube support.

## Windows

1. Download `yt-dlp.exe`, the standalone x64 build for Windows 10 or later. Use `yt-dlp_x86.exe` or `yt-dlp_arm64.exe` for 32-bit or ARM.
2. Put it in a folder, and add that folder to your PATH.
3. Open a new terminal and run `yt-dlp --version`.

## macOS

1. Download `yt-dlp_macos`, a universal build for macOS 10.15 or later.
2. Make it executable and move it onto your PATH:

```bash
chmod +x yt-dlp_macos
sudo mv yt-dlp_macos /usr/local/bin/yt-dlp
```

## Linux

The README recommends the Python zipimport file `yt-dlp` on Linux and BSD, which needs Python. Standalone builds are `yt-dlp_linux` (x86_64, glibc 2.17+), `yt-dlp_linux_aarch64`, and `yt-dlp_musllinux` variants.

```bash
chmod +x yt-dlp
sudo mv yt-dlp /usr/local/bin/
```

## Download a video

```bash
yt-dlp "https://example.com/your-video-url"
```

Replace the URL with a page you have the right to download from.

## Update and verify

Update a standalone build with:

```bash
yt-dlp -U
```

The release has `SHA2-256SUMS` and `SHA2-512SUMS` files with GPG signatures. The README shows how to import the project's public key and verify them.

## Troubleshooting

- If a download fails, update first. Sites change often.
- If video and audio come in separate files, install ffmpeg so they can be merged.
- Report bugs on the [yt-dlp issues page](https://github.com/yt-dlp/yt-dlp/issues), after reading its issue guidelines.

Back to the [yt-dlp overview](/yt-dlp).
