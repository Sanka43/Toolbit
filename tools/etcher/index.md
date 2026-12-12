---
title: "balenaEtcher: Free USB and SD Card Image Flasher"
description: "Download balenaEtcher, a free open-source tool for Windows, macOS and Linux that writes OS images to USB drives and SD cards and checks the result."
---

# balenaEtcher

balenaEtcher, usually called Etcher, is an OS image flasher. You pick an image file, pick a USB drive or SD card, and it writes the image and verifies it. It is built by [balena](https://github.com/balena-io/etcher) and released under the Apache-2.0 licence. This page describes version 2.1.12. Toolbit is not affiliated with or endorsed by balena or the Etcher project. The official source is the [Etcher GitHub repository](https://github.com/balena-io/etcher).

## What Etcher does

- **Flashes images to USB drives and SD cards.** Typical uses are installer media for an operating system or a card for a single-board computer.
- **Guards your other drives.** The README says it protects you from accidentally writing to your hard drives.
- **Verifies the write.** It checks that every byte was written correctly.
- **Flashes Raspberry Pi devices directly,** for models that support USB device boot mode.

Flashing replaces everything on the target drive. Check which drive is selected before you start.

## Who it is for

Etcher suits anyone who needs a bootable USB stick or a prepared SD card and wants a simple window instead of command-line tools.

## Downloads and platforms

The official builds for version 2.1.12 are on GitHub releases.

| Platform | Files |
| --- | --- |
| Windows (x64) | `Etcher-2.1.12.Setup.exe`, `Etcher-win32-x64-2.1.12.zip` |
| macOS | `Etcher-2.1.12-x64.dmg` (Intel), `Etcher-2.1.12-arm64.dmg` (Apple Silicon) |
| Linux (x64) | `balena-etcher_2.1.12_amd64.deb`, `balena-etcher-2.1.12-1.x86_64.rpm`, `Etcher-linux-x64-2.1.12.zip` |

The README lists support for Windows 10 and later on 64-bit Intel, macOS 10.13 High Sierra and later on Intel and Apple Silicon, and most Linux distributions on 64-bit Intel. The [installation guide](/etcher/how-to-install) has the steps.

## Frequently asked questions

### Is Etcher free?

Yes. It is open source under the Apache-2.0 licence.

### Will it erase my drive?

Yes, the target drive is overwritten with the image. Pick the drive carefully and back up anything you need first.

### Does it work on Linux?

Yes, on 64-bit Intel systems. The release has `.deb`, `.rpm` and zip builds, and the README says Arch and Manjaro users can install `balena-etcher` from the Arch User Repository.

### Can it make a drive that holds several images?

No. Etcher writes one image to one drive. Ventoy is a different tool built for keeping several images on one drive.
