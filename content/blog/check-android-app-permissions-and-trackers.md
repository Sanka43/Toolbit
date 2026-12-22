---
title: "App Manager for Android: Check Permissions, Trackers and Components"
meta_title: "App Manager Android: Check Permissions & Trackers"
description: "Use App Manager to see an app's permissions, scan for trackers, view its manifest and see which features need root or ADB. Based on the official README."
excerpt: "App Manager shows what an installed app really contains. This guide covers the privacy checks you can do and which features need root or ADB."
published_at: 2026-12-22
updated_at: 2026-12-22
tool: app-manager
---

App Manager is an open source Android app (GPLv3+) that lists what is inside the apps on your phone. This guide is compiled from its README, not tested on a device. See the [App Manager page](/app-manager) and [how to install](/app-manager/how-to-install) for downloads.

## Privacy checks that need no special access

The README lists these as general features:

- List an app's activities, broadcast receivers, services, providers, app ops, permissions, signatures and shared libraries.
- Scan for trackers and libraries, and list all tracking classes or only those, with a code dump.
- View or save an app's manifest.
- Show app usage, data usage (mobile and Wi-Fi) and storage. This needs the "Usage Access" permission.
- Track foreground UI components.

A practical routine for a new app: open its permissions list, run the tracker scan, then read the manifest for components you did not expect. The scan shows what the app contains, not what it does with data.

## Features that need ADB or root

Per the README, with root or ADB you can also revoke runtime permissions, change an app op's mode, force-stop apps, clear data or cache, control battery optimization and freeze or unfreeze apps. Root-only items include blocking components, editing shared preferences, and backing up apps with data.

## Other tools in the app

Install and share APK files (including APKS, APKM and XAPK with OBB), batch operations, a logcat viewer, a debloater, a file manager, a simple terminal, and backup encryption options. Freezing or debloating system apps can break a phone, so read the project docs at muntashirakon.github.io/AppManager before using them.

## Notes

- It is distributed on F-Droid and GitHub releases per the README.
- As of September 2024 the README says the project is not accepting financial support.

## FAQ

### Does App Manager need root?
No for listing components, scanning trackers and viewing manifests. Some actions need ADB or root, as above.

### Does a tracker scan prove an app is spying?
No. It reports tracker libraries found in the app, nothing more.

---

*Toolbit is not affiliated with or endorsed by App Manager.*
