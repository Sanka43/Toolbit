---
title: "How to Install and Use balenaEtcher on Windows, macOS and Linux"
description: "Install balenaEtcher for your system and flash an OS image to a USB drive or SD card, with the correct file for Windows, macOS and Linux."
---

# How to install balenaEtcher

These steps use version 2.1.12. Download from the [official GitHub releases page](https://github.com/balena-io/etcher/releases/latest) or the Etcher website linked from the repository.

## Before you start

You need the image file you want to write (for example an `.iso` or `.img`), a USB drive or SD card, and a way to connect it. Back up anything on the drive, because flashing erases it.

## Windows

1. Download `Etcher-2.1.12.Setup.exe`.
2. Run it and follow the prompts.

A portable zip, `Etcher-win32-x64-2.1.12.zip`, is also published. The README lists Windows 10 and later on 64-bit Intel.

## macOS

1. Download `Etcher-2.1.12-arm64.dmg` for Apple Silicon or `Etcher-2.1.12-x64.dmg` for Intel.
2. Open the file and drag Etcher into Applications.
3. Open Etcher. macOS 10.13 or later is required.

## Linux

Files for 64-bit Intel:

| System | File |
| --- | --- |
| Debian or Ubuntu | `balena-etcher_2.1.12_amd64.deb` |
| Fedora or Red Hat | `balena-etcher-2.1.12-1.x86_64.rpm` |
| Any | `Etcher-linux-x64-2.1.12.zip` |

For a Debian package:

```bash
sudo apt install ./balena-etcher_2.1.12_amd64.deb
```

For an RPM, the README uses:

```bash
sudo yum localinstall balena-etcher-2.1.12-1.x86_64.rpm
```

On Arch or Manjaro, the README points to the AUR package `balena-etcher`:

```bash
yay -S balena-etcher
```

## Flash an image

1. Open Etcher and choose **Flash from file**. Select your image.
2. Choose the target drive. Check the name and size.
3. Choose **Flash** and wait for it to write and verify.

## Troubleshooting

- If your drive is not listed, unplug it, plug it in again and reopen Etcher.
- If verification fails, try another USB port or another drive.
- Help is available on the project's [GitHub issues page](https://github.com/balena-io/etcher/issues).

Back to the [Etcher overview](/etcher).
