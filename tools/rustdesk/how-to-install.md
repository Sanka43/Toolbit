---
title: "How to Install RustDesk on Windows, macOS, Linux and Android"
description: "Download the right RustDesk file for your system, install it and connect two devices for remote desktop access."
---

# How to install RustDesk

These steps use version 1.5.5. Download from the [official GitHub releases page](https://github.com/rustdesk/rustdesk/releases/latest). The README also links F-Droid and Flathub.

## Before you start

You need RustDesk on both devices: the one you want to control and the one you control it from. Both need an internet connection unless you run your own server on your network.

## Windows

1. Download the Windows `.exe` or `.msi` for your processor (x86_64, or aarch64 for ARM).
2. Run the file and follow the prompts.
3. Open RustDesk.

## macOS

1. Download the `.dmg` for your Mac: x86_64 for Intel, aarch64 for Apple Silicon.
2. Open it and drag RustDesk into Applications.
3. Open RustDesk. If macOS asks for permissions, grant them in System Settings so remote control can work.

## Linux

The release has `.deb`, `.rpm`, AppImage and Flatpak files. Flatpak is also on [Flathub](https://flathub.org/apps/com.rustdesk.RustDesk). The file names below use a wildcard; use the exact name of the file you downloaded.

```bash
sudo apt install ./rustdesk-1.5.5-x86_64.deb
```

For an AppImage:

```bash
chmod +x ./rustdesk-1.5.5-x86_64.AppImage
./rustdesk-1.5.5-x86_64.AppImage
```

## Android

1. Download the universal signed `.apk` from the release, or one for your processor (arm64, armv7, x86_64).
2. Allow installs from your browser or file manager when Android asks.
3. Open the file to install it.

You can also get it from [F-Droid](https://f-droid.org/en/packages/com.carriez.flutter_hbb).

## Connect two devices

1. Open RustDesk on the device you want to control. Note its ID and password.
2. Open RustDesk on the other device and enter that ID.
3. Enter the password and accept the connection on the first device if it asks.

To use your own server, follow the [self-hosting guide](https://rustdesk.com/server).

## Troubleshooting

- Never share your ID and password with someone you do not know.
- If you cannot connect, check both devices are online and that a firewall is not blocking RustDesk.
- See the [project FAQ](https://github.com/rustdesk/rustdesk/wiki/FAQ) and the [issues page](https://github.com/rustdesk/rustdesk/issues).

Back to the [RustDesk overview](/rustdesk).
