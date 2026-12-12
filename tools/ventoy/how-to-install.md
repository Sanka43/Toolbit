---
title: "How to Install Ventoy on a USB Drive (Windows and Linux)"
description: "Install Ventoy to a USB drive from Windows or Linux, copy ISO files onto it and boot from the menu. Includes the warning about drive erasure."
---

# How to install Ventoy

These steps use version 1.1.19. Download from the [official GitHub releases page](https://github.com/ventoy/Ventoy/releases/latest) or [ventoy.net](https://www.ventoy.net). The project's own guide is at [ventoy.net/en/doc_start.html](https://www.ventoy.net/en/doc_start.html).

## Before you start

**Installing Ventoy erases the USB drive.** Copy any files you need off it first, and double-check which drive you select.

You need a USB drive (the README says SSD, NVMe, local disk and SD card also work) and the image files you want to boot.

## Windows

1. Download `ventoy-1.1.19-windows.zip` and extract it.
2. Plug in the USB drive.
3. Run the Ventoy2Disk program from the extracted folder.
4. Choose your drive in the device list. Check the name and size.
5. Click **Install** and confirm the warning that the drive will be formatted.

## Linux

1. Download `ventoy-1.1.19-linux.tar.gz`.
2. Extract it:

```bash
tar -xzf ventoy-1.1.19-linux.tar.gz
```

3. Run the installer script from the extracted folder as root, with your drive as the target. Replace `/dev/sdX` with your USB device, and check it with `lsblk` first:

```bash
sudo sh Ventoy2Disk.sh -i /dev/sdX
```

The script wipes that device. The project's guide covers the options and the optional graphical front end.

## macOS and other systems

There is no macOS release. You can also download `ventoy-1.1.19-livecd.iso`, a live CD image for preparing a drive on a PC that has no other system available.

## Use it

1. Copy your ISO, WIM, IMG, VHD(x) or EFI files onto the USB drive like normal files.
2. Boot the target PC from the USB drive. Use the boot menu key or BIOS settings.
3. Pick an image from the Ventoy menu.

To upgrade Ventoy later, use the update option in the same tool. The README says your data is kept during an upgrade.

## Troubleshooting

- If the PC does not boot from the drive, check the boot order, or try Legacy BIOS versus UEFI mode.
- With Secure Boot on, follow the project's [Secure Boot guide](https://www.ventoy.net/en/doc_secure.html).
- Ventoy lists tested images at [ventoy.net/en/isolist.html](https://www.ventoy.net/en/isolist.html). If an image fails, search the [GitHub issues](https://github.com/ventoy/Ventoy/issues).

Back to the [Ventoy overview](/ventoy).
