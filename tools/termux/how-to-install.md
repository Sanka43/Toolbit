---
title: "How to Install Termux on Android from GitHub"
description: "Download the right Termux APK from GitHub, install it, and avoid the signature conflicts caused by mixing sources."
---

# How to install Termux

These steps use version 0.118.3 from the [official GitHub releases page](https://github.com/termux/termux-app/releases). Only use APKs from that page: GitHub builds use a shared test key, so copies from elsewhere could be tampered with.

## Before you start

- Android 7 or later.
- If Termux or any Termux plugin is already installed from F-Droid or Google Play, uninstall **all** of them first. Back up your Termux files if you need them.

## Android

1. Download the APK for your device. Pick `termux-app_v0.118.3+github-debug_universal.apk` if unsure, or `arm64-v8a` for most modern phones.
2. Open it and allow installing unknown apps when Android asks.
3. Open Termux and wait for it to set up its base packages.
4. Run `pkg update` to update packages, then `pkg install <name>` to add tools.
5. Install any plugins from the same GitHub source.

Next, read [what to do after installing Termux](/blog/termux-for-beginners-first-commands-storage-ssh): storage access, essential packages and SSH.

## Troubleshooting

- **"App not installed" or signature errors:** another Termux app from a different source is still installed. Uninstall every Termux app and plugin, then try again.
- **Termux stops in the background:** disable battery optimisation for Termux in Android settings. On Android 12 and later, `[Process completed (signal 9)]` can also mean Android killed a phantom process; see [issue #2366](https://github.com/termux/termux-app/issues/2366).
- **"Repository is under maintenance or down" when running `pkg`:** the [Package Management wiki page](https://github.com/termux/termux-packages/wiki/Package-Management) explains how to switch mirrors. Running `pkg upgrade` first also fixes many install errors.
- **"Permission denied" in `~/storage` after `termux-setup-storage`:** on Android 11 the wiki suggests revoking the Storage permission for Termux in Android settings and granting it again.
- **Install errors such as `INSTALL_FAILED_UPDATE_INCOMPATIBLE` or "signatures do not match":** the same mixed-source problem as above. Uninstall every Termux app and plugin first.
