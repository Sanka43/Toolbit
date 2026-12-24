---
title: LosslessCut: Free Lossless Video Cutter and Trimmer
description: LosslessCut is a free, open-source FFmpeg GUI that cuts, trims and merges video and audio without re-encoding. Download for Windows, macOS and Linux.
---

# LosslessCut

LosslessCut is a free, open-source video and audio cutter for Windows, macOS and Linux. It cuts, trims and merges media files without re-encoding them, so an export takes seconds and the picture and sound keep exactly the quality of the original. The latest release listed here is v3.70.2, published under the GPL-2.0 licence by the developer Mikael Finstad (mifi) on GitHub.

The project describes itself as the ultimate cross platform FFmpeg GUI for extremely fast and lossless operations on video, audio, subtitle and other related media files. The app is fuelled by FFmpeg, and most operations are an almost direct data copy rather than a decode and encode cycle. That is the whole idea: if you only need to remove an intro, split a long recording, or pull one clip out of a file, you do not need a full video editor and you do not need to wait for a render.

## What LosslessCut does

Most video tools treat every change as an edit that must be rendered again. LosslessCut works on the compressed data inside the file. When you mark a start and an end point and export, the program asks FFmpeg to copy the chosen part of the streams into a new file. Nothing is decoded and re-compressed, which is why it is fast and why there is no generation loss.

Typical jobs people use it for:

- Cutting unwanted parts out of a screen recording, a camera clip or a downloaded video.
- Splitting a long recording into several files at the points you choose.
- Joining several clips that share the same codec settings into one file.
- Changing the container, for example from MKV to MP4, without touching the video.
- Removing a commentary audio track or a subtitle stream, or adding one.
- Taking JPEG or PNG snapshots of single frames.

## Features in detail

The list below comes from the project's README and documentation. Anything the app does not claim is not listed here.

### Lossless cut and trim

Cut video and audio files without re-encoding. You set in and out points on a timeline, add as many segments as you like, and export them either as separate files or as one merged file. The original file is never changed: LosslessCut writes a new file next to it, with the cut times in the name.

### Lossless merge

Cut segments can be merged into one output, and whole files can be joined too. Merging only works well when the files have identical codec parameters, so clips from the same camera or the same recording session are the usual case. Files with different settings need a re-encoding tool.

### Track editing and remuxing

You can add, remove, replace or extract tracks, such as audio and subtitles, and change the output format (remux) from the format list in the export options. Matroska can hold nearly every kind of stream, so it is a safe choice when another container refuses your tracks.

### Segments, markers, tags and chapters

Segments can carry labels and tags. The app imports and exports chapters, CSV, EDL and other formats, which helps if you plan cuts in a text file or another tool. You can also create chapters and edit metadata and rotation of a file.

### Scene, black and silence detection

LosslessCut can detect scene changes, black frames and silent parts and turn them into segments. This is handy for splitting a long recording into parts or for finding the quiet gaps in a lecture.

### Wide format support

The preview uses a Chromium HTML5 player. MP4, MOV, WebM, Matroska, OGG and WAV play natively, as do the common audio formats FLAC, MP3, Opus, PCM, Vorbis and AAC, and video in H.264, AV1, Theora, VP8, VP9 and H.265 (H.265 needs a hardware decoder). For other formats the app uses FFmpeg-assisted playback for the preview, and the export still comes from the original data, so it stays lossless.

### Snapshots, shortcuts, CLI and HTTP API

You can export single frames as JPEG or PNG. Almost every action has a keyboard shortcut, and Shift plus the question mark key shows them. For automation there is a command-line interface and an HTTP API. The documentation says both are basic and not designed for advanced batch processing.

## Requirements

According to the project's requirements page, the current version supports Windows 10 and 11 (x64), macOS 13 or newer (Intel and Apple silicon) and Linux (x64 and arm64). That page describes the newest code on the master branch. The release offered here is v3.70.2, and the page notes that older versions supported more systems before support was dropped, so check the requirements page in the repository if you run an older operating system. The app is based on Electron and bundles FFmpeg, so you do not install FFmpeg yourself.

## Which download to pick

The GitHub release has many files. Pick one by system:

| System | File to use |
| --- | --- |
| Windows (Intel or AMD) | LosslessCut-win-x64.7z |
| Windows on ARM | LosslessCut-win-arm64.7z |
| macOS, Apple silicon | LosslessCut-mac-arm64.dmg |
| macOS, Intel | LosslessCut-mac-x64.dmg |
| Linux, x64 | LosslessCut-linux-x86_64.AppImage or LosslessCut-linux-x64.tar.bz2 |
| Linux, arm64 | LosslessCut-linux-arm64.tar.bz2 |

Ignore the files whose names end in DONT-USE-THIS-FILE (the APPX and PKG builds). The README states that the APPX and PKG files do not work as downloads from GitHub. The same release also holds blockmap, YAML and licence files, which are used by the updater and are not installers.

The GitHub builds have no installer. On Windows you extract the 7z archive and run the executable, on macOS you open the disk image and drag the app to Applications, and on Linux you run the AppImage or unpack the archive. The [step-by-step install guide](/lossless-cut/how-to-install) covers each system.

## Official sources and app stores

The project lists its official download places: the GitHub releases, the website at losslesscut.app, the Mac App Store, the Microsoft Store and the Snap Store. The store versions cost a little money, which supports the developer, and they update automatically. The Windows store version is signed. The README says store versions are usually a few versions behind GitHub. The GitHub downloads are always free. An unofficial Flathub package exists, but the author does not maintain it, so treat it as a third-party build.

On Apple platforms there is one limit worth knowing: the project says Apple does not allow store apps to open VOB files, and Mac App Store apps are sandboxed, so the app asks you for an output folder.

## How LosslessCut compares with other tools

The FAQ compares LosslessCut with editors such as DaVinci Resolve, Premiere, Shotcut and HandBrake. Those re-encode video, which is slow and loses some quality, but they can apply effects and transitions and can shrink files. LosslessCut cuts without re-encoding, so it is faster and exact in quality, but it cannot add effects, titles or transitions.

It is also not a non-linear editor. It works on one file at a time, with one timeline. If your project needs several files layered together, a real editor is the better tool. If you only need to trim, split, merge or repackage files, LosslessCut is usually quicker.

## Limits to know before you start

- **Cuts start at keyframes.** Lossless cutting can only begin at a keyframe. If your cut point is not on one, the export starts from the keyframe before it, so the clip may begin a few seconds early. The documentation covers the keyframe cut mode and offers a smart cut option, with the note that results depend on the file and need some trial and error.
- **Merging needs matching files.** Files to be merged must have identical codec parameters, or the result can be broken.
- **The input file is never overwritten.** The app writes a new file. If you want the same name, export to a different folder.
- **GitHub builds are a public beta.** The FAQ says the GitHub versions are newer than store versions and may contain bugs.
- **The Windows GitHub build is not code signed.** Windows or your antivirus may show a warning for it. Download only from the official sources listed above.
- **Not portable by default.** Settings, logs and cache are kept in the user's application data folder. On Windows a file named config.json containing only `{}` placed next to LosslessCut.exe makes the app keep its settings there.

## Privacy

The FAQ states that LosslessCut has no ads and no tracking, and links a privacy policy on the project website. The GitHub version checks for a new version when it starts and shows a "New version!" entry in the menu. You can turn this check off in the settings.

## Screenshot and credits

The screenshot on this page is from the project's own README and is shown under its licence. The application icon was made by Dimi Kazak from flaticon.com and is licensed under CC BY 3.0. The project is maintained by one developer and accepts donations on its website.

## FAQ

### Is LosslessCut free?

Yes. The source code is open under the GPL-2.0 licence and the GitHub downloads are free. The Mac App Store and Microsoft Store versions cost a small fee, which supports the developer.

### Does LosslessCut reduce video quality?

No, as long as you stay in lossless mode. The cut copies the stream data into a new file without decoding and re-encoding it. Quality only changes if you use a feature that re-encodes.

### Why does my cut start a few seconds early?

Lossless cutting must start at a keyframe. If the point you chose is between keyframes, the export begins at the keyframe before it. Move your start point to a keyframe, or read the troubleshooting page of the project for the keyframe and smart cut options.

### Can LosslessCut merge videos?

Yes, if the files have identical codec parameters, such as clips from the same camera. Files with different settings cannot be merged losslessly.

### Which formats does it open?

It plays MP4, MOV, WebM, Matroska, OGG and WAV natively and many other formats through FFmpeg-assisted playback. If FFmpeg can read the file, the app can usually cut it, even when your normal player cannot play it.

### Does it work on Windows 7 or 8?

The README says Windows 7, 8 and 8.1 are no longer supported after version 3.50.0. Use Windows 10 or 11 for current releases.

### Is there an installer for Windows?

The GitHub release has no installer. You extract the 7z archive with 7-Zip and run the executable. The Microsoft Store version installs like a normal app.

### Can I overwrite the original file?

No. The app never changes the input file. Export a new file, and delete the original yourself if you no longer need it.

### Does it have a command line?

Yes, there is a basic CLI and an HTTP API. The documentation says they are not meant for advanced batch work.

### Why does Windows or my antivirus warn about it?

The Windows version on GitHub is not code signed, so Windows can show an unknown publisher warning. Check that you downloaded it from the official releases page of the mifi/lossless-cut repository.
