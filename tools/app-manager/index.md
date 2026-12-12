---
title: "App Manager: Open-Source Package Manager for Android"
description: "Download App Manager, a free open-source Android app to inspect app components, permissions and trackers, install APKs, back up apps and more."
---

# App Manager

App Manager is a full-featured package manager and viewer for Android. It shows far more about each installed app than Android's own settings, and with root or ADB it can change things Android normally hides. It is developed by [Muntashir Al-Islam](https://github.com/MuntashirAkon/AppManager) and described by the project as fully reproducible, copylefted libre software (GPLv3 or later). Toolbit is not affiliated with or endorsed by App Manager. The official source is the [App Manager GitHub repository](https://github.com/MuntashirAkon/AppManager).

## What App Manager does

Without root:

- Lists activities, receivers, services, providers, permissions, signatures and shared libraries of any app.
- Scans apps for trackers and libraries.
- Installs and uninstalls APK files, including APKS, APKM and XAPK with OBB files.
- Backs up and restores APK files, shares them and signs them before installing.
- Includes a logcat viewer, profiles, a debloater, a code editor, a file manager and a simple terminal.

With root or ADB:

- Revokes runtime permissions, changes app ops, freezes and unfreezes apps, and clears app data or cache.

With root only:

- Blocks individual app components, edits shared preferences, and backs up apps with their data.

## Downloads and platforms

Version 4.1.1 on GitHub releases provides `AppManager_v4.1.1.apk` and an `.apks` bundle. It is an Android app only. See the [installation guide](/app-manager/how-to-install).

## Frequently asked questions

### Do I need root?

No. Many features work without root; extra ones unlock with ADB or root, as listed above.

### Is App Manager free?

Yes. The project describes it as libre software under GPLv3 or later.

### Where is the documentation?

The project's [documentation site](https://muntashirakon.github.io/AppManager/) explains each feature.
