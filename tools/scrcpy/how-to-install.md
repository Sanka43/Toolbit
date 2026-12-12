---
title: "How to Install scrcpy on Windows, macOS and Linux"
description: "Turn on USB debugging, download scrcpy for your computer, and mirror your Android phone in a few steps."
---

# How to install scrcpy

These steps use version 5.1. Download only from the [official GitHub releases page](https://github.com/Genymobile/scrcpy/releases).

## Before you start

1. Your phone needs Android 5.0 or later (Android 11 or later for audio).
2. Turn on **Developer options** (tap **Build number** seven times in Settings → About phone), then turn on **USB debugging**.
3. Connect the phone with USB and accept the debugging prompt on the phone.

## Windows

1. Download `scrcpy-win64-v5.1.zip` (or the 32-bit or ARM64 build).
2. Extract the folder anywhere.
3. Double-click `scrcpy.exe`, or open a terminal in that folder and run `scrcpy`. The `adb` it needs is included.

## macOS

1. Download `scrcpy-macos-aarch64-v5.1.tar.gz` for Apple silicon, or the `x86_64` file for Intel Macs.
2. Extract it and run `./scrcpy` from a terminal in that folder.

## Linux

1. Download `scrcpy-linux-x86_64-v5.1.tar.gz`.
2. Extract it and run `./scrcpy` from a terminal in that folder.

Many distributions also package scrcpy, but those packages may lag behind the latest release.

## Troubleshooting

- **Device not listed:** check the USB debugging prompt on the phone and try another cable.
- **Mouse and keyboard do nothing (often Xiaomi):** turn on **USB debugging (Security settings)** and reboot the phone.
- **More options:** the project documents connection, recording, audio and camera options in the [repository docs](https://github.com/Genymobile/scrcpy/tree/master/doc).
