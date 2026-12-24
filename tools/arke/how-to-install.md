---
title: "How to Install Arke on Windows (Installer, Portable, Scoop)"
description: "Install Arke v0.15.0 on Windows 10/11: choose x64 or ARM64, run the installer, portable exe or Scoop, verify the download and fix SmartScreen."
---

# How to install Arke

Arke installs three ways: a normal installer, a single portable exe, or Scoop. All of them give you the same Arke with the same features and updates, according to the project's [README](https://github.com/Koimsurai/Arke#install). This guide covers the Windows build, v0.15.0. Toolbit is not affiliated with Arke or its author.

## Requirements

- **Windows 10 version 1809, Windows Server 2019 or later**, including Windows 11.
- **An x64 or ARM64 PC.** Most PCs are x64. If you are not sure, Settings, System, About shows "System type".
- **No administrator rights are needed to start Arke.** The README says Arke never asks for them on first start.
- About 20 to 70 MB of disk space for the download itself.

## Step 1: Download from the official source

Use the download button on the [Arke page](/arke) or open the [latest release](https://github.com/Koimsurai/Arke/releases/latest) on GitHub. The README says Arke is published only on GitHub Releases and through its Scoop bucket, with a mirror on SourceForge, and warns that other download sites serve files that do not match the official releases.

| | x64 | ARM64 |
|---|---|---|
| Installer | `arke-0.15.0-setup.exe` | `arke-0.15.0-arm64-setup.exe` |
| Portable | `arke-0.15.0.exe` | `arke-0.15.0-arm64.exe` |

## Step 2: Verify the file (optional)

Each release file has a `.sha256` companion with its checksum. In PowerShell, compare it with your download:

```powershell
Get-FileHash .\arke-0.15.0-setup.exe -Algorithm SHA256
```

The README also says `gh attestation verify arke-<version>.exe -R Koimsurai/Arke` confirms that an exe was built by the repository's release workflow. This needs the GitHub CLI.

## Install with the installer

1. Run `arke-0.15.0-setup.exe`.
2. Choose whether to install for your account only, which needs no administrator approval, or for all users.
3. Finish the wizard and open Arke from the Start menu.

The installer adds Arke to the Start menu and to Settings, Apps, so you can remove it there later.

## Use the portable exe

Save `arke-0.15.0.exe` in any folder, for example a USB drive or `C:\Tools`, and double-click it. Nothing is installed. To remove a portable Arke, open Settings, About and updates, and choose **Remove Arke from this PC**.

## Install with Scoop

If you use [Scoop](https://scoop.sh), run these commands. The README says Scoop then keeps Arke up to date:

```bash
scoop bucket add arke https://github.com/Koimsurai/scoop-bucket
scoop install arke/arke
```

## First start

Open a folder and try the basics:

- Press **Space** on a file for Quick Look.
- Press **Ctrl+F** to search the current folder, or search the whole computer from the same box.
- Drag a folder onto the split button to open a second pane.

Every shortcut can be changed in the settings. By default Arke does not replace File Explorer. The optional setting **Open folders in Arke** makes Arke open folders instead, and the project says the registry change is undone when you turn it off.

## Updates

Arke checks GitHub for a new version about once an hour and installs only files signed with its own key, according to the README. You can turn the check off. With Scoop, update through Scoop as usual.

## Uninstall

- **Installer build:** Settings, Apps, or Settings in Arke, About and updates, **Remove Arke from this PC**.
- **Portable build:** the same Remove button inside Arke.
- **Scoop:** `scoop uninstall arke`.

The project documents every registry key and file it can write on its "What Arke changes on your system" page.

## Troubleshooting

### SmartScreen says Windows protected your PC

The exes are not code-signed for Windows, and a new unsigned exe has no reputation with SmartScreen. The README says SmartScreen may ask for confirmation the first time. If the file came from the official GitHub release and the checksum matches, choose More info, then Run anyway.

### My antivirus blocks Arke after an update

The README says some antivirus software blocks each new version until you allow it. If it stops a new version after an update, Arke puts the version you had back and says so. Allow `arke.exe` in your antivirus and update again.

### Win+E still opens File Explorer

On some PCs Windows sends Win+E and the taskbar's File Explorer icon straight to File Explorer. Keep **Settings, General, Keep running after closing windows** on, so Arke can catch Win+E while it runs. Unpin File Explorer from the taskbar and pin Arke instead.

### Folders open in File Explorer when a tab add-on is installed

Tab add-ons such as QTTabBar move each new File Explorer window into a tab, so Arke never sees a window to take over. Use one of them, either by turning off the add-on's option or by turning off **Open folders in Arke**.

### A phone or camera will not take files

Some devices are read-only over USB, such as iPhones, most cameras and locked memory cards. On an Android phone, pick **File transfer** in the USB notification and unlock the phone.

### Arke will not start

The log is at `%LOCALAPPDATA%\Arke\arke.log`. Attach it when you report a problem. **Settings, About and updates, Report a problem** fills in an issue with your versions and settings, and you see the exact text before anything is sent. The [issues page](https://github.com/Koimsurai/Arke/issues) also takes questions.

### Is the download genuine?

Only files from the official GitHub releases, the Scoop bucket and the SourceForge mirror are Arke's. The README names two look-alike sites that serve malware, so check the repository owner (`Koimsurai`) before you run anything.

## Other platforms

A Linux preview exists with the release candidates, installed with a script from the release page, and macOS is planned later. See the [Arke page](/arke) for what the Windows build offers, or browse more [system utilities](/system-utilities).
