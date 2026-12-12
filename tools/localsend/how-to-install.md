---
title: "How to Install LocalSend on Windows, macOS, Linux and Android"
description: "Install LocalSend on your devices, open the right firewall port and send your first file over the local network."
---

# How to install LocalSend

These steps use version 1.19.0. Download from the [official GitHub releases page](https://github.com/localsend/localsend/releases/latest) or [localsend.org](https://localsend.org). The README recommends an app store or package manager where possible, because the app does not update itself.

## Before you start

Install LocalSend on every device that will send or receive. All devices must be on the same network. Minimum versions from the README: Windows 10, macOS 11 Big Sur, Android 7.0, iOS 13. On Linux you need `xdg-desktop-portal` plus the GTK portal for GNOME or the KDE portal for KDE.

## Windows

1. Download `LocalSend-1.19.0-windows-x86-64.exe` and run it.
2. Or use the portable zip, which also has an ARM64 version.
3. Package managers: `winget`, Scoop or Chocolatey, or the Microsoft Store.

Windows binaries are signed. Set your Wi-Fi to a private network, because Windows is stricter on public ones.

## macOS

1. Download `LocalSend-1.19.0.dmg`, open it and drag the app into Applications.
2. Or install with Homebrew or the Mac App Store.

## Linux

The release has AppImage, `.deb`, `.rpm` and `.tar.gz` files, and the README lists Flathub, Snap, Nixpkgs and the AUR. Use the exact name of the file you downloaded:

```bash
sudo apt install ./LocalSend-*.deb
```

```bash
chmod +x ./LocalSend-*.AppImage
./LocalSend-*.AppImage
```

## Android and iOS

On Android, get LocalSend from Google Play or F-Droid, or download the `.apk` for your processor from the release. On iOS, use the App Store.

## Send a file

1. Open LocalSend on both devices.
2. Choose the files or text on one device and pick the other device from the list.
3. Accept the transfer on the receiving device.

## Troubleshooting

If sending or receiving fails, allow port 53317 for TCP and UDP incoming traffic in your firewall. On Linux with `ufw`:

```bash
sudo ufw allow 53317
```

Then check the other causes from the README:

- Turn off AP isolation on the router, especially on guest networks.
- On macOS and iOS, toggle the Local Network permission.
- If a VPN is on, allow local traffic or switch it off for the transfer.
- Use manual sending and type the receiver's IP address.
- For slow transfers, use 5 GHz Wi-Fi.

Back to the [LocalSend overview](/localsend).
