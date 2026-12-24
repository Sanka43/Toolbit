---
title: How to Install Moonlight Android (APK, Play, F-Droid)
description: Install Moonlight for Android from the GitHub APK, Google Play, Amazon Appstore or F-Droid, then connect it to a Sunshine or GameStream PC.
---

# How to install Moonlight Android

Moonlight for Android is installed like any Android app. The project README lists four routes: the Google Play Store, the Amazon Appstore, F-Droid and the APK on GitHub. This guide follows the README and the release page; Toolbit has not tested every step on every device.

## Before you start

- Use a device with Android 5.0 or later. The repository build file sets the minimum SDK to 21.
- Prepare a Windows PC with a compatible host. The README names NVIDIA GameStream and Sunshine. Set it up with the host's own documentation.
- Put the phone and the PC on the same network for your first connection.
- Decide on a source and use only one. Mixing sources can make updates fail, because apps from different sources may be signed differently.
- Keep about 11 MiB free for the download.

## Install on Android

### Option 1: GitHub release APK

1. Use the download button on this page, which links to `app-nonRoot-release.apk` in the v12.2 release.
2. Open the downloaded file from your notifications or the Downloads app.
3. If Android blocks the install, open the settings it offers and allow installs from that app (your browser or file manager) for this one install.
4. Select Install, then Open.

The release page also has `app-root-release.apk`. The README does not describe it, so use the nonRoot file unless the repository tells you otherwise.

### Option 2: Google Play Store

Search for Moonlight, or open the link the README gives for application ID `com.limelight`. Check that the listing is the one by the Moonlight project, then install it.

### Option 3: Amazon Appstore

The README links an Amazon Appstore listing. Use this route on Fire devices that have the Amazon Appstore.

### Option 4: F-Droid

The README lists F-Droid under the package name `com.limelight`. Open the F-Droid app, search for Moonlight and install it. F-Droid builds and signs apps itself, so keep updates in F-Droid if you install this way.

### Option 5: Android TV

The app manifest includes an Android TV launcher entry. On an Android TV device you can use the Play Store route, or sideload the APK with the TV's own tools. Toolbit has not tested this.

## Verify the download

Check that the file comes from `github.com/moonlight-stream/moonlight-android` and is named `app-nonRoot-release.apk`; its size at the time of writing is 11,137,885 bytes. If you use a store, check the listing and the application ID `com.limelight`. Do not install an APK from a mirror site you do not know.

## First run

1. Open Moonlight on your device.
2. Add your PC. The app may find it on your network, or you can enter its address.
3. Pair the device with the host by entering the code that the app shows into the host's pairing screen. The exact steps depend on the host software, so follow its documentation.
4. Pick a game or application from the list and start the stream.
5. If the picture or input feels wrong, check the app's settings and your network before changing the host.

The README gives no instructions for pairing or settings, so these steps are general. The project website has more.

## Updating

Store installs update through their store. A GitHub APK does not update itself: download the newer file from the releases page and install it over the old one. An app such as Obtainium can track GitHub releases for you.

## Uninstalling

Open Settings, then Apps, find Moonlight, and choose Uninstall. Remove the paired device from your host as well if you no longer want it listed there.

## Troubleshooting

- **"App not installed".** You may have another copy from a different source. Uninstall it and try again, or use the same source as before.
- **The PC is not found.** Check that both devices are on the same network and that the host is running. You can also enter the address by hand.
- **Pairing fails.** Start pairing again and enter the code before it expires.
- **The stream stutters.** Test on a stronger network. Toolbit cannot promise any level of quality.
- **Other problems.** Search the issues in the project repository, or ask on the project's Discord server linked in the README.
