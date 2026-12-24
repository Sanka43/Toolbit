---
title: How to Install PCL CE on Windows (x64 and ARM64)
description: Download PCL CE from GitHub, install the .NET 10 Runtime, choose x64 or ARM64, run the launcher and fix common start-up problems on Windows.
---

# How to install PCL CE on Windows

PCL CE (PCL Community Edition) is a community-developed Minecraft launcher. The GitHub release is a single program file, so there is no installer wizard. This guide shows how to pick the right file, what to install first, how to run it and what to check if it does not start. The facts about supported systems come from the project README and the v2.15.1 release (20 October 2026). The Windows screens and menu names are general guidance and may differ on your PC.

PCL CE is a community project and is not affiliated with Mojang Studios, Microsoft or Minecraft.

## Before you start

1. Check your Windows version. The README gives full support to Windows 10 21H2 / 22H2, Windows 11 24H2 / 25H2 and newer, and Windows Server 2022 and newer. Windows 10 1607 and 1809 Enterprise builds have limited support, and Windows 8.x, 7 and older are not supported.
2. Check your processor type. Press the Windows key, type "About your PC" and open it, then read System type. "x64-based processor" means the x64 file. "ARM-based processor" means the ARM64 file.
3. Install the .NET 10 Runtime. The README lists it as a requirement on every supported platform, and links it at get.dot.net/10, the official .NET download address. Use the desktop runtime or the runtime the page offers for Windows.
4. Keep the latest version. The README says the community supports only the latest launcher version.
5. Pick a folder you will keep, such as a new folder in your Documents. The launcher is one file, so a dedicated folder keeps it tidy.

| Your PC | File to download | Size |
| --- | --- | --- |
| Standard 64-bit Windows (Intel or AMD) | `PCL2_CE_Release_x64.exe` | about 22 MiB |
| Windows on ARM | `PCL2_CE_Release_ARM64.exe` | about 22 MiB |

## Install on Windows

### Option 1: Download the x64 file from this page

1. Use the download button on this page. It downloads `PCL2_CE_Release_x64.exe` from the project's GitHub release.
2. Move the file to your chosen folder.
3. Double-click it to run.

### Option 2: Choose the file on GitHub

1. Open the project's latest release on GitHub. The README links to it as the community edition download.
2. Under Assets, choose `PCL2_CE_Release_x64.exe` or `PCL2_CE_Release_ARM64.exe`.
3. Ignore the `.sigstore.json` files unless you want to verify the download (see below).
4. Save the file in your chosen folder and run it.

### Windows security prompts

Windows may show a SmartScreen or "unknown publisher" warning for a program downloaded from the internet. That is general Windows behaviour for new or uncommon files. Only continue if you downloaded the file from the project's GitHub release and the file name and size match the release page.

## Verify the download

Each program on the release page has a matching `.sigstore.json` file, which is a Sigstore bundle. Sigstore is a public signing system, and the bundle lets someone check who published the file. Verification needs Sigstore tools, and the README does not describe the steps, so follow the Sigstore documentation if you want to do it. At minimum, compare the file size with the release page: x64 is 23,486,024 bytes and ARM64 is 23,133,776 bytes.

## First run

1. Run the program. If Windows says the .NET Runtime is missing, install the .NET 10 Runtime and run it again.
2. Follow what the launcher shows on screen. This guide does not describe its menus, because the README does not document them. Look for in-app help and the project's wiki.
3. Keep the program file in the same folder from now on, so it can find its own settings.
4. Report problems on the PCL CE issues page, not the official PCL repository.

## Other systems

The README includes support tables for Linux and macOS, but the files on the latest release are Windows executables. Linux and macOS users should check the repository's releases and wiki for what exists now. For reference, the README says Linux needs the .NET 10 Runtime and an X11 desktop on common glibc distributions (Wayland is experimental, and can be tried with the setting `PCL_USE_WAYLAND=1`), and that Alpine and other musl distributions are not supported. For macOS it lists macOS 15 and newer as supported and macOS 12 to 14 as limited. Do not rely on these tables until you have found a release file for your system.

## Updating

The README says the community supports only the latest launcher version, so update when a new release appears. Download the new file from the releases page and put it in your PCL CE folder, then run it. Keep the old file until the new one starts correctly. Check the release notes for any change that affects your settings.

## Uninstalling

There is no installer, so there is nothing to uninstall in Windows Settings. Close the launcher and delete the file and the folder you made for it. The launcher may keep its own data elsewhere, and the README does not say where, so look in the folder you used and in your user profile before you delete anything you want to keep, such as game files or backups.

## Troubleshooting

- **Windows says the app cannot start or a runtime is missing:** install the .NET 10 Runtime from get.dot.net/10 and try again.
- **The wrong file for your PC:** if x64 will not run, check System type in About your PC and use the ARM64 file on ARM devices.
- **Windows is too old:** the README says Windows 8.x, 7 and older are not supported and may not even start. Upgrade Windows.
- **A feature does not work on limited-support Windows:** the README says limited-support platforms may not have every feature working, and you may need a fully supported version for further help.
- **Windows blocks the file:** check that the file came from the project's GitHub release and matches its size, then use the Windows prompt options to run it.
- **You found a bug:** update to the latest release, then open an issue on the PCL CE repository. The README asks you not to use the official PCL repository for community edition problems.
- **You want to ask people:** the README lists developer and user chat groups on QQ, plus a Telegram link for the developer group.

If you are still stuck, read the project wiki, which the README links for the contributing guide, or open an issue.
