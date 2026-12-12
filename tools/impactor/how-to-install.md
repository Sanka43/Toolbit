---
title: "How to Install Impactor on Windows, macOS and Linux"
description: "Install Impactor 2.7.3, connect your iPhone or iPad and sideload an IPA or SideStore with your Apple ID."
---

# How to install Impactor

These steps use version 2.7.3, the final release before the project was archived. Download only from the [official GitHub releases page](https://github.com/claration/impactor/releases).

## Before you start

You need a computer, a USB cable, your iPhone or iPad, and an Apple ID. Impactor talks to the device through usbmuxd:

- **Windows:** install iTunes from Apple so the device drivers are present.
- **macOS:** nothing extra.
- **Linux:** install `usbmuxd` if your distribution does not include it.

## Windows

1. Download `Impactor-windows-x86_64-setup.exe` (or the `arm64` or `x86` build for your PC). A portable `.exe` that needs no installer is also available.
2. Run the installer and open Impactor.
3. Connect your device, unlock it and tap **Trust** if asked.
4. Sign in with your Apple ID, choose an `.ipa` file or a supported app such as SideStore, and install it.

## macOS

1. Download `Impactor-macos-universal.dmg`.
2. Open it and drag Impactor to Applications.
3. Connect your device, trust the computer, sign in and install your app.

Impactor is also listed on Homebrew: `brew install --cask impactor`.

## Linux

1. Make sure `usbmuxd` is installed.
2. Download `Impactor-linux-x86_64.appimage` (or the `aarch64` build).
3. Make it executable with `chmod +x Impactor-linux-x86_64.appimage`, then run it.
4. Connect your device, trust the computer and install your app.

On Linux, automatic refresh only happens while the device is plugged in, because usbmuxd has no Wi-Fi support there. Some distributions, such as Bazzite, may need `sudo update-crypto-policies` before the device is detected.

## Troubleshooting

- **Device not found:** unlock it, re-plug the cable and tap Trust. On Windows, check that iTunes is installed.
- **App stopped opening after a week:** free Apple accounts sign apps for 7 days. Open Impactor and install it again.
- **Pairing file no longer works:** pairing files become invalid if you re-trust, update or reset the device. Generate a new one from the Utilities page.
