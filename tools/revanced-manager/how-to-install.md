---
title: "ReVanced Manager APK from GitHub: How to Install"
description: "Get the ReVanced Manager APK from the official GitHub releases page, allow unknown-app installs on Android 8.0 or later, patch your first app and fix common patching errors."
---

# How to install ReVanced Manager

These steps use version 2.6.0 from the [official GitHub releases page](https://github.com/ReVanced/revanced-manager/releases). The project's own [documentation](https://github.com/ReVanced/revanced-manager/tree/main/docs) has full details.

## Before you start

- An Android device running **Android 8.0 (Oreo) or later**.
- Permission to install apps from outside the Play Store (Android asks for this when you open the APK).
- A **full APK** of the app you want to patch, in a version the patches support. Split APK bundles (`.apks`, `.xapk`) do not work.
- Enough free storage and memory. Patching builds a whole new APK on the phone.

## Android

1. On your phone, download `revanced-manager-2.6.0.apk`.
2. Open it and allow your browser or file manager to install unknown apps when asked.
3. Open ReVanced Manager and let it fetch the latest patches.
4. Open **Patcher**, choose an app, and check the app version the manager recommends.
5. Pick or keep the suggested patches, set any patch options, and tap **Patch**.
6. Install the patched app when the manager finishes.

Some patched apps need a companion app such as GmsCore to sign in with a Google account. The patch notes say when.

## Check it worked

The patched app appears in your app drawer and on the manager's dashboard. Open it and check the features you patched in, for example the patch's own settings screen.

## Troubleshooting

- **Patching fails or the patched app crashes:** update ReVanced Manager, reset the safeguard settings under **Settings → Advanced**, reset or correct the patch options, and make sure you used a full APK, not a bundle.
- **Out of memory during patching:** turn on **(Experimental) Run patcher in another process** in settings.
- **"Patches fail to load":** the patch source is not in the ReVanced API format, or its URL cannot be reached. Check your patch source in settings.
- **Patching takes very long:** free some storage and memory, close other apps, and wait.
- **"App not installed":** an existing app with a different signature may be in the way. Uninstall the old patched copy first.
- **Wrong app version:** use the version the patch recommends. More causes are in [ReVanced Manager patching failed? Common errors and fixes](/blog/revanced-manager-patching-failed-fixes).
