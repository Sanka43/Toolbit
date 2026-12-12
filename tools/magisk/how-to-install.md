---
title: "How to Install Magisk on Android"
description: "Overview of installing Magisk: unlock the bootloader, patch your boot image with the Magisk app and flash it. Links to the official instructions."
---

# How to install Magisk

These steps give an overview for version 31.1. Exact steps depend on your device, so follow the [official installation instructions](https://topjohnwu.github.io/Magisk/install.html) alongside this page. Download the app only from the [official GitHub releases page](https://github.com/topjohnwu/Magisk/releases).

## Before you start

- An Android device above Android 7.0 with an **unlocked bootloader**. Unlocking usually erases the phone, so back it up.
- A computer with Android platform tools (`adb` and `fastboot`).
- The stock firmware for your exact device and build, so you can get its boot image.

## Android

1. Download `Magisk-v31.1.apk` and install it on the phone (allow installing from unknown sources when asked).
2. Copy the stock boot image (or `init_boot` on newer devices, as the official guide explains) from your firmware to the phone.
3. In the Magisk app, tap **Install → Select and Patch a File**, and pick that image. Magisk saves a patched copy in your Downloads folder.
4. Copy the patched image to your computer and flash it with `fastboot`, using the partition the official guide names for your device.
5. Reboot and open the Magisk app to confirm it is installed.

## Troubleshooting

- **Phone will not boot:** flash the original stock image back with `fastboot`.
- **Reporting a bug:** install the debug build from the release and include the logs the developer asks for in the README.
