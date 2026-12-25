---
title: "scrcpy: Mirror and Control Your Android Phone from a PC"
description: "Download scrcpy, the free open-source tool that mirrors and controls an Android device from Windows, macOS or Linux over USB or Wi-Fi, with no app or root on the phone."
---

# scrcpy

scrcpy (pronounced "screen copy") shows your Android device's screen on your computer and lets you control it with the keyboard and mouse. It forwards video and audio over USB or Wi-Fi, needs no root and leaves nothing installed on the phone. It is developed by [Genymobile](https://github.com/Genymobile/scrcpy) under the Apache-2.0 licence. Toolbit is not affiliated with or endorsed by scrcpy or Genymobile. The project warns that its [GitHub repository](https://github.com/Genymobile/scrcpy) is the only official source, so do not download it from other sites using its name.

## What scrcpy does

- **Mirrors the screen** at 1920×1080 or above, 30 to 120 fps depending on the device, with 35 to 70 ms latency.
- **Forwards audio** on Android 11 and later.
- **Records** the screen to a file.
- **Copy and paste** in both directions between computer and phone.
- **Mirrors the camera** (Android 12 and later) and can create a virtual display.
- **Simulates a physical keyboard, mouse and gamepad**, and has an OTG mode that works without USB debugging.
- **Mirrors with the phone's screen off.**

There is no account, no ads and no internet connection needed.

## Downloads and platforms

Version 5.1 on GitHub releases has:

| Platform | Files |
| --- | --- |
| Windows (64-bit, 32-bit, ARM64) | `.zip` |
| macOS (Apple silicon, Intel) | `.tar.gz` |
| Linux x86_64 | `.tar.gz` |

Checksums (`SHA256SUMS.txt`) are attached to the release. The device needs Android 5.0 or later with USB debugging turned on. See the [installation guide](/scrcpy/how-to-install). If it connects but typing, the video encoder or Wayland gives trouble, read [scrcpy typing, MediaCodec and Wayland fixes](/blog/scrcpy-typing-mediacodec-and-wayland-problems).

## Frequently asked questions

### Do I need to install anything on the phone?

No. scrcpy pushes a small server while it runs and leaves nothing installed afterwards. You only need USB debugging turned on.

### Does it work over Wi-Fi?

Yes, it can connect over TCP/IP as well as USB.

### Does it need root?

No.

### Why can't I control my Xiaomi phone?

Some devices, especially Xiaomi, also need **USB debugging (Security settings)** turned on in developer options, followed by a reboot.
