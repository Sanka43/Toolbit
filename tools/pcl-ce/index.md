---
title: PCL CE: Community Minecraft Launcher for Windows
description: PCL CE is a free community edition of the PCL Minecraft launcher with extra features. See supported systems, licence terms, files and how to download it.
---

# PCL CE

PCL CE (PCL Community Edition) is a community-developed Minecraft launcher for Windows, built on the open-source code of PCL (Plain Craft Launcher). According to its README, it is a "secondary development" based on PCL's open-source code and includes features and improvements that the main PCL line has not made yet. The latest GitHub release is v2.15.1, published on 20 October 2026, with Windows builds for x64 and ARM64.

The short answer for most people: download `PCL2_CE_Release_x64.exe` (about 22 MiB) from this page if you use a standard 64-bit Windows PC, install the .NET 10 Runtime if Windows asks for it, and run the file. Use the ARM64 file on Windows on ARM devices.

PCL CE is an independent community project. It is not made by, endorsed by or affiliated with Mojang Studios, Microsoft or Minecraft, and Toolbit is not affiliated with it either. Minecraft is a trademark of its respective owners.

## What PCL CE is

The README opens with one idea: PCL CE is a community version made by developing further on PCL's open-source code. It adds features and improvements that the upstream "main line" has not built. The README also points out two things you should know before reporting a problem:

- The community edition's version numbers do not strictly correspond to the main line's numbers.
- Please do not report community edition problems to the official PCL repository. Use the PCL CE issue tracker instead.

The README links the upstream repository (`Meloong-Git/PCL`), a download link to the latest release, an issue form and a contributing guide on the project wiki. It also lists chat groups for developers and users, hosted on QQ, with a Telegram link for the developer group.

## Supported systems

The README includes support tables with three levels. "Full support" means the community will try to help, provided you use the latest version. "Limited support" means the platform usually runs but not every feature is guaranteed, and you may need to move to a fully supported platform to get more help. "Not supported" means it will mostly not work and may not even start.

### Windows

| Windows version | Architecture | Support |
| --- | --- | --- |
| Windows 11 24H2 (Enterprise or LTSC) or 25H2 and newer | x64, ARM64 | Full |
| Windows 10 21H2 / 22H2 | x64, ARM64 | Full |
| Windows Server 2022 (build 20348) and newer | x64, ARM64 | Full |
| Windows 10 1607 (Enterprise) / 1809 (Enterprise) | x64 | Limited |
| Other Windows 11 / 10 / Server builds, Windows 8.x, Windows 7 or older | none | Not supported |

All supported Windows versions need the .NET 10 Runtime. The README adds that Insider Preview builds within their support period are usually fully supported too, though some features may not work.

### Linux and macOS

The README also lists support for Linux and macOS. For Linux it names common glibc desktop distributions (Ubuntu 22.04 and newer, Fedora 43 and newer, Arch Linux and similar) on x64 and ARM64, with the .NET 10 Runtime and an X11 desktop (Wayland is experimental). Alpine and other musl distributions are not supported. For macOS it lists macOS 15 Sequoia and newer as supported, macOS 12 to 14 as limited and macOS 11 and older as not supported.

The files attached to the latest release (v2.15.1) are Windows executables only. If you want Linux or macOS, check the repository's releases and wiki for what is available before relying on the README table. Toolbit lists this tool for Windows because those are the files it can link to.

## Licence

PCL CE uses two licences, according to the README:

- The `PCL.Launcher/` and `PCL.Launcher.Core/` folders use a custom licence (the "PCL Limited Distribution License", written in Chinese in the repository).
- Every other folder uses the Apache License 2.0.

In plain terms, the custom licence text says that you may store, mirror, back up, upload, download, publicly provide and redistribute unmodified copies of the software, as long as you do not charge for it. A companion fair-use guide in the same file sets naming and attribution rules for people who build on the code. Read the licence file in the repository for the exact wording. This summary is not legal advice.

## Which file should I download?

The v2.15.1 release carries two programs:

| File | Size | Use it on |
| --- | --- | --- |
| `PCL2_CE_Release_x64.exe` | about 22 MiB | Standard 64-bit Windows PCs |
| `PCL2_CE_Release_ARM64.exe` | about 22 MiB | Windows on ARM devices |

Each file has a matching `.sigstore.json` file on the releases page. The download button on this page uses the x64 file. If you are not sure which one you need, open Settings, System, About in Windows and read the System type line.

## System requirements

| Item | Requirement (from the README) |
| --- | --- |
| Operating system | Windows 10 21H2 / 22H2, Windows 11 24H2 / 25H2 or newer, Windows Server 2022 or newer for full support |
| Architecture | x64 or ARM64 |
| Runtime | .NET 10 Runtime |
| Cost | Free to download |

The README gives no memory or disk figures. The games you launch have their own requirements.

## Limits and things to know

- Community support only. The README says the community supports only the latest launcher version, and that problems caused by an incomplete system may require a Windows upgrade.
- Limited and unsupported systems may run, but you may meet more problems.
- This page covers the launcher only. The README says nothing about game licences, so check Minecraft's own terms and how to get the game from its official owners.
- The custom licence limits how builds can be redistributed. Do not charge for copies.
- Toolbit hosts no files and has not tested this launcher with any game or mod.

## Where to get help

Use the GitHub issues page for PCL CE and the groups listed in the README. For setup steps, read the [install guide](/pcl-ce/how-to-install).

## FAQ

### What is PCL CE?

PCL CE is a community edition of the PCL Minecraft launcher. It is based on PCL's open-source code and adds features the main line does not have yet.

### Is PCL CE official PCL or made by Mojang?

No. It is a community project built on PCL's open-source code. It is not made by Mojang Studios or Microsoft, and the README tells you not to report its problems to the official PCL repository.

### Is PCL CE free?

The files on the GitHub release are free to download. The custom licence allows redistribution of unmodified copies only when no fee is charged.

### Which Windows versions does PCL CE support?

Full support covers Windows 10 21H2 / 22H2, Windows 11 24H2 / 25H2 and newer, and Windows Server 2022 and newer. Windows 10 1607 and 1809 Enterprise builds have limited support. Windows 8.x, 7 and older are not supported.

### Do I need .NET to run PCL CE?

Yes. The README lists the .NET 10 Runtime as a requirement for all supported systems.

### Which file should I download, x64 or ARM64?

Use x64 on standard 64-bit Windows PCs and ARM64 on Windows on ARM devices.

### Does PCL CE run on Linux or macOS?

The README lists support tiers for both, but the latest release has only Windows files. Check the repository before planning on Linux or macOS.

### Which licence does PCL CE use?

Two: a custom PCL licence for the launcher folders and Apache License 2.0 for everything else.

### Where do I report problems?

On the PCL CE GitHub issue tracker, not the official PCL repository.

### Why is the version number different from PCL?

The README says the community edition's version numbers do not strictly correspond to the main line.
