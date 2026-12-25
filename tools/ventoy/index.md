---
title: "Ventoy: Free Multi-Boot USB Drive Creator"
description: "Download Ventoy, a free open-source tool for Windows and Linux that makes one USB drive boot many ISO, WIM, IMG, VHD(x) and EFI files."
---

# Ventoy

Ventoy is an open-source tool that turns a USB drive into a boot menu. You install it on the drive once, then copy ISO, WIM, IMG, VHD(x) and EFI files onto the drive like normal files and pick one at boot. It is developed by the [Ventoy project](https://github.com/ventoy/Ventoy). This page describes version 1.1.19. Toolbit is not affiliated with or endorsed by the Ventoy project. The official source is the [Ventoy GitHub repository](https://github.com/ventoy/Ventoy), and the official site is [ventoy.net](https://www.ventoy.net).

**Warning:** installing Ventoy on a drive erases the whole drive. Copy off anything you want to keep before you install it.

## What Ventoy does

- **Boots image files directly.** You do not have to extract or reformat for each image. Copy more files and they appear in the menu.
- **Handles many systems.** The README says 1300+ ISO files have been tested and that more than 90% of the distributions on DistroWatch are supported.
- **Covers old and new PCs.** Legacy BIOS, IA32 UEFI, x86_64 UEFI, ARM64 UEFI and MIPS64EL UEFI are supported, with MBR and GPT partition styles.
- **Supports UEFI Secure Boot** on IA32 and x86_64.
- **Supports large files and several file systems,** including ISO files over 4 GB and FAT32, exFAT, NTFS, UDF, XFS, Btrfs and Ext2/3/4 for the main partition.
- **Upgrades without data loss.** The README says data is not touched when you upgrade Ventoy on a drive. A fresh install is what erases it.
- **Offers extras** such as Linux persistence, Windows and Linux auto-installation, password protection and menu themes.

## Who it is for

Ventoy suits anyone who keeps several operating system installers or rescue tools and wants one USB drive for all of them.

## Downloads and platforms

The official builds for version 1.1.19 are on GitHub releases.

| Platform | Files |
| --- | --- |
| Windows | `ventoy-1.1.19-windows.zip` |
| Linux | `ventoy-1.1.19-linux.tar.gz` |
| Live CD (any PC) | `ventoy-1.1.19-livecd.iso` |

There is no macOS build. The [installation guide](/ventoy/how-to-install) has the steps. To keep changes on a live Linux USB between boots, see [Ventoy persistence: setup and common mistakes](/blog/ventoy-persistence-setup-and-common-mistakes).

## Frequently asked questions

### Will Ventoy erase my USB drive?

Yes, the first install formats the drive. After that you can add and remove image files freely, and the README says upgrading Ventoy keeps your files.

### Is Ventoy free?

Yes. The README describes it as 100% open source.

### Can I still use the drive for normal files?

Yes. The README lists normal USB use as unaffected. Image files and other files live in the same large partition.

### Does it work on a Mac?

There is no macOS build in the release. Use a Windows or Linux PC, or boot the live CD image, to prepare the drive.

### Does it work with Secure Boot?

Yes for IA32 and x86_64 UEFI, according to the README. The project documents the setup at [ventoy.net/en/doc_secure.html](https://www.ventoy.net/en/doc_secure.html).
