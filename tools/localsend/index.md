---
title: "LocalSend: Free Offline File Sharing Between Devices"
description: "Download LocalSend, a free open-source app that sends files and messages between nearby Windows, macOS, Linux, Android and iOS devices over your local network."
---

# LocalSend

LocalSend is a free, open-source app for sharing files and messages with nearby devices over your local network. It needs no internet connection and no account. It is developed by the [LocalSend project](https://github.com/localsend/localsend). This page describes version 1.19.0. Toolbit is not affiliated with or endorsed by the LocalSend project. The official source is the [LocalSend GitHub repository](https://github.com/localsend/localsend), and the official site is [localsend.org](https://localsend.org).

## What LocalSend does

- **Sends files and messages locally.** Devices on the same network find each other and transfer directly, with no third-party server.
- **Encrypts transfers.** The README says devices communicate through a REST API with HTTPS encryption.
- **Works across platforms.** Windows, macOS, Linux, Android and iOS are supported.
- **Has a command-line interface.** The release includes CLI builds.

## Who it is for

LocalSend suits anyone who moves files between a phone, laptop and desktop at home or in an office and wants to skip cables, cloud uploads and chat apps.

## Downloads and platforms

The official builds for version 1.19.0 are on GitHub releases.

| Platform | Files |
| --- | --- |
| Windows | `LocalSend-1.19.0-windows-x86-64.exe` installer, portable zip, ARM64 zip |
| macOS | `LocalSend-1.19.0.dmg` |
| Linux | AppImage, `.deb`, `.rpm`, `.tar.gz` |
| Android | `.apk` for arm64-v8a, armeabi-v7a and x86_64 |

The README also lists the Microsoft Store route, Winget, Scoop, Chocolatey, the Mac App Store, Homebrew, Flathub, Snap, F-Droid, Google Play and the iOS App Store. It says to prefer a store or package manager when you can, because the app has no auto-update. Minimum versions per the README: Windows 10, macOS 11, Android 7.0, iOS 13. The [installation guide](/localsend/how-to-install) has details. If devices do not see each other, read [LocalSend not finding devices: fixes](/blog/localsend-not-finding-devices-fix).

## Frequently asked questions

### Is LocalSend free?

Yes. It is free and open source.

### Does it need the internet?

No. Devices only need to be on the same local network.

### Why can't my devices see each other?

The README's troubleshooting list covers the usual causes: AP isolation on the router (common on guest networks), a Windows network set to "public", a VPN blocking local traffic, or the Local Network permission being off on macOS and iOS. It also suggests sending by typing the receiver's IP address.

### Is it safe to use on public Wi-Fi?

Transfers are encrypted, according to the README. Public networks often have AP isolation turned on, which blocks device discovery.
