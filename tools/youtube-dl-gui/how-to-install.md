---
title: How to Install Open Video Downloader (Win, Mac, Linux)
description: Install Open Video Downloader from GitHub on Windows, macOS or Linux, pick the right file, and fix common first-run problems.
---

# How to install Open Video Downloader

Open Video Downloader (youtube-dl-gui) has an installer or package for Windows, macOS and Linux on GitHub. The project README says no command-line setup is required. This guide uses release app-v3.2.1 and follows the README; Toolbit has not tested every step on every system.

## Before you start

1. Use the download buttons on the tool page, or open the [release page](https://github.com/jely2002/youtube-dl-gui/releases/latest) of jely2002/youtube-dl-gui.
2. Pick the file for your system and processor, using the table below.
3. Download only from the official sources: the GitHub releases of the project, its website or the stores the README lists.
4. Respect the terms of the sites you use and the copyright of the content you download.

| System | File |
| --- | --- |
| Windows, Intel or AMD | Open.Video.Downloader_3.2.1_x64-setup.exe |
| Windows on ARM | Open.Video.Downloader_3.2.1_arm64-setup.exe |
| Mac, Apple silicon | Open.Video.Downloader_3.2.1_aarch64.dmg |
| Mac, Intel | Open.Video.Downloader_3.2.1_x64.dmg |
| Linux x64 | Open.Video.Downloader_3.2.1_amd64.AppImage |

Files ending in `.sig`, and `latest.json`, are for the updater. You do not need them. The README does not list minimum operating system versions.

## Install on Windows

### Option 1: GitHub setup file (recommended)

1. Download `Open.Video.Downloader_3.2.1_x64-setup.exe` (about 4.3 MiB).
2. Open the file and follow the installer.
3. If Windows shows a warning for an app it does not know, check that the file came from the project's GitHub release before you continue.
4. Start Open Video Downloader from the Start menu.

### Option 2: Portable zip

The release also has `Open.Video.Downloader_3.2.1_x64-portable.zip`. Extract it to a folder and run the program from there. Toolbit has not tested how settings are stored in the portable build.

### Option 3: WinGet or Microsoft Store

The README gives a WinGet command:

```powershell
winget install -e --id jely2002.youtube-dl-gui
```

It also lists a Microsoft Store listing, but recommends the GitHub download because Store updates arrive more slowly and automatic yt-dlp updates are not supported there.

## Install on macOS

### Option 1: GitHub disk image

1. Download `Open.Video.Downloader_3.2.1_aarch64.dmg` for Apple silicon (M-series Macs), or the `x64.dmg` for Intel.
2. Open the disk image and drag the app into Applications.
3. Open it from Applications. If macOS blocks an app from the internet, use the Open option in the security prompt after you have checked the source.

### Option 2: Homebrew

The README gives this command:

```shell
brew install --cask open-video-downloader
```

## Install on Linux

### Option 1: AppImage

1. Download `Open.Video.Downloader_3.2.1_amd64.AppImage` (about 112 MiB) for x64, or the `aarch64` file for ARM.
2. Make it executable: `chmod +x Open.Video.Downloader_3.2.1_amd64.AppImage`.
3. Run it: `./Open.Video.Downloader_3.2.1_amd64.AppImage`.

Some systems need FUSE for AppImages. Check your distribution's documentation if the file does not start.

### Option 2: Debian, Ubuntu, Fedora or RHEL packages

The release has `.deb` files for amd64 and arm64 and `.rpm` files for x86_64 and aarch64 (about 13 MiB each for x64). Install one with your package manager, for example `sudo apt install ./file.deb` on Debian or Ubuntu.

## Verify the download

Check that the file name matches the table above and that the source is `github.com/jely2002/youtube-dl-gui`. Sizes in release app-v3.2.1: Windows x64 setup 4,480,753 bytes, macOS Apple silicon dmg 7,454,313 bytes, Linux x64 AppImage 117,205,210 bytes. Do not use copies from mirror sites.

## First run

1. Open the app and paste the link of a video or playlist.
2. Let the app fetch the information, then choose resolution, frame rate and format (for example MP4 or MKV), or choose audio only.
3. Pick a download folder, and a filename preset if you want one.
4. Start the download and watch the progress in the queue.
5. Use only content you have the right to download.

For sites that need a login, the README says the app supports browser cookie files, basic authentication and video passwords.

## Updating

The README says the app and yt-dlp update automatically in the GitHub build. If you used WinGet or Homebrew, update through them, and Microsoft Store installs update through the Store.

## Uninstalling

On Windows, use Settings, Apps. On macOS, drag the app from Applications to the Bin. On Linux, delete the AppImage or remove the package. Downloaded files stay where you saved them.

## Troubleshooting

- **A download fails.** Sites change often. Make sure yt-dlp is up to date, which the GitHub build does automatically, then try again.
- **The format you want is missing.** Which formats exist depends on the site and the video.
- **The AppImage does not start.** Check the executable bit and FUSE support.
- **Windows or macOS blocks the app.** Confirm the file came from the official release, then follow the system prompt.
- **Other problems.** Search the issue tracker of the project repository, then open a new issue with your system and the steps that cause it.
