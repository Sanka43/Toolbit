---
title: "How to Install SimpMusic on Android, iOS, Windows, Mac"
description: "Install SimpMusic v2.9.0: pick the Full or FOSS Android APK, sign the iOS IPA, or set up the Windows, macOS and Linux desktop apps."
---

# How to install SimpMusic

SimpMusic installs differently on each platform: an APK on Android, an unsigned IPA you sign yourself on iOS, and a ready-made installer, disk image or AppImage on desktop. These steps follow the project's [README](https://github.com/maxrave-dev/SimpMusic#readme) and the v2.9.0 release. Toolbit is not affiliated with SimpMusic, YouTube or Google.

## Step 1: Download from the official source

Use the download buttons on the [SimpMusic page](/simpmusic) or open the [latest release](https://github.com/maxrave-dev/SimpMusic/releases/latest). The README also lists IzzyOnDroid and F-Droid for Android, and a nightly build on the project website. Only install files from sources you trust.

## Install on Android

### Choose Full or FOSS

Every Android release comes in two builds. The **Full** build (`SimpMusic-full-*.apk`) adds Google Cast and Last.fm scrobbling, and sends crash reports and, unless you opt out, usage statistics. The **FOSS** build (`SimpMusic-foss-*.apk`) has no tracking, no keys and no Google Play Services. Pick FOSS if you want neither crash reports nor usage statistics.

### Choose the file

- **universal** works on any phone and is the largest file.
- **arm64-v8a** is the smaller build for most modern phones.
- **armeabi-v7a** is for older 32-bit ARM phones and **x86_64** for x86 devices.
- On vivo phones, the README says to install `SimpMusic-full-vivo-*.apk` for Origin Island and the music widget. It installs as a separate app and cannot sit next to Spotify.

### Install the APK

1. Download the APK on your phone.
2. Open it. If Android blocks it, allow installs from your browser or file manager when asked.
3. Tap Install, then open SimpMusic.

## Install on iPhone and iPad

SimpMusic is on iOS and needs iOS 16 or newer. The README says the IPA is **not signed**, so you must sign and install it with an IPA signer such as Feather or ESign, using your own certificate.

1. Download `SimpMusic-*-unsigned.ipa` from the release.
2. Open your IPA signer. See [Feather](/feather) for one option.
3. Import the IPA, sign it with your certificate and install it.

## Install on Windows

1. Download `SimpMusic-Windows-installer.zip`.
2. Unzip it.
3. Run `install.bat`.

The README says to use the x64 build on Windows ARM64.

## Install on macOS

Download the file with the `.dmg` extension. The README says macOS 15 or newer is needed. The release has `mac-aarch64` for Apple silicon and `mac-amd64` for Intel Macs. Open the DMG and drag SimpMusic into Applications.

## Install on Linux

Download the `.AppImage`, which the README says works on all Linux distributions. Make it executable and run it:

```bash
chmod +x SimpMusic-x86_64.AppImage
./SimpMusic-x86_64.AppImage
```

The README notes that some distributions may have stability issues, and that ARM64 users should use the x64 build.

## First start

Open the app and you land on Home. The README describes YouTube sign-ins (including multiple accounts) for personalised data and library sync. The project has a [log-in guide for the desktop app](https://www.simpmusic.org/blogs/en/how-to-log-in-on-desktop-app), and the release notes mention a QR-code way to send sign-ins from Android to Desktop. Settings has a search box and a Lyrics section for choosing your lyrics sources.

## Updates

Install the newest file from the releases page over the old one, or use IzzyOnDroid or F-Droid on Android. Nightly builds are on the project website. Check the release notes before you update.

## Uninstall

Remove SimpMusic like any app on your platform. On Windows use Settings, Apps. On iOS remove the signed app from the home screen.

## Troubleshooting

### Songs show a player error

The README says that because SimpMusic depends on YouTube Music, player errors will happen and are normal. Update to the latest release first, then report the problem with the exact message in a [GitHub issue](https://github.com/maxrave-dev/SimpMusic/issues).

### The wrong lyrics appear

Lyrics are matched by title and duration and come from LRCLIB and other sources, so some songs get the wrong lyrics. In v2.9.0 you can open **Find other lyrics** in the song menu to choose another version.

### iOS says the app cannot be installed

The IPA must be signed with your own certificate before it installs. Re-sign it, and check that the certificate has not been revoked. See the [Feather](/feather) guide.

### The vivo build replaced my other app

The README says the vivo build installs as a separate app and cannot sit next to Spotify. Uninstall one of them, or use a different build.

### Google Cast or Last.fm is missing

Those features exist only in the Full Android build. The FOSS build has no Google Play Services and no Last.fm keys.

### Linux app is unstable

The README says some Linux distributions have stability issues because of an upstream JetBrains problem. Report it on the project's Discord server or GitHub.

### Where do I report bugs?

Use the [issues page](https://github.com/maxrave-dev/SimpMusic/issues). The README also links a Discord server for questions.
