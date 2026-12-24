---
title: How to Install Shotcut on Windows, Mac and Linux
description: Install Shotcut on Windows (installer or portable zip), macOS (dmg) or Linux (AppImage or tar), with system requirements and fixes for common problems.
---

# How to install Shotcut

Shotcut is a free, open-source video editor. This guide shows how to install release v26.11.15 on Windows, macOS and Linux, which file to choose and what to do if something does not start.

## Before you start

1. Open the [Shotcut release page](https://github.com/mltframework/shotcut/releases/latest) or use the download button on the tool page.
2. Check that your system is supported:
   - Windows 10 or 11, minimum build 1809 (October 2018 Update), on Intel, AMD or ARM.
   - macOS 12 or newer, 64-bit.
   - A 64-bit Linux distribution such as Ubuntu 22.04+, Debian 12+, Fedora 36+ or Linux Mint 21+.
3. Choose one file from the table. The files are large, roughly 120 to 220 MB each, so make sure you have free disk space.

| System | File |
| --- | --- |
| Windows, Intel or AMD | shotcut-win64-26.11.15.exe (installer) or shotcut-win64-26.11.15.zip (portable) |
| Windows on ARM | shotcut-win_ARM-26.11.15.exe or shotcut-win_ARM-26.11.15.zip |
| macOS | shotcut-macos-26.11.15.dmg |
| Linux | shotcut-linux-x86_64-26.11.15.AppImage or shotcut-linux-x86_64-26.11.15.txz |

Ignore the files named `shotcut-src` (source code), `shotcut-macos-unsigned` (for people who want to rebuild the app) and the md5 and sha256 files. The checksum files let you check that your download is complete.

For older systems, the project keeps older releases: 22.12.21 is the last for Windows 7 and 8, 24.11.17 the last for macOS 11, and 24.01.31 the last for macOS 10.14 and 10.15.

## Install on Windows

### Option 1: installer (recommended)

1. Download `shotcut-win64-26.11.15.exe`. On a Windows on ARM computer, download the `win_ARM` installer instead.
2. Double-click the file and follow the setup steps.
3. Start Shotcut from the Start menu.

### Option 2: portable zip

1. Download `shotcut-win64-26.11.15.zip`.
2. Right-click the zip and choose Extract All, then move the folder where you want it, for example to an external drive.
3. Open the folder and run the Shotcut program inside it.

The portable version needs no installation and can run from an external drive. Updates are manual: download the new zip and replace the folder.

Windows SmartScreen may warn about a downloaded program. Only continue if the file came from the official release page.

## Install on macOS

1. Download `shotcut-macos-26.11.15.dmg`. It is a universal build for macOS 12 and newer.
2. Double-click the dmg to mount it.
3. Drag Shotcut into the Applications folder.
4. Eject the disk image and open Shotcut from Applications. If macOS says it cannot verify the app, open System Settings, go to Privacy and Security and allow it there. Do this only for a file from the official source.

If you have a Mac from 2013 or earlier and the preview shows wrong colours, the project's download page recommends version 22.12.21.

## Install on Linux

### Option 1: AppImage

1. Download `shotcut-linux-x86_64-26.11.15.AppImage`.
2. Make it executable: `chmod +x shotcut-linux-x86_64-26.11.15.AppImage`, or tick the executable option in your file manager.
3. Run it by double-clicking or with `./shotcut-linux-x86_64-26.11.15.AppImage`.

### Option 2: portable tar archive

1. Download `shotcut-linux-x86_64-26.11.15.txz`.
2. Extract it: `tar xf shotcut-linux-x86_64-26.11.15.txz`.
3. Open the extracted Shotcut folder and start the `shotcut` shell script, either by double-clicking it in your file manager or from a terminal. The download page warns you not to run `bin/shotcut` directly.
4. You may need to install JACK and a few other packages from your distribution. The project's download page links a list of required packages for specific distributions.

The folder can be copied or moved anywhere.

### Option 3: Snap

On a system with snap, the project documents this command: `snap install shotcut --classic`. This snap is based on the portable tar and has the same run-time requirements.

## First run: your first project

1. Start Shotcut and choose Open File, or drag a video into the window. The file appears in the Source player.
2. Set in and out points to trim the clip, then add it to the timeline.
3. Open the Filters panel to add effects, or add more tracks for titles and overlays.
4. When you are happy, choose Export, pick a preset and start the export. The export runs as a job, and you can follow it in the Jobs panel.

Shotcut projects are saved as MLT XML files, so you can reopen them later.

## Updating

The project's download page mentions that some distribution channels provide automatic updates. For the GitHub files, download the new release and install it over the old one (Windows installer, macOS), or replace the old AppImage, folder or portable zip.

## Uninstalling

- **Windows installer:** use Settings, then Apps, and remove Shotcut.
- **Windows portable zip, Linux AppImage or tar:** delete the file or folder.
- **macOS:** drag Shotcut from Applications to the trash.

Your project files are separate from the program, so uninstalling does not delete them.

## Troubleshooting

- **Nothing happens on Linux.** Make sure the AppImage is executable, or start the `shotcut` script instead of `bin/shotcut`, and install JACK if the log mentions it.
- **The Mac preview has wrong colours.** This can affect Macs from 2013 or earlier. Use version 22.12.21.
- **Windows says the system is too old.** The current version needs Windows 10 build 1809 or newer. Use 22.12.21 for Windows 7 or 8.
- **Playback is choppy.** Turn on preview scaling or proxy editing from the project's settings, or lower the preview resolution.
- **Export is slow.** Export re-encodes the video. Hardware encoding can help if your computer supports it.

For anything else, use the official documentation, the project forum on shotcut.org or the issue tracker in the GitHub repository.
