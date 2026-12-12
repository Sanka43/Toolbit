---
title: "Magisk: Open-Source Root and Modules for Android"
description: "Download the Magisk app from its official GitHub release. Magisk gives systemless root, modules, Zygisk and boot image patching on Android 7.0 and later."
---

# Magisk

Magisk is a suite of open-source software for customising Android, used mainly to root a phone while leaving the system partition untouched. You install it by patching your device's boot image with the Magisk app. It is developed by [topjohnwu](https://github.com/topjohnwu/Magisk) under the GPL-3.0 licence. Toolbit is not affiliated with or endorsed by Magisk. The developer states that [GitHub](https://github.com/topjohnwu/Magisk/releases) is the only official source for Magisk downloads.

## What Magisk does

- **MagiskSU** gives root access to the apps you allow.
- **Magisk Modules** change read-only partitions by installing modules, without editing the system itself.
- **MagiskBoot** unpacks and repacks Android boot images.
- **Zygisk** runs code inside every Android app's process, for modules that need it.

## Who it is for

Experienced users with an unlocked bootloader who want root or modules. Unlocking the bootloader usually wipes the phone, and a wrong boot image can stop it from starting, so back up first.

## Downloads and platforms

Version 31.1 on GitHub releases provides `Magisk-v31.1.apk`, the Magisk app used to patch and manage everything. The release also has an `app-debug.apk`, a debug build the developer asks for when reporting bugs. Magisk supports devices above Android 7.0. See the [installation guide](/magisk/how-to-install).

## Frequently asked questions

### Is Magisk free?

Yes. Magisk and all its submodules are free software under the GPL-3.0 licence.

### Does it work on every phone?

It needs an unlockable bootloader and Android above 7.0. Steps vary by device, so read the official installation instructions for yours.

### Will rooting void my warranty or wipe my data?

Unlocking the bootloader, which rooting requires, wipes the device on most phones and may affect warranty depending on the maker. Back up first.

### Which build should I report bugs with?

The developer only accepts bug reports from debug builds.
