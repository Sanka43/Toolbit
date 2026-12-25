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

See the [installation guide](/termux/how-to-install). Once it is running, [Termux for beginners: first commands, storage and SSH](/blog/termux-for-beginners-first-commands-storage-ssh) covers the next steps.

## GitHub, F-Droid or Google Play

All three are official, but they are separate builds that cannot be mixed. This comparison comes from the [termux-app README](https://github.com/termux/termux-app#installation).

| Source | Android versions | APKs offered | Notes |
| --- | --- | --- | --- |
| GitHub releases | 7 and later (5 and 6 get the app only, with no package updates) | Universal and per-architecture | Signed with a public test key, so only trust copies from the official repository. About 180 MB installed with the universal APK, about 120 MB with an architecture-specific one. |
| F-Droid | 7 and later | Universal only | Built and signed by F-Droid, usually a few days to a week after a GitHub release. You can download the APK from the F-Droid site without the F-Droid app. |
| Google Play | 11 and later | Store install | An experimental branch, built from a separate repository, with missing features and bugs. The README says most users who can should use F-Droid or GitHub. |

## Which APK fits your phone

The GitHub release has one APK per processor type plus a universal one:

- **`arm64-v8a`**: most phones made in the last several years.
- **`armeabi-v7a`**: older 32-bit ARM phones.
- **`x86_64`** and **`x86`**: mainly emulators and some tablets.
- **universal**: works on all of the above, at the cost of a larger download.

If you are not sure, the universal APK is the safe choice.

## First steps after installing

These commands come from the [Termux wiki](https://wiki.termux.com/wiki/Package_Management):

```sh
pkg upgrade                 # update the base packages
termux-setup-storage        # allow access to shared storage
ls ~/storage/shared         # check that it worked
pkg install git python nano # add the tools you need
```

`termux-setup-storage` creates shortcut folders such as `~/storage/downloads` and `~/storage/dcim`. It does not give write access to an external SD card or USB drive.

## What you can do with it

- **Write and run scripts** with `python`, `nodejs` or plain shell.
- **Work with code** using `git` and an editor such as `nano` or `vim`.
- **Log in from a computer** by installing `openssh` and running `sshd`. Termux's SSH server listens on port 8022, not 22.
- **Reach phone features from scripts** with the Termux:API add-on and the `termux-api` package.
- **Run scripts at boot or from the home screen** with the Termux:Boot and Termux:Widget add-ons.

## Add-on apps

The README lists these optional plugins. Each must be installed from the same source as Termux itself:

- [Termux:API](https://github.com/termux/termux-api): exposes device functions to command-line programs.
- [Termux:Boot](https://github.com/termux/termux-boot): runs programs when the phone starts.
- [Termux:Widget](https://github.com/termux/termux-widget): home-screen shortcuts to commands.
- [Termux:Float](https://github.com/termux/termux-float): shows the terminal in a floating window.
- [Termux:Styling](https://github.com/termux/termux-styling): terminal font and colour themes.
- [Termux:Tasker](https://github.com/termux/termux-tasker): integration with Tasker.

## Known limits on Android 12 and later

The README warns that Android 12+ kills phantom processes beyond a limit of 32 across all apps, and processes using a lot of CPU. You may see `[Process completed (signal 9) - press Enter]` without exiting the shell yourself. The project links [issue #2366](https://github.com/termux/termux-app/issues/2366) for ways to turn this off.

For everything else, the [Termux Wiki](https://wiki.termux.com/wiki/) and its [FAQ](https://wiki.termux.com/wiki/FAQ) are the official references.

## Frequently asked questions

### Does Termux need root?

No.

### Why does installing over my existing Termux fail?

You probably have Termux or a plugin from a different source, such as F-Droid. Uninstall all Termux apps first, then install everything from one source.

### Which APK should I pick?

The universal APK works on any supported device. An architecture-specific APK, such as `arm64-v8a` for most modern phones, is smaller.

### Is the Google Play version the same?

No. The project describes the Play version as an experimental branch with missing features, for Android 11 and later.
