---
title: "idevice_pair: Create iPhone Pairing Files on Windows, macOS and Linux"
description: "Download idevice_pair, a free desktop app that creates iOS pairing files over USB or Wi-Fi and saves them straight into SideStore, StikDebug and other apps."
---

# idevice_pair

idevice_pair is a small desktop program that creates pairing files for an iPhone, iPad or Apple TV. A pairing file lets an app such as SideStore talk to your device without a computer later on. It is made by [jkcoxson](https://github.com/jkcoxson/idevice_pair). Toolbit is not affiliated with or endorsed by the project. The official source is the [idevice_pair GitHub repository](https://github.com/jkcoxson/idevice_pair).

## What idevice_pair does

- **Finds devices over USB and Wi-Fi.** USB devices show up automatically; Apple TV, or a device on iOS 27 or later, can pair over the network with no cable.
- **Creates two kinds of pairing file:** lockdown, which works on every version, and remote pairing (RPPairing), which needs iOS 17.4 or later.
- **Saves where you need it:** to a file on disk, or straight into an app's Documents folder.
- **Checks the file works** right after you create it.
- **Turns on developer mode and wireless debugging** over USB, so the device can be reached over Wi-Fi later.

It knows where to put the file for SideStore, LiveContainer+SideStore, StikDebug, SparseBox, Feather, Protokolle, Antrag, KSign and others. For a step-by-step walkthrough, see [how to create a SideStore pairing file with idevice_pair](/blog/fix-sidestore-pairing-file-errors).

## Downloads and platforms

Version 1.2.0 on GitHub releases has:

| Platform | Files |
| --- | --- |
| Windows (x86_64) | `.exe` |
| macOS (universal) | `.dmg` |
| Linux (x86_64, aarch64) | AppImage |

USB use needs usbmuxd: install iTunes on Windows, or the `usbmuxd` package on Linux. See the [installation guide](/idevice-pair/how-to-install).

## Frequently asked questions

### Why would I need a pairing file?

Apps like SideStore and StikDebug use it to talk to your device from the device itself, without a computer connected.

### Does my device need a passcode?

Yes. The project lists a passcode as a requirement.

### Why did my pairing file stop working?

Pairing files are tied to the device's trust. Re-trusting, updating or resetting the device makes them invalid, so create a new one.

### Is the source code available?

Yes. The repository is public and the README explains how to build it with Rust.
