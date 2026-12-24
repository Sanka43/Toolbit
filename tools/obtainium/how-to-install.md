---
title: How to Install Obtainium on Android (APK Guide)
description: Install Obtainium on Android from the GitHub APK, IzzyOnDroid or F-Droid, then add your first app and keep it updated. Steps, checks and fixes.
---

# How to install Obtainium on Android

Obtainium is a free, open-source Android app that installs and updates other apps from their release pages. This guide covers installing Obtainium itself, adding your first app, and fixing the common problems. It is based on the project's README and release files (v1.7.6, 18 December 2026). The steps for your phone's settings screens vary slightly between makers, so the menu names below are the usual ones, not exact for every device.

## Before you start

1. Check your version. The project's build settings set the minimum to Android 8.0 (API level 26), so anything older is not supported.
2. Choose the file. The universal `app-release.apk` (about 94 MB) works on every supported device. Smaller files exist for ARM64 (`app-arm64-v8a-release.apk`, about 34 MB), 32-bit ARM (`app-armeabi-v7a-release.apk`, about 31 MB) and x86_64 (`app-x86_64-release.apk`, about 37 MB). If you are unsure, use the universal file.
3. Pick one route from the list below. You only need one.
4. Free up space and connect to Wi-Fi, because the universal file is a large download.

| Route | Best for |
| --- | --- |
| GitHub release APK | The newest version, straight from the developer. |
| IzzyOnDroid | People who already use that repository's app. |
| F-Droid | People who already use F-Droid. |
| Downloader app | Google TV and Fire TV. |

## Install on Android

### Option 1: GitHub release APK

1. Use the download button on this page, or open the project's releases page on GitHub and choose the file from the latest release.
2. When the download finishes, open the file from your notifications or your Downloads folder.
3. Android will warn that your browser or file manager is not allowed to install unknown apps. Tap Settings, turn on the permission for that app, and go back.
4. Tap Install, wait for it to finish, then tap Open.

Because the APK does not come from a store, Android may show an extra warning. That is normal for any app installed this way.

### Option 2: IzzyOnDroid

The README links Obtainium's page on the IzzyOnDroid repository (package `dev.imranr.obtainium`). Open the page, download the APK, and follow steps 2 to 4 above. If you use an F-Droid-style client with the IzzyOnDroid repository enabled, you can install it from there instead.

### Option 3: F-Droid

The README also lists Obtainium on F-Droid under the package name `dev.imranr.obtainium.fdroid`. Open F-Droid, search for Obtainium and tap Install. The README says the signing certificate is valid for the F-Droid flavour too, thanks to reproducible builds.

### Option 4: Google TV or Fire TV

The README says to use the Downloader app with the code 4982362. Install Downloader from your TV's app store, enter the code, and follow the on-screen prompts.

## Verify the download

You can check that the file is genuine before you open it.

1. Compare the package name. It should be `dev.imranr.obtainium` (the F-Droid flavour uses `dev.imranr.obtainium.fdroid`).
2. Check the signing certificate. The README gives the SHA-256 hash: `B3:53:60:1F:6A:1D:5F:D6:60:3A:E2:F5:0B:E8:0C:F3:01:36:7B:86:B6:AB:8B:1F:66:24:3D:A9:6C:D5:73:62`. A tool such as `apksigner verify --print-certs` on a computer shows the certificate of an APK file.
3. Check the file hash. Each APK on the release page has a matching `.sha256` file, and a `.sha256.sig` signature. The README publishes a PGP public key (fingerprint `8E27 EC48 A4FE 21C7 1055 E2E3 C4EB 2B69 C138 EBEA`) to verify them.

If the hashes do not match, delete the file and download it again from the releases page.

## First run

1. Open Obtainium. It may ask for permission to send notifications, which you need if you want update alerts.
2. Tap Add, then paste a source link, for example the address of an app's repository on GitHub. The README links the Obtainium Wiki and two video guides for the basics.
3. Tap Add again. Obtainium looks at the source and finds the latest release.
4. Install the app when prompted. Android may ask you to allow Obtainium to install unknown apps. Allow it.
5. Open Settings (the gear icon) to review how often it checks and which installer method it uses.

### Choosing the right file for an app

Some releases have many files. In the app's additional options you can filter release titles and notes with a regular expression and change the sort method. If an app has a known working setup, search for it on apps.obtainium.imranr.dev, the project's site of crowdsourced configurations.

### Track-only sources

Two sources, APKMirror and RockMods, are marked "track-only" in the README. Obtainium can tell you about a new version but cannot install it for you.

## Updating

Obtainium checks the sources you track and notifies you when a new release appears. To update Obtainium itself, add its own repository (ImranR98/Obtainium on GitHub) as a tracked app, or install the new APK over the old one. Installing over the old version keeps your list, as long as the file is signed with the same certificate.

## Uninstalling

Long-press the Obtainium icon, choose App info, and tap Uninstall. This removes Obtainium and its list of tracked apps. Apps you installed through it stay on your phone, because they are separate apps.

## Troubleshooting

- **"App not installed" or "package conflicts":** you may have the F-Droid flavour and the regular flavour mixed together, or an older version signed with a different key. Uninstall the old copy and install the new file, after exporting your list if you can.
- **Nothing happens after tapping the file:** open it from a file manager and grant that app the "install unknown apps" permission.
- **An app will not update:** the source page may have changed. Some sources rely on web scraping, which the README says can break. Check the project's issues page and the wiki.
- **Wrong file picked for an app:** use the per-app options to filter by regular expression, or search for a ready-made configuration.
- **No update notifications:** check that notifications are allowed for Obtainium and that battery optimisation is not stopping background checks. The exact setting names differ on each phone.
- **Android says the app is harmful:** the warning appears for any app installed from outside a store. Verify the file as described above, and only continue if it matches.

If you are still stuck, read the Obtainium Wiki or open an issue on the project's GitHub page.
