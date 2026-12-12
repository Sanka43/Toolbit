---
title: "Termux: Terminal and Linux Environment for Android"
description: "Download Termux, the free open-source terminal emulator for Android that runs a Linux environment and thousands of packages without root."
---

# Termux

Termux is a terminal emulator for Android with a Linux environment you can extend with packages. It runs without root, and you install tools such as Python, Git, SSH or Node.js with its package manager. It is developed by the [Termux project](https://github.com/termux/termux-app). Toolbit is not affiliated with or endorsed by Termux. The official source is the [termux-app GitHub repository](https://github.com/termux/termux-app).

## What Termux does

- **Gives you a real shell** on your phone with no root needed.
- **Installs thousands of command-line packages** through `pkg`.
- **Works with plugins** such as Termux:API, Termux:Widget and Termux:Styling, which must come from the same source as the app.

## Downloads and platforms

Version 0.118.3 on GitHub releases provides APKs for `arm64-v8a`, `armeabi-v7a`, `x86`, `x86_64`, and a universal APK that works on all of them. Termux supports Android 7 and later with full package support.

Important points from the project:

- **GitHub builds are signed with a public test key.** They are debuggable builds, and the project warns that anyone can sign a build with that key, so only download them from the official repository.
- **Do not mix sources.** GitHub, F-Droid and Google Play builds are signed differently. Termux and all its plugins must come from the same source, or installs fail.
- Termux is also on [F-Droid](https://f-droid.org/en/packages/com.termux/), which the project recommends for most users along with GitHub.

See the [installation guide](/termux/how-to-install).

## Frequently asked questions

### Does Termux need root?

No.

### Why does installing over my existing Termux fail?

You probably have Termux or a plugin from a different source, such as F-Droid. Uninstall all Termux apps first, then install everything from one source.

### Which APK should I pick?

The universal APK works on any supported device. An architecture-specific APK, such as `arm64-v8a` for most modern phones, is smaller.

### Is the Google Play version the same?

No. The project describes the Play version as an experimental branch with missing features, for Android 11 and later.
