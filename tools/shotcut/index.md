---
title: Shotcut: Free Open-Source Video Editor (Win, Mac, Linux)
description: Shotcut is a free, open-source video editor with a multitrack timeline, many filters and FFmpeg format support. Download it for Windows, macOS and Linux.
---

# Shotcut

Shotcut is a free, open-source, cross-platform video editor for Windows, macOS and Linux. It has a multitrack timeline, a large set of video and audio filters and wide format support through FFmpeg, and it edits files directly without an import step. The latest release listed here is v26.11.15, published on 16 November 2026 under the GPLv3 licence by the Shotcut project (Meltytech, LLC and contributors).

Unlike a lossless cutter, Shotcut is a full editor: you can layer clips on several tracks, add titles and transitions, correct colour, mix audio and export to many formats. It is free to use and the full source code is on GitHub.

## What Shotcut is

The project README describes Shotcut as a free, open source, cross-platform video editor. Its main author is Dan Dennedy, with Brian Matherly as a contributor. It is built on the MLT multimedia framework, the Qt 6 UI toolkit (6.4 minimum), FFmpeg, Frei0r video plugins, FFTW and SDL.

The project's own summary names four selling points: support for a wide range of formats, no import required (so you edit "natively" on the timeline), Blackmagic Design support for input and preview monitoring, and resolutions up to 4K. The official features page goes further and lists 8K as well.

## Features in detail

The descriptions below come from the official Shotcut features page at shotcut.org and the project README. The README itself is short and points to that page for the full list, so this page does not add anything beyond it.

### Editing and timeline

- Native timeline editing, with no import step, and a multi-format timeline that mixes resolutions and frame rates in one project.
- A multitrack timeline with thumbnails and waveforms, plus hide, mute and lock controls per track.
- Trimming in the source player or on the timeline, with a ripple option.
- Append, insert, overwrite, lift and ripple delete, and 3-point editing.
- Split and rejoin clips, group clips, align clips by their audio, and roll an edit.
- Undo and redo, markers and ranges, and chapters exported from markers.
- Keyframes with easing functions for filter parameters.
- A playlist that also works as a clip bin, with custom and smart bins, search and filters.
- Low-resolution proxy editing and preview scaling to keep playback smooth on slower computers.

### Video effects and colour

- Compositing across video tracks, with blend modes such as Over, Add, Multiply, Screen and Overlay.
- A long list of video filters, including blur, chroma key, crop, glow, motion tracker, stabilise, text, vignette and more.
- 3-way colour wheels for correction and grading, an eyedropper for white balance, and 3D LUT support.
- HDR10 (PQ) and HLG support with tone mapping from HDR to SDR, 10-bit video end to end and linear colour processing.
- Speed changes, reverse, freeze frame and time remap.
- 360-degree video filters.
- Wipe transitions and dissolve transitions made by overlapping clips on a track.

### Audio

- Audio mixing across all tracks, volume and fader controls, and fades on the timeline.
- A long list of audio filters, including compressor, equaliser, limiter, noise gate, normalise, reverb and noise reduction.
- Audio scopes: loudness, peak meter, waveform, spectrum, surround and vector.
- Record directly to the timeline, for example for voiceover, and automatic audio ducking.
- Experimental VST2 and LV2 plugin support, which the project marks as work in progress.

### Formats, capture and export

- Formats come from FFmpeg, and Shotcut is codec independent, so it does not rely on codecs installed on your system.
- Image formats such as AVIF, BMP, GIF, JPEG, PNG, SVG, TIFF and WebP, and image sequences.
- Import of SRT, VTT, ASS and SSA subtitles, with subtitle editing and burn-in.
- Webcam, audio and screen capture.
- Export and transcode to many formats and codecs, with batch encoding and job control, hardware-accelerated encoding and decoding where the system supports it, and EDL export.
- Video files with an alpha channel can be read and written.

### Interface

- Dockable panels, saved layouts, native-OS look, plus dark and light themes.
- Video scopes: histogram, RGB parade, waveform and vectorscope.
- Editable keyboard shortcuts and a command search.
- Translations for dozens of languages. The project notes that not all of them are complete.
- It can run as a portable app from an external drive.

## Requirements

The official download page lists the supported systems for the current build:

| System | Requirement |
| --- | --- |
| Windows | Windows 10 or 11 on an Intel or AMD CPU, minimum Windows 10 build 1809 (October 2018 Update). Windows 10/11 on ARM has its own build. |
| macOS | 64-bit macOS 12 or newer (macOS 12 to 27). |
| Linux | 64-bit distributions such as Mint 21+, Ubuntu and Pop!_OS 22.04+, Debian 12+, Fedora 36+, Manjaro 21.3+, MX Linux 23+ and elementary OS 7+. |

Older systems are served by older releases: the last version for Windows 7 and 8 is 22.12.21, the last for macOS 11 is 24.11.17, and the last for macOS 10.14 and 10.15 is 24.01.31. The project also notes that a Mac from 2013 or earlier can show a video preview colour problem since the move to Apple Metal, and recommends version 22.12.21 in that case. The page gives no minimum RAM or GPU figure, so check the project's documentation if you plan heavy 4K work.

## Which download to pick

The v26.11.15 release on GitHub offers these files:

| System | File |
| --- | --- |
| Windows, Intel or AMD | shotcut-win64-26.11.15.exe (installer) or shotcut-win64-26.11.15.zip (portable) |
| Windows on ARM | shotcut-win_ARM-26.11.15.exe or shotcut-win_ARM-26.11.15.zip |
| macOS | shotcut-macos-26.11.15.dmg |
| Linux, x86_64 | shotcut-linux-x86_64-26.11.15.AppImage or shotcut-linux-x86_64-26.11.15.txz |

The release also contains an unsigned macOS disk image, a source archive and checksum files (md5 and sha256). The download page says the unsigned app bundle exists so you can modify the build under the free software licence; most people should pick the normal dmg. The [install guide](/shotcut/how-to-install) covers each system step by step.

## How Shotcut compares with other tools

Shotcut sits between a simple trimmer and a professional suite. It is a good fit if you want a free editor with a traditional multitrack timeline, effects and colour tools, and no account. For comparison, a tool such as LosslessCut only cuts and joins files without re-encoding, which is faster but cannot add effects, titles or transitions. Commercial suites such as DaVinci Resolve or Premiere Pro offer more specialised tools. This page makes no claims about their features, so check their own sites before you decide.

## Limits to know before you start

- **Export re-encodes.** Editing in Shotcut produces a new encoded file when you export, so it takes longer than a lossless cut and the result depends on the export settings you choose.
- **It needs a reasonably modern computer.** Real-time preview of effects, especially at 4K, depends on your CPU and GPU. Proxy editing and preview scaling are there to help.
- **Some features are marked work in progress.** The project lists VST2, LV2 and OpenFX plugin support this way.
- **Older operating systems need older builds.** See the requirements table.
- **Linux needs some system packages.** The portable tar download may need JACK and other packages from your distribution.
- **Download source matters.** Take files only from the official site, shotcut.org, or the project's GitHub repository.

## Privacy and licence

Shotcut is released under GPLv3, and the source code is available. The README says nothing about telemetry, so this page makes no claim about it either. Check the project's privacy information on shotcut.org if this matters to you.

Shotcut is a trademark of Meltytech, LLC.

## FAQ

### Is Shotcut free?

Yes. Shotcut is free and open source under the GPLv3 licence, and the source code is on GitHub.

### Which operating systems does Shotcut support?

Windows 10 and 11 (Intel, AMD and ARM), macOS 12 and newer, and 64-bit Linux. Older systems need older releases, listed in the requirements section.

### What is the difference between the installer and the portable zip on Windows?

The installer sets Shotcut up like a normal program. The portable zip needs no installation, so you extract it and run it, and it can run from an external drive.

### Which format does Shotcut export?

It exports to many formats and codecs through FFmpeg. The export panel offers presets, and you can create your own. Hardware encoding is available where your computer supports it.

### Do I have to import files before editing?

No. The project calls this native timeline editing: you can open files directly and place them on the timeline.

### Can Shotcut edit 4K video?

Yes. The project lists support for 4K and 8K resolutions. Preview speed depends on your computer, and proxy editing can help.

### Does Shotcut have a screen recorder?

The features page lists webcam, audio capture and screen snapshot and recording.

### Why does my Mac show wrong preview colours?

The download page says that Macs from 2013 or earlier can show a video preview colour problem after the move to Apple Metal, and recommends version 22.12.21 for them.

### Can I use Shotcut on Windows 7?

Not with the current version. The last release for Windows 7 and 8 is 22.12.21.

### Where can I find the source code?

At github.com/mltframework/shotcut. The GitHub release also includes a source archive.
