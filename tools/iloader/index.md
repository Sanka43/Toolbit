---
title: "iloader: Free Sideloading Tool for SideStore and IPA Apps"
description: "Download iloader, a free open-source desktop app for Windows, macOS and Linux that installs SideStore and other IPA apps on your iPhone or iPad."
---

# iloader

iloader is a free desktop program for sideloading on iPhone and iPad. Sideloading means installing an app on your device from a file you hold yourself, instead of from the App Store. You connect your device to a computer, sign in with an Apple ID, and iloader does the installing for you. It is built and maintained by [nab138](https://github.com/nab138/iloader) and released under the MIT licence for its source code. This page describes version 2.4.4. Toolbit is not affiliated with or endorsed by the iloader project; the iloader name and logo belong to its developers and are not covered by the MIT licence. The official source is the [iloader GitHub repository](https://github.com/nab138/iloader).

## What iloader does

- **Installs SideStore.** iloader can set up SideStore, or LiveContainer together with SideStore, import the certificate and place the pairing files where those apps expect them.
- **Installs any IPA.** If you have an app as an `.ipa` file, you can pick it and install it on your connected device.
- **Manages pairing files.** It can put pairing files into apps such as StikDebug, SideStore and Protokolle.
- **Shows certificates and app IDs.** You can view the development certificates and app IDs tied to your account, and revoke them.
- **Suggests fixes for errors.** When an install fails, the app offers hints for common problems and has a log viewer for the rest.
- **Works over USB or wirelessly,** according to the project's website, and is translated into 28 languages.

## Who it is for

iloader suits people who want to run apps outside the App Store and would rather click through a guided window than assemble the signing steps by hand. It is mainly a companion for SideStore: the project describes it as a way to install SideStore and import your pairing file with little effort.

## Downloads and platforms

The official builds for version 2.4.4 are on GitHub releases.

| Platform | Files |
| --- | --- |
| Windows (x64) | `.msi` installer, `.exe` installer |
| macOS (universal) | `.dmg`, plus an app bundle as `.tar.gz` |
| Linux x86_64 | `.deb`, `.rpm`, AppImage |
| Linux ARM | `.deb` (arm64), `.rpm`, AppImage (aarch64) |

Windows needs iTunes installed, and Linux needs usbmuxd, which many distributions already include. macOS needs nothing extra. The [installation guide](/iloader/how-to-install) walks through each platform.

## Download only from official sources

The developer states that the GitHub repository and [iloader.app](https://iloader.app) are the only official places to get iloader. Community-maintained packages exist for Homebrew, the Arch User Repository and Fedora COPR, but they are unofficial. The project also says it will always be free and never sells apps or certificates, so any site charging for iloader is not the real one.

## Frequently asked questions

### Is iloader free?

Yes. The project says it is free and always will be, and its source code is under the MIT licence. The name and branding are covered by separate terms.

### Do I need a computer?

Yes. iloader runs on Windows, macOS or Linux, and your iPhone or iPad connects to that computer.

### Does it work on Android?

No. It installs apps on Apple devices only.

### Do I have to sign in with my Apple ID?

Yes, the workflow starts by signing into your Apple ID. Read the project's disclaimer first: the developers say iloader is designed to be safe but they are not responsible for damage to devices, data or Apple accounts.

### What if login fails?

Update to the latest version first. The 2.4.3 release notes suggest choosing "Reset Anisette State" before logging in. Our [guide to installing SideStore with iloader](/blog/iloader-guide) covers the common error codes, and you can also [fix the SideStore pairing file error](/blog/fix-sidestore-pairing-file-errors) with idevice_pair. For other errors, use "View Logs" in the app. If the log is empty, raise the log level to Debug. You can also ask on the idevice Discord server or open an issue on GitHub.

### Is there a newer version coming?

The website describes iloader-next, a rewrite in beta testing with a web version, which is not the version covered here.
