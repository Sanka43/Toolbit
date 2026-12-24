---
title: "ApkStart: Run Android Apps on Windows, Double-Click APK"
description: "ApkStart is a free, open-source Windows 10/11 app that installs an APK with a double-click and runs it in its own window. Download v0.6.7 (MIT license)."
---

# ApkStart

**ApkStart is a free, open-source Android app runner for Windows 10 and 11 (x64): double-click an `.apk` file and it installs the app, adds a desktop icon and runs the app in its own window.** It is released under the MIT license by [RoutineMiku](https://github.com/RoutineMiku/apkstart). The latest GitHub release is **v0.6.7** (15 December 2026). The project has no ads, and its README calls it an early version that is a personal project and "not very good to use yet".

Toolbit is not affiliated with ApkStart or its author. The official source is the [ApkStart GitHub repository](https://github.com/RoutineMiku/apkstart). The README is written mainly in Chinese. This page translates the facts that matter and adds none of its own.

## What is ApkStart?

An **APK** (Android Package) is the file format Android apps are installed from. Windows cannot run one by itself, so you normally need an Android emulator. ApkStart wraps a complete Android runtime and makes the result feel like ordinary Windows software.

The runtime is built from three parts that ApkStart downloads and manages itself: **adb** (Android Debug Bridge, the tool that installs and starts apps), the **Android Emulator** (based on QEMU) and an **Android system image**. According to the README, ApkStart is self-contained. It does not detect, take over or drive other emulators you may have installed, such as MuMu, LDPlayer, BlueStacks or the Windows Subsystem for Android. They do not affect ApkStart.

## Features in detail

These facts come from the project's README and release notes:

- **Double-click to install.** After you register the `.apk` file association, double-clicking an APK in File Explorer parses it, installs it and creates a shortcut, without opening an emulator interface.
- **One desktop icon per app.** The icon is extracted offline from the APK and converted to a multi-size ICO file. Both a desktop shortcut and a Start menu shortcut are created, so Windows search finds the app by name.
- **The app is a window.** Full-screen mode fills the screen height and centers the app. Window mode can be dragged and resized, and the size is remembered per app. `F11` or the tray menu switches between them.
- **Shared folder.** `%USERPROFILE%\ApkStartShared` on Windows and `/sdcard/ApkStartShared` on Android are kept in sync in both directions. The README says this is a sync, not a mount.
- **Light shell.** The shell has no third-party dependencies (even the ZIP, PNG, ICO and Android binary XML parsers are hand-written), and the runtime starts on demand and is reclaimed when idle.
- **Network through the host.** Android traffic uses QEMU user-mode NAT through your physical network adapter. The README states that no virtual network adapter or switch is created on Windows.
- **Runtime permissions** requested by an app are granted automatically after install. If an app crashes, ApkStart retries and can reset the app's data before starting it again.
- **Split packages.** `.apks` and `.xapk` split packages are installed with `install-multiple`.
- **Self-checks.** A built-in "check this machine" step looks at CPU virtualization, the Windows Hypervisor Platform, graphics, memory and Windows version. An auto-diagnosis page checks the runtime, the adb connection, storage, settings and network, and offers one-click fixes.
- **Settings.** Eight categories with a search box.
- **Updates.** Online updates query GitHub and Gitee, speed-test the candidate downloads and use the fastest one.

## Interface language and screenshots

The screenshots in the gallery are the project's own images from its README. They show the Chinese interface. The README says to open **Settings, then Interface Language, then English** to switch the interface to English immediately. The built-in manual is Chinese only for now.

## Requirements

- **Windows 10 or 11, 64-bit** (the README badge says "Windows 10/11 x64").
- **Hardware acceleration.** The Android emulator needs either **WHPX** (the Windows feature "Windows Hypervisor Platform") or the **AEHD** driver from Google. The README says that without acceleration the app can still run through software emulation, but booting can take minutes. ApkStart has a repair button that enables WHPX (UAC prompt) or installs AEHD.
- **Disk space.** The system image is about 3.1 GB uncompressed, or about 1.1 GB compressed. The full installer is about 1.3 GB. The light portable download is about 96 MiB (about 227 MB unpacked) plus the runtime it fetches at first start.
- **Internet on first start** for the light portable build, which downloads the runtime. The installer includes the runtime.
- **A little memory in the background.** By default ApkStart pre-warms Android at startup, which keeps about 1 GB of memory in use while idle. You can turn this off in settings.

## Downloads and versions

The v0.6.7 release on GitHub has these files:

| File | Size on GitHub | When to pick it |
|---|---|---|
| `ApkStart-v0.6.7-win64-portable.zip` | 98.7 MiB | Light portable build; fetches the runtime on first start |
| `ApkStart-0.6.7-Setup.exe` | 1.35 GiB | Installer with the runtime included; adds shortcuts and an uninstall entry |
| `ApkStart-runtime-v0.6.7.zip` | 1.34 GiB | The runtime on its own |
| `ApkStart-v0.6.7-app.zip` | 3.0 MiB | Incremental app update |
| `ApkStart-v0.6.7-manifest.json` | 20 KiB | Release manifest |

The README also describes a full portable zip and a Microsoft Store (MSIX) version, but those two files are not attached to the v0.6.7 release on GitHub. Check the [releases page](https://github.com/RoutineMiku/apkstart/releases) and the project's Gitee mirror for what is currently offered. The release notes say v0.6.7 assets carry **SLSA build provenance attestations**, which you can check with `gh attestation verify <file> -R RoutineMiku/apkstart`. The download button on this page uses the light portable zip. The [install guide](/apkstart/how-to-install) explains the other options.

## What changed in v0.6.7

The release notes (written in Chinese) list these changes:

- Five community pull requests with security and stability fixes: only `http` and `https` links are opened externally, zip extraction has a size limit, the boot-hide window no longer hides new terminal windows at exit, the embedded emulator window can be found again after a crash retry, and release assets carry build provenance.
- Installing over a newer version no longer fails with `INSTALL_FAILED_VERSION_DOWNGRADE`; ApkStart retries with the downgrade flag.
- Pressing F11 in independent-window mode no longer hides the window.
- A false "cannot confirm virtualization" warning is gone when acceleration actually works.
- The local window agent now uses a random per-start token.
- The manual gained an uninstall and clean-up section and a rewritten Magisk chapter.

## How ApkStart compares

| | ApkStart | A general Android emulator |
|---|---|---|
| Goal | Make single Android apps behave like Windows apps | Emulate a full phone or tablet in one window |
| Install flow | Double-click an APK, get a shortcut | Install inside the emulator |
| Runtime | Self-contained, managed by ApkStart | Managed by the emulator vendor |
| Price and ads | Free, MIT, no ads (per README) | Varies by product |
| Maturity | Early version, per the README | Varies by product |

The author's design notes say ApkStart is not a from-scratch hypervisor. It builds on AOSP, QEMU and adb, and focuses on the app-level experience. See other [mobile tools](/mobile-tools) in the catalogue. If you want to sideload to a real iPhone instead, see [Feather](/feather).

## Limits and things to know

- **Early software.** The README says the project is an early version made in the author's spare time, "not very good to use yet".
- **ARM-only apps.** Apps that only contain ARM native libraries need the "ARM compatibility mode", which switches to an Android 14 (API 34) Google Play image with a translation layer. The README says it tested one such app, and that apps with deeper anti-emulator checks may still fail.
- **Hardware acceleration matters.** Without it, startup can take minutes.
- **Open issues.** The v0.6.7 notes list problems still being tracked, such as a Microsoft Store startup error code, a QEMU crash code, and an app that crashes on launch. The notes say no unproven changes were made for them.
- **Magisk.** The manual says Magisk patching is not a one-click feature yet.
- **Windows only.** There is no macOS or Linux build.
- **Safety.** Android apps you install are your responsibility. Only install APK files from sources you trust. The README warns that the system image, QEMU binaries and Google components are not shipped in the release packages; they are downloaded from official sources on first start under their own licenses.

## FAQ

### What is ApkStart?

ApkStart is a free, open-source Windows app that installs Android APK files with a double-click and runs each app in its own window, using a self-contained Android runtime.

### Is ApkStart free?

Yes. It is open source under the MIT license, and the README says it has no ads.

### Which versions of Windows does ApkStart support?

Windows 10 and 11, 64-bit, according to the README badge.

### Does ApkStart need another emulator?

No. The README says ApkStart uses only its own runtime and does not detect or use other emulators on your PC.

### Can I use ApkStart in English?

Yes. Open Settings, then Interface Language, then English. The README says the built-in manual is still Chinese only.

### Which file should I download?

For a quick try, the light portable zip; it downloads the runtime on first start. For a one-file install that includes the runtime, use `ApkStart-0.6.7-Setup.exe` (about 1.35 GiB). See the [install guide](/apkstart/how-to-install).

### Does ApkStart work without hardware acceleration?

It can run in software mode, but the README says booting then takes minutes. Enabling WHPX or the AEHD driver fixes this.

### Is the ApkStart release verified?

The v0.6.7 release notes say the release assets carry SLSA build provenance attestations that you can check with the GitHub CLI.

### Where can I get help?

Open an issue in the [GitHub repository](https://github.com/RoutineMiku/apkstart/issues). The README also mentions a Gitee mirror and a manual inside the app.
