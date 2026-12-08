---
title: "How to Install 2D GameHub"
description: "Install GameHub on Windows with the .exe, on Android with the .apk or on Debian and Ubuntu with the .deb, or play it in your browser."
---

# How to install 2D GameHub

Download the file for your device from the [official GitHub releases page](https://github.com/rajpoot-8047/2D-GameHub/releases/latest). The file names below are for version 7.8.1; newer releases will have a different number.

## Windows

1. Download `GameHub-Setup-7.8.1.exe`.
2. Open the file from your Downloads folder.
3. If Windows shows a SmartScreen warning, check that you downloaded the file from the link above. To continue, select **More info**, then **Run anyway**.
4. Follow the installer, then open GameHub from the Start menu or desktop shortcut.

## Android

1. On your phone or tablet, download `GameHub-v7.8.1-release.apk`.
2. Tap the downloaded file.
3. If Android blocks it, open the settings it offers and allow your browser or file manager to install unknown apps.
4. Tap **Install**, then **Open**.
5. Afterwards, you can turn the "install unknown apps" permission off again.

The wording of these screens differs between Android versions and manufacturers.

## Linux (Debian and Ubuntu)

1. Download `gamehub_7.8.1_all.deb`.
2. Open a terminal in the folder that holds the file.
3. Run:

```bash
sudo apt install ./gamehub_7.8.1_all.deb
```

4. Open GameHub from your applications menu.

To remove it later, find the installed package name with `dpkg-deb -f gamehub_7.8.1_all.deb Package`, then run `sudo apt remove` followed by that name.

## macOS, iPhone and iPad

There is no installer for these. Open the [web version](https://2dgamehub.netlify.app/) in your browser. On iPhone or iPad, you can open it in Safari, tap **Share**, then **Add to Home Screen**.
