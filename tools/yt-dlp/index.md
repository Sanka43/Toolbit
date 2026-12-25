---
title: "yt-dlp: Command-Line Video and Audio Downloader"
description: "Download yt-dlp, a free open-source command-line program for Windows, macOS and Linux that saves audio and video from supported sites."
---

# yt-dlp

yt-dlp is a command-line program that downloads audio and video from a large number of websites. It is a maintained fork of youtube-dl, developed by the [yt-dlp project](https://github.com/yt-dlp/yt-dlp) and released under the Unlicense. This page describes version 2026.12.06. Toolbit is not affiliated with or endorsed by the yt-dlp project. The official source is the [yt-dlp GitHub repository](https://github.com/yt-dlp/yt-dlp).

Use yt-dlp only for content you own, content in the public domain or under a licence that allows downloading, or content you otherwise have the right to save. Respect each site's terms and the copyright law where you live. Toolbit does not support downloading material you have no right to copy.

## What yt-dlp does

- **Downloads from supported sites** by pasting a URL after the command.
- **Picks formats.** You choose video and audio quality, and it can merge separate streams into one file.
- **Post-processes files.** With ffmpeg it can convert, embed thumbnails and metadata, and more.
- **Updates itself.** The standalone builds can update to the latest stable or nightly version.

It has no window. You run it from a terminal.

## Who it is for

yt-dlp suits people comfortable with a terminal who want to archive their own uploads, save lectures or openly licensed media, or script downloads.

## Downloads and platforms

The official builds for version 2026.12.06 are on GitHub releases.

| Platform | Files |
| --- | --- |
| Windows (Windows 10 or later) | `yt-dlp.exe` (x64), `yt-dlp_x86.exe`, `yt-dlp_arm64.exe` |
| macOS (10.15 or later) | `yt-dlp_macos` (universal) |
| Linux | `yt-dlp_linux` (x86_64), `yt-dlp_linux_aarch64`, musl builds |
| Any with Python | `yt-dlp` (zipimport; needs Python) |

The README says Python 3.11 or newer is supported. It also strongly recommends installing ffmpeg and ffprobe, which are needed for merging video and audio. See the [installation guide](/yt-dlp/how-to-install). If downloads stop with a 403 error, read [yt-dlp HTTP Error 403 Forbidden: causes and fixes](/blog/yt-dlp-http-error-403-forbidden-fix).

## Common commands

These options come from the [yt-dlp README](https://github.com/yt-dlp/yt-dlp#usage-and-options) for version 2026.12.06. Replace `URL` with a page you have the right to download from.

| Task | Command |
| --- | --- |
| List the available formats | `yt-dlp -F URL` |
| Pick a format by its code | `yt-dlp -f CODE URL` |
| Best video plus best audio, merged | `yt-dlp -f "bv*+ba/b" URL` |
| Up to 720p | `yt-dlp -f "bv[height<=?720]+ba/b" URL` |
| Audio only, as MP3 | `yt-dlp -x --audio-format mp3 URL` |
| Download subtitles | `yt-dlp --write-subs --sub-langs "en.*" URL` |
| Whole playlist from a video link | `yt-dlp --yes-playlist URL` |
| Name files by title | `yt-dlp -o "%(title)s.%(ext)s" URL` |

`-x` and merging separate video and audio both need ffmpeg and ffprobe. The supported `--audio-format` values are best, aac, alac, flac, m4a, mp3, opus, vorbis and wav. See the README's [format selection](https://github.com/yt-dlp/yt-dlp#format-selection) and [output template](https://github.com/yt-dlp/yt-dlp#output-template) sections for the full syntax.

## Stable or nightly

The README describes three release channels. `stable` is the default and is published about monthly. `nightly` is published on any day with changes, and the README calls it the recommended channel for regular users, because sites change faster than stable releases. Switch with `yt-dlp --update-to nightly`, and back with `yt-dlp --update-to stable`. Before reporting a bug, the project asks you to try the nightly build first.

## Common errors

| Error | Likely cause | What to do |
| --- | --- | --- |
| `HTTP Error 403: Forbidden` on a download | The site refused the request | Update first, then try browser cookies. See the [403 fix guide](/blog/yt-dlp-http-error-403-forbidden-fix). |
| HTTP 403 while running `yt-dlp -U` | Too many unauthenticated GitHub API requests from your IP | The README suggests setting `YTDLP_UPDATER_TOKEN`, or updating to a specific tag with `--update-to CHANNEL@TAG`. |
| Video and audio saved as two files, or `-x` fails | ffmpeg or ffprobe is not installed | Install the ffmpeg binary (not the Python package of the same name), as in the [installation guide](/yt-dlp/how-to-install). |

## Frequently asked questions

### Is yt-dlp free?

Yes. The repository code is under the Unlicense. The README notes that many release files bundle code from other projects with different licences.

### Which sites does it support?

A large number, and the list changes. The project maintains a list of supported sites in its repository.

### Do I need ffmpeg?

Not to start, but the README strongly recommends it. It is required for merging separate video and audio files and for many post-processing tasks.

### Why did yt-dlp stop working on a site?

Sites change often, so update first with `yt-dlp -U` or switch to the nightly channel. For 403 errors, follow [yt-dlp HTTP Error 403 Forbidden: causes and fixes](/blog/yt-dlp-http-error-403-forbidden-fix).

### Is downloading legal?

It depends on the content, the site's terms and your country's law. Download only what you have the right to save.
