---
title: "How to Install SideStore on iPhone and iPad"
description: "Install SideStore on iOS 15 or later with a desktop sideloader, add the pairing file, set up LocalDevVPN and fix pairing, anisette and refresh errors."
---

# How to install SideStore

These steps cover version 0.7.0-alpha. Get the app file only from the [official GitHub releases page](https://github.com/SideStore/SideStore/releases).

## Before you start

- An iPhone or iPad on **iOS or iPadOS 15.0 or later**, with a passcode set.
- An Apple Account. A free account works, with limits (see below).
- For the first install only, a computer running Windows 8 or later, macOS High Sierra or later, an up-to-date Linux, or a recent un-enrolled Chromebook, plus a USB cable. 32-bit Windows and Windows 10 on Arm are not supported. Windows needs iTunes; Linux needs `usbmuxd`.
- A **Wi-Fi** connection on the device. Mobile data is not enough for installing or refreshing.

## iOS

1. On your computer, install a desktop sideloader such as [iloader](/iloader) or [Impactor](/impactor). Both can install SideStore directly and place its pairing file. The [iloader guide for installing SideStore](/blog/iloader-guide) walks through it step by step.
2. Connect your device, unlock it and tap **Trust**.
3. In the sideloader, sign in with your Apple ID and choose to install SideStore. If it asks for a file, use `SideStore.ipa` from the GitHub release.
4. On the device, open **Settings → General → VPN & Device Management** and trust your developer certificate.
5. Install **LocalDevVPN** from the App Store, open it, connect, and tap **Allow** if asked. It must be on whenever you install, update or refresh apps in SideStore.
6. Open SideStore and sign in with the same Apple ID.

## Check it worked

With LocalDevVPN connected, open SideStore's **My Apps** tab and tap the refresh button. If SideStore shows a new expiry date about seven days ahead, installing and refreshing both work.

## Free account limits

- At most **3 apps at a time**, SideStore included, and at most 10 different apps in a week.
- Apps expire after **7 days**. SideStore refreshes them in the background, so keep LocalDevVPN available and refresh before the date runs out.

## Troubleshooting

- **SideStore says the pairing file is missing or invalid:** replace it with iloader, or create one with [idevice_pair](/idevice-pair#install). In idevice_pair use **lockdown → load** on iOS below 17.4 and **remote pairing → create** on iOS 17.4 and later. See [Fix SideStore pairing file errors](/blog/fix-sidestore-pairing-file-errors).
- **"The pairing file format is ambiguous":** reset the pairing files on the device, then create a new one with idevice_pair.
- **Sign-in errors (503, -22441, -45063):** Apple changes anisette often. In SideStore settings, switch the anisette server (for example to "SideStore (new)") and turn off auto rotation. More fixes are in [SideStore not refreshing: LocalDevVPN and anisette fixes](/blog/sidestore-not-refreshing-localdevvpn-anisette-fixes).
- **AFC connection failure:** use LocalDevVPN instead of WireGuard or StosVPN, and turn off DNS blockers while refreshing.
- **Install hangs partway:** update SideStore, clear its cache, change the anisette server, make a new pairing file, or reinstall SideStore with iloader.
- **Apps stopped opening:** turn on LocalDevVPN and refresh in SideStore before the 7 days run out.
- **Pairing file stopped working:** it becomes invalid after re-trusting, updating or resetting the device. Create a new one.
