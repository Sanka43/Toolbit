---
title: "How to Install Magisk on Android"
description: "Install Magisk by patching your boot, init_boot or recovery image with the Magisk app and flashing it with fastboot. Samsung notes, how to check it worked, and how to uninstall."
---

# How to install Magisk

These steps follow the [official installation instructions](https://topjohnwu.github.io/Magisk/install.html) for version 31.1. Exact steps depend on your device, so keep that page open. Download the app only from the [official GitHub releases page](https://github.com/topjohnwu/Magisk/releases).

## Before you start

- An **unlocked bootloader**. Unlocking usually erases the phone, so back it up first.
- A computer with Android platform tools, and some practice with `adb` and `fastboot`.
- The stock firmware for your exact device and build. Magisk can read an OTA `.zip`, a `payload.bin` or a factory image `.zip`.
- If you also want a custom kernel, install it after Magisk.

Never flash a patched image that someone else shared, or one patched on another phone, even the same model.

## Android

1. Download `Magisk-v31.1.apk` and install it on the phone (allow installing from unknown sources when asked).
2. Open Magisk and look at **Ramdisk** on the home screen. It shows whether the boot partition has a ramdisk:
   - **Yes:** you will patch `boot.img`, `init_boot.img` or `vendor_boot.img`, whichever holds the ramdisk on your device.
   - **No:** you need the "Magisk in Recovery" method and will patch `recovery.img`.
3. Copy that image (or the whole firmware file) from your firmware to the phone.
4. In Magisk, tap **Install** on the Magisk card. Tick **Recovery Mode** only if you are patching a recovery image. Choose **Select and Patch a File** and pick the image.
5. Copy the result to your computer with `adb pull /sdcard/Download/magisk_patched-<version>_<random>.img`. Avoid MTP file copying, which can corrupt large files.
6. Reboot to the bootloader and flash it to the matching partition, for example `fastboot flash init_boot magisk_patched.img` or `fastboot flash boot magisk_patched.img`.
7. Reboot.

With Magisk in Recovery, root is active only when you boot through the recovery key combination, and you cannot use a custom recovery to install or update Magisk.

## Check it worked

Open the Magisk app after the reboot. If it asks for an environment fix, tap it and let the phone restart once more. The **Magisk** card should then show an installed version instead of "N/A".

## Samsung devices

- Installing Magisk trips the **Knox warranty bit**, which cannot be reset.
- The first install needs a full data wipe.
- Check that OEM Lock is off and **KnoxGuard** is not active first. With KnoxGuard active, Magisk will not install or run whether or not the bootloader is unlocked.
- Once rooted, never flash the stock `boot`, `init_boot`, `recovery` or `vbmeta` back on its own.

The official guide has the full Samsung procedure (patching the AP file and flashing with Odin).

## Troubleshooting

- **Phone will not boot after flashing:** flash the original stock image for that same partition back with `fastboot`. More causes are in [Fix a Magisk bootloop or root not working](/blog/fix-magisk-bootloop-and-root-not-working).
- **MediaTek device locks the boot partition:** patch the boot image and flash it with `fastboot` or a custom recovery.
- **Some devices need verified boot turned off:** the guide flashes `vbmeta` with `--disable-verity --disable-verification`. This can wipe your data.
- **Reporting a bug:** install the debug build from the release and include the logs the README asks for.

## Uninstall

The easiest way is from the Magisk app: tap **Uninstall Magisk** and choose to restore images and remove it. If you installed through a custom recovery, rename the APK to `uninstall.zip` and flash it there.
