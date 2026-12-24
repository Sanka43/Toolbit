---
title: How to Install LosslessCut on Windows, Mac and Linux
description: Install LosslessCut from GitHub on Windows (7z), macOS (dmg) or Linux (AppImage), pick the right file, and fix the usual first-run problems.
---

# How to install LosslessCut

LosslessCut has no installer on GitHub. You download one file for your system, then extract or open it and run the app. This guide covers Windows, macOS and Linux, using release v3.70.2, and tells you which of the many release files to ignore.

## Before you start

1. Open the [LosslessCut release page](https://github.com/mifi/lossless-cut/releases/latest) or use the download button on the tool page.
2. Pick the file for your system and processor. If you are unsure of your processor type, see the table below.
3. Download only from the official sources: the GitHub releases of mifi/lossless-cut, the project website losslesscut.app, or the official app stores.

| System | File |
| --- | --- |
| Windows, Intel or AMD | LosslessCut-win-x64.7z |
| Windows on ARM | LosslessCut-win-arm64.7z |
| macOS, Apple silicon (M1 and newer) | LosslessCut-mac-arm64.dmg |
| macOS, Intel | LosslessCut-mac-x64.dmg |
| Linux, x64 | LosslessCut-linux-x86_64.AppImage or LosslessCut-linux-x64.tar.bz2 |
| Linux, arm64 | LosslessCut-linux-arm64.tar.bz2 |

Do not download the files whose names contain DONT-USE-THIS-FILE. These are APPX and PKG builds, and the project README says they do not work from GitHub. Files ending in .blockmap or .yml are for the updater, not for you.

Supported systems, per the project's requirements page for the current version: Windows 10 and 11, macOS 13 or newer, and Linux on x64 or arm64.

## Install on Windows

### Option 1: GitHub download (free)

1. Download `LosslessCut-win-x64.7z`. The file is about 150 MB.
2. A 7z file needs a tool such as 7-Zip. Install 7-Zip if you do not have it, then right-click the archive and choose to extract it.
3. Move the extracted folder somewhere permanent, such as `C:\Tools\LosslessCut`. The app is not an installer, so it stays where you put it.
4. Open the folder and run `LosslessCut.exe`.
5. Optional: right-click the executable and choose to pin it to the Start menu or taskbar, or create a shortcut on your desktop.

The Windows build on GitHub is not code signed. Windows SmartScreen or your antivirus can warn about an unknown publisher. If you downloaded the file from the official releases page, you can choose to run it anyway. If you want a signed build, use the Microsoft Store.

### Option 2: Microsoft Store

The project lists a Microsoft Store version. It costs a small amount, which supports the developer, it updates automatically, and it is signed. It is usually a few versions behind GitHub.

### Keep settings next to the program (optional)

By default the settings live in `%APPDATA%\LosslessCut`. To keep them beside the executable, create a file named `config.json` containing only `{}` in the same folder as `LosslessCut.exe`. The app then reads and stores its settings there.

## Install on macOS

### Option 1: GitHub download (free)

1. Download `LosslessCut-mac-arm64.dmg` for an Apple silicon Mac, or `LosslessCut-mac-x64.dmg` for an Intel Mac. To check your chip, open the Apple menu and choose About This Mac.
2. Double-click the dmg file to mount it.
3. Drag the LosslessCut app into the Applications folder.
4. Eject the disk image, then open LosslessCut from Applications.
5. If macOS says it cannot verify the app, open System Settings, go to Privacy and Security, and allow the app to open there. Only do this for a file you got from the official source.

Your settings are stored in `~/Library/Application Support/LosslessCut`.

### Option 2: Mac App Store

The Mac App Store version costs a small fee and updates automatically. Mac App Store apps are sandboxed, so the app asks you to choose an output folder, and the project notes that Apple does not allow store apps to open VOB files.

## Install on Linux

### Option 1: AppImage

1. Download `LosslessCut-linux-x86_64.AppImage`.
2. Make it executable. In a terminal, run `chmod +x LosslessCut-linux-x86_64.AppImage`, or tick the executable option in your file manager's file properties.
3. Run it by double-clicking it or with `./LosslessCut-linux-x86_64.AppImage`.

Some distributions need FUSE for AppImages. If the file does not start, check your distribution's AppImage documentation.

### Option 2: tar.bz2 archive

1. Download `LosslessCut-linux-x64.tar.bz2` (or the arm64 file for ARM computers).
2. Extract it with `tar xjf LosslessCut-linux-x64.tar.bz2` or with your archive manager.
3. Open the extracted folder and run the `losslesscut` program inside it.

### Option 3: Snap Store

The project lists the Snap Store as an official source. If you use snap, search for LosslessCut there. A Flathub package also exists, but the author says it is unofficial and does not maintain it.

Settings are kept in `$XDG_CONFIG_HOME/LosslessCut`, or `~/.config/LosslessCut` if that variable is not set.

## First run: cut your first file

1. Start LosslessCut and drag a video onto the window, or press Ctrl+O (Cmd+O on macOS).
2. Press Space to play and pause. Use the arrow keys to step through the video.
3. Press `I` to set the start of a segment and `O` to set its end.
4. Press `+` to add another segment, or `B` to split at the current position.
5. Press `E` for export. The overview shows the output settings. Press Export again to start.
6. Find the new file in the same folder as the original. The file name contains the cut times. Your original is untouched.

If the output starts a little before your start point, that is a keyframe limit of lossless cutting. See the project's troubleshooting page for keyframe and smart cut options.

## Updating

The GitHub version checks for a new version when it starts and shows a "New version!" entry in the menu. You can turn the check off in the settings. To update manually, download the new release and replace the old folder or app. Your settings stay in the application data folder.

## Uninstalling

There is no uninstaller for the GitHub version. Delete the extracted folder (Windows and Linux) or drag the app from Applications to the trash (macOS). To remove the settings and cache as well, delete the LosslessCut folder in the application data location listed above for your system.

## Troubleshooting

- **The file will not open on Windows.** Make sure you extracted the whole 7z archive before running the program. Running it from inside the archive viewer does not work.
- **A warning appears when I start it.** The Windows GitHub build is not code signed. Check that you downloaded it from the official releases page.
- **The AppImage does nothing.** Make sure the file is executable and that your system supports AppImages.
- **I cannot play a file in the preview.** The project says preview issues do not always affect the export. Some formats play through FFmpeg-assisted playback, and the export still uses the original data.
- **The merged file is broken.** Files to be merged must have identical codec parameters.
- **The output is in the wrong place.** Use the working directory button to choose where files are saved.

For anything else, check the official documentation in the project repository or open an issue there.
