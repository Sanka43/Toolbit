---
title: "How to Install SideStore on iPhone and iPad"
description: "Install SideStore with a desktop sideloader, add the pairing file and set up LocalDevVPN so apps refresh on your device."
---

# How to install SideStore

These steps cover version 0.7.0-alpha. Get the app file only from the [official GitHub releases page](https://github.com/SideStore/SideStore/releases).

## Before you start

You need an iPhone or iPad on iOS 14 or later with a passcode set, an Apple ID, a computer for the first install, and a USB cable.

## iOS

1. On your computer, install a desktop sideloader such as [iloader](/iloader) or [Impactor](/impactor). Both can install SideStore directly and place its pairing file. The [iloader guide for installing SideStore](/blog/iloader-guide) walks through it step by step.
2. Connect your device, unlock it and tap **Trust**.
3. In the sideloader, sign in with your Apple ID and choose to install SideStore. If it asks for a file, use `SideStore.ipa` from the GitHub release.
4. On the device, open **Settings → General → VPN & Device Management** and trust your developer certificate.
5. Install **LocalDevVPN** from the App Store. SideStore uses it to install and refresh apps on the device.
6. Open SideStore and sign in with the same Apple ID.

## Troubleshooting

- **SideStore says the pairing file is missing:** generate one with your sideloader or with [idevice_pair](/idevice-pair) and place it into SideStore.
- **Apps stopped opening:** turn on LocalDevVPN and refresh in SideStore before the 7 days run out.
- **Pairing file stopped working:** it becomes invalid after re-trusting, updating or resetting the device. Create a new one.
