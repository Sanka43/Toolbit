---
title: "How to Install ApkStart on Windows and Run APK Files"
description: "Install ApkStart v0.6.7 on Windows 10/11: pick a download, enable hardware acceleration, set up the runtime and install your first APK."
---

# How to install ApkStart

ApkStart installs like normal Windows software: download a file from the official GitHub release, run it, let ApkStart prepare its Android runtime, then double-click any `.apk`. These steps follow the project's [README](https://github.com/RoutineMiku/apkstart#readme) (written mainly in Chinese) and the v0.6.7 release notes. Toolbit is not affiliated with the project.

## Requirements

- **Windows 10 or 11, 64-bit.**
- **Hardware acceleration**: the Windows feature "Windows Hypervisor Platform" (WHPX) or Google's AEHD driver. Details are in the section below.
- **Disk space**: about 1.35 GiB for the installer, or about 99 MiB for the light portable zip plus the runtime it downloads (the system image is about 1.1 GB compressed and 3.1 GB unpacked).
- **Internet** on first start if you use the light portable build.

## Step 1: Choose a download

Open the [latest release](https://github.com/RoutineMiku/apkstart/releases/latest) or use the download button on the [ApkStart page](/apkstart). The v0.6.7 release has these files:

- **`ApkStart-v0.6.7-win64-portable.zip`** (98.7 MiB). The light portable build. It needs no installation and fetches the runtime on first start. Choose it if you only want to try ApkStart.
- **`ApkStart-0.6.7-Setup.exe`** (1.35 GiB). The installer, with the runtime included, so it does not download it again. The README says it also creates desktop and Start menu shortcuts and an uninstall entry. Choose it for regular use.
- **`ApkStart-runtime-v0.6.7.zip`** (1.34 GiB). The runtime package on its own, which the light build downloads automatically.

The README also describes a Microsoft Store version and a full portable zip. They are not attached to the v0.6.7 release on GitHub, so look at the releases page for what is offered now.

## Step 2: Install or unpack

### Installer

Run `ApkStart-0.6.7-Setup.exe`. The README says the installer installs to the current user's folder.

### Portable zip

Unzip `ApkStart-v0.6.7-win64-portable.zip` to a folder you can write to, and run `ApkStart.exe`. The README notes that moving the portable folder later can break shortcut paths. If shortcut icons go wrong, open **Settings, then System Integration, then Rebuild Shortcuts**.

## Step 3: Set up the Android runtime

Open ApkStart. The first screen, "Prepare the ApkStart runtime", lists the parts it needs:

1. **adb toolchain** (about 8 MB).
2. **Android runtime engine**, the Android Emulator (about 440 MB).
3. **Android system image** (about 3.1 GB uncompressed; no Android system install is needed).
4. **Hardware acceleration.**
5. **Start the runtime.** After the first three steps, press Start. From then on, double-clicking a desktop icon starts it for you.

The runtime is stored in `%APPDATA%\apkstart\runtime`. The README says the files come from the project's own GitHub release first and from Google's official download servers if that fails. Downloads use 8 parallel chunks and can resume.

## Step 4: Enable hardware acceleration

An Android emulator on Windows has two acceleration routes:

| Method | What it is | Admin needed | Restart needed |
|---|---|---|---|
| WHPX | Built-in Windows feature "Windows Hypervisor Platform" | When enabling it | Yes |
| AEHD | Google's own kernel driver | When installing the driver | No |

In the installer and portable builds, open **Settings, then Environment Check**, find "Hardware acceleration not enabled" and press **Fix**. A UAC prompt appears and ApkStart enables WHPX. If that is not possible, it installs AEHD instead. For the Store version, which cannot elevate itself, the Fix button opens the Windows Features dialog: tick "Windows Hypervisor Platform" and restart once. You can also run this in an administrator PowerShell:

```powershell
dism /online /enable-feature /featurename:HypervisorPlatform /all /norestart
dism /online /enable-feature /featurename:VirtualMachinePlatform /all /norestart
```

Do not enable only "Virtual Machine Platform". The README says that is the WSL2 feature, while the emulator needs "Windows Hypervisor Platform". Without acceleration Android still runs in software mode, but booting can take minutes.

## Step 5: Install your first APK

1. Register the file association with `npm run assoc:on` if you build from source, or use the system-integration setting in the app. The association is written under the current user and needs no admin rights.
2. Double-click an `.apk` file, or press **Install APK** in ApkStart, or run `ApkStart.exe path\to\app.apk`.
3. ApkStart parses the APK, installs it and creates a desktop and Start menu shortcut with the app's own icon.
4. Double-click the shortcut. The app opens in its own window. Press **F11** to switch between full-screen and window mode.

## Optional: switch the interface to English

Open **Settings, then Interface Language, then English**. The interface changes at once. The built-in manual is still Chinese only.

## Update, uninstall and build from source

- **Update:** use **Settings, then Software Update, then Check for updates**, or the tray menu. ApkStart picks the faster of GitHub and Gitee. Updating the portable build does not remove the runtime, installed apps or snapshots.
- **Uninstall:** the manual has a section on uninstalling installed, Store and portable versions, including leftover data folders. The data lives under `%APPDATA%\apkstart`.
- **Build from source:** requires Node.js. Run `npm install`, `npm start` to deploy the runtime and `npm run pack` for a portable build.

## Troubleshooting

### Android never finishes booting

Check hardware acceleration first. Without WHPX or AEHD, booting takes minutes. Use the self-check in Settings.

### "Hardware acceleration not enabled"

Follow Step 4 and restart Windows if you enabled WHPX.

### Shortcuts show the wrong icon

Go to **Settings, then System Integration, then Rebuild Shortcuts**. The README says moving the portable folder breaks the paths stored in shortcuts.

### An app fails to install with INSTALL_FAILED_VERSION_DOWNGRADE

Since 0.6.7 ApkStart retries with the downgrade flag. If it still fails, uninstall the old version first or install a higher one.

### adb devices shows nothing

ApkStart runs adb on its own port, **5044**, separate from your own adb on 5037. In PowerShell set `$env:ANDROID_ADB_SERVER_PORT = 5044` and run `adb devices`. Do not run `adb connect` on port 5555.

### The window is missing after pressing F11

This was fixed in v0.6.7 for independent-window mode. Update to the latest version.

### An app that only has ARM libraries will not run

Turn on "ARM compatibility mode" in the settings. Some apps with strong anti-emulator checks may still fail.

### Where do I report a problem?

Use the [issues page](https://github.com/RoutineMiku/apkstart/issues). In the app you can export a diagnostic report from the settings.
