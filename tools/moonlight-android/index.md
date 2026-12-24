---
title: Moonlight Android: Stream PC Games to Your Phone
description: Moonlight for Android is a free, open-source client for NVIDIA GameStream and Sunshine. See requirements, the APK on GitHub, licence and limits.
---

# Moonlight Android

Moonlight for Android is a free, open-source client that streams games from a Windows PC to an Android device. According to its README, it is "an open source client for NVIDIA GameStream and Sunshine", and it lets you stream your game collection "whether in your own home or over the internet". The latest GitHub release is v12.2, published on 12 September 2026.

The short answer: download `app-nonRoot-release.apk` (about 10.6 MiB) from this page if you want the standard APK, allow installs from your browser or file manager, and install it. You also need a PC that runs a compatible host, which the README names as NVIDIA GameStream or Sunshine. The app is only the client: it does not run games by itself.

Moonlight is an independent open-source project. It is not made by, endorsed by or affiliated with NVIDIA, and Toolbit is not affiliated with it either. NVIDIA, GameStream and GeForce are trademarks of their respective owners.

## What Moonlight Android is

Moonlight started, according to its README, as a project at MHacks by students at Case Western. Today the Android app is one of several clients from the same project: the README also mentions a PC client (moonlight-qt) and an iOS and tvOS client (moonlight-ios).

The idea is simple. Your games keep running on your own computer, and the app on your phone, tablet or Android TV device shows the stream and sends your input back. This page is a catalogue entry: it summarises what the project says and links to its official downloads.

## Features in detail

The README is short and makes few feature claims. This page repeats only what the README, the build files and the release provide.

### Streaming from a Windows PC

The README says the app lets you stream your full collection of games from your Windows PC to your Android device. It names two kinds of host: NVIDIA GameStream and Sunshine. Sunshine is a separate open-source project; the README links to its repository (LizardByte/Sunshine). Setting up the host is done on the PC, with that software's own documentation.

### At home or over the internet

The README states that streaming works in your own home or over the internet. Toolbit has not tested the quality of either, and the README gives no numbers for latency, resolution or frame rate, so this page makes no claim about them.

### Android TV

The app manifest declares a leanback launcher entry, which is how Android TV devices list apps. That tells you the app is built to appear on Android TV, not how well it plays on any given TV.

### Open source and translations

The source code is public under GPL-3.0. The README invites people to follow development on Discord and to translate the app on Weblate.

### Two APK flavours

The v12.2 release has two files: `app-nonRoot-release.apk` and `app-root-release.apk`. The build file in the repository defines "root" and "nonRoot" flavours with different application IDs (`com.limelight.root` and `com.limelight`). This page lists the nonRoot file as the main download because it uses the application ID of the app listed on Google Play. The README does not explain the root flavour, so check the repository before choosing it.

## System requirements

| Item | What the project says |
|---|---|
| Android version | Android 5.0 or later (minSdk 21 in the repository build file) |
| Device types | Phone, tablet or Android TV device (leanback entry in the manifest) |
| Host PC | Windows PC running NVIDIA GameStream or Sunshine, as named in the README |
| Network | Home network or internet, per the README |
| Install routes | GitHub APK, Google Play, Amazon Appstore, F-Droid |

The README does not state minimum network speed, host hardware or supported controllers.

## Building from source

The README gives build steps for people who want to compile the app themselves: install Android Studio and the Android NDK, run the git submodule update command inside the repository, create a `local.properties` file with an `ndk.dir` entry pointing to your NDK folder, and build the APK with Android Studio or Gradle. The README adds that prebuilt native dependencies are downloaded automatically by Gradle during the build. Most readers do not need this: the release APK or a store listing is enough.

## Related clients

The README names two sister clients from the same project: a PC client (moonlight-qt) and an iOS and tvOS client (moonlight-ios). They are separate repositories with their own releases, and this page covers only the Android app.

## Licence

Moonlight Android is licensed under the GNU General Public License v3.0 (GPL-3.0). The licence file in the repository is `LICENSE.txt`. You may use, study and share the code under the terms of that licence.

## Moonlight compared with other ways to play away from your PC

| Approach | What it is | Where Moonlight differs |
|---|---|---|
| Playing on the PC | Games run and display on one machine | Moonlight shows the PC game on another device |
| Cloud gaming services | Games run on a provider's servers | Moonlight streams from your own computer |
| Other remote desktop tools | General screen sharing | Moonlight is a client for game-streaming hosts |

This comparison is general and makes no claim about speed, latency or quality.

## Limits and things to know

- **You need a host.** The app does nothing without a PC running a compatible host. The README names NVIDIA GameStream and Sunshine.
- **Windows PC.** The README speaks of streaming from a Windows PC.
- **Results vary.** Quality depends on your network, host and device. Toolbit has not measured it.
- **Choose the right APK.** The release has a nonRoot and a root file. Pick the nonRoot file unless you know you need the other.
- **Store routes are outside GitHub.** Google Play, Amazon Appstore and F-Droid are shown as text only.
- **Not made by NVIDIA.** The project is independent.

## Where to get help

The README points to the project website at moonlight-stream.org, a Discord server for following development and the GitHub repository for issues. Start with the [project repository](https://github.com/moonlight-stream/moonlight-android).

## FAQ

### What is Moonlight for Android?

It is a free, open-source client that streams games from a Windows PC to an Android device, for NVIDIA GameStream and Sunshine hosts.

### Is Moonlight Android free?

Yes. The project is open source under GPL-3.0, and the README does not describe a paid version. Store listings may show their own terms.

### Is Moonlight made by NVIDIA?

No. The README presents it as a client for NVIDIA GameStream and Sunshine. It is an independent project, and Toolbit is not affiliated with it.

### What do I need to use it?

An Android device with Android 5.0 or later, plus a Windows PC running a compatible host such as Sunshine, as named in the README.

### Where do I download the APK?

The button on this page links to `app-nonRoot-release.apk` from the v12.2 release on GitHub. The README also lists Google Play, Amazon Appstore and F-Droid.

### What is the difference between the root and nonRoot APK?

They are two build flavours with different application IDs. The README does not explain the root build, so see the repository before using it.

### Does it work on Android TV?

The app manifest includes an Android TV launcher entry. Toolbit has not tested it on a TV.

### Does it work over the internet?

The README says you can stream at home or over the internet. Quality depends on your connection.

### Which licence does it use?

The GNU General Public License v3.0.

### Where do I report problems?

Use the issue tracker in the GitHub repository, or follow the project's Discord server linked in the README.
