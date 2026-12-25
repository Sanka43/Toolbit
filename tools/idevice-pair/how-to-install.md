---
title: "How to Install and Use idevice_pair"
description: "Install idevice_pair on Windows, macOS or Linux, connect your iPhone and create a pairing file for SideStore or StikDebug."
---

# How to install idevice_pair

These steps use version 1.2.0 from the [official GitHub releases page](https://github.com/jkcoxson/idevice_pair/releases).

## Before you start

You need an iPhone or iPad with a passcode set, a USB cable and a computer with usbmuxd available (see your platform below).

## Windows

1. Install iTunes from Apple.
2. Download `idevice_pair--windows-x86_64.exe` and run it.

## macOS

1. Download `idevice_pair--macos-universal.dmg`.
2. Open it and drag `idevice_pair` to Applications.

## Linux

1. Install usbmuxd, for example `sudo apt install -y usbmuxd`.
2. Download the AppImage for your machine (`x86_64` or `aarch64`).
3. Make it executable with `chmod +x`, then run it.

## Creating a pairing file

1. Connect the device and tap **Trust** if asked.
2. Pick it from the device dropdown.
3. Choose **Lockdown** or **Remote pairing**, then click **Load** or **Create**. Remote pairing needs iOS 17.4 or later.
4. Keep the device unlocked on the home screen while it pairs.
5. Click **Save to file…**, or click an app's name to write the file straight into that app.

For which type SideStore needs and how to import it, see the [SideStore pairing file guide](/blog/fix-sidestore-pairing-file-errors).
