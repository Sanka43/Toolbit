---
title: "Impactor: Free iOS Sideloading App for Windows, macOS and Linux"
description: "Download Impactor, a free open-source desktop app that signs and sideloads IPA apps, SideStore and LiveContainer onto iPhone and iPad. The project is archived."
---

# Impactor

> **Archived project.** The Impactor repository was archived by its owner on GitHub, so it is read-only and no longer receives updates. The last release, version 2.7.3, is still available to download.

Impactor is a free desktop program that installs apps on an iPhone or iPad from `.ipa` files, using your own Apple ID to sign them. It was formerly known as PlumeImpactor and was made by [CLARATION](https://github.com/claration/impactor). The source code is under the MIT licence. Toolbit is not affiliated with or endorsed by the Impactor project. The official source is the [Impactor GitHub repository](https://github.com/claration/impactor).

## What Impactor does

- **Signs and sideloads apps** on iOS 9.0 and later, and on Mac, with your Apple ID.
- **Installs SideStore and LiveContainer** properly, and generates a P12 certificate for SideStore or AltStore to use.
- **Places pairing files** for apps such as SideStore, StikDebug, Feather, Antrag and Protokolle, from its Utilities page.
- **Supports tweaks** for advanced users: injecting `.deb` and `.dylib` files through ElleKit, and adding `.framework`, `.bundle` and `.appex` directories.
- **Handles entitlements**, including requesting the increased memory limit that emulators such as MelonX or UTM need.
- **Disables App Store updates** for sideloaded apps automatically.

## How it works

Impactor does what Xcode would do. It uses your Apple account to register your device, create a development certificate and a provisioning profile, then signs the app and installs it. With a free Apple account, sideloaded apps last 7 days and you can register only a limited number of apps.

## Downloads and platforms

Version 2.7.3 on GitHub releases has these builds:

| Platform | Files |
| --- | --- |
| Windows (x64, ARM64, x86) | setup `.exe` and portable `.exe` |
| macOS (universal) | `.dmg` |
| Linux (x86_64, aarch64) | AppImage |

The release also includes `plumesign`, a command-line signing tool, for each platform. Windows needs iTunes installed for Apple device drivers, and Linux needs usbmuxd. The [installation guide](/impactor/how-to-install) covers each platform.

## Frequently asked questions

### Is Impactor still maintained?

No. The repository is archived, which means its owner has stopped updating it. The last release still downloads, but new iOS versions may break it and bugs will not be fixed.

### Is Impactor free?

Yes. It is open source under the MIT licence. Some bundled components have their own licences.

### How long do sideloaded apps last?

With a free Apple account, apps expire after 7 days and must be signed again. Certificates Impactor creates last 365 days.

### Does it need a computer?

Yes. Impactor runs on Windows, macOS or Linux, with your iPhone or iPad connected to it.
