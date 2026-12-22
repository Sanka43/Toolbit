---
title: "Magisk Bootloop or Root Not Working? Recovery Steps Before You Wipe Data"
meta_title: "Magisk Bootloop and Root Not Working: Fixes"
description: "Stuck in a bootloop after Magisk, or root not showing? Learn how to disable modules, use Safe Mode and what to check before you wipe your phone."
excerpt: "A bad module is the most common cause of a Magisk bootloop, and Magisk has built-in recovery for it. Here are the documented steps, from least to most drastic."
published_at: 2026-12-22
updated_at: 2026-12-22
tool: magisk
---

If your phone loops on the boot logo after a Magisk module, the fix is usually to disable the modules, not to wipe the phone. Magisk's own FAQ describes three ways to do that: let automatic Safe Mode trigger, run one command over ADB, or use a key combination at boot.

This guide is compiled from the official Magisk [FAQ](https://topjohnwu.github.io/Magisk/faq.html) and [installation guide](https://topjohnwu.github.io/Magisk/install.html), version 31.1 at the time of writing. We have not run these steps on a device, and phones differ a lot. If you have not rooted yet, start with [how to install Magisk](/magisk/how-to-install). The [Magisk page](/magisk) has the download and current release.

## Before you change anything

Rooting carries real risk. Back up what you can reach, and read the points below before you try a recovery.

- The official guide says installing Magisk on a **Samsung** device trips the Knox warranty bit, which is not reversible, and that a first install needs a full data wipe.
- It also warns never to flash a patched boot image from another device or another person, even with the same model. Patch the image on the phone you are rooting.

## Bootloop after installing a module

Magisk has built-in bootloop protection. According to the FAQ, if the device fails to finish booting twice in a row, Magisk enters **Safe Mode** on the next boot. That disables all modules and Zygisk so the phone can start normally.

If automatic recovery does not kick in, the FAQ gives these options:

1. **ADB.** If USB debugging was already on and `adb devices` lists your phone, open an ADB shell and run `magisk --remove-modules`. This removes all modules and reboots the device.
2. **Magisk app.** If Android still boots, open the Magisk app, use the power icon on the Home screen and choose Safe Mode, then reboot.
3. **Key combination.** If USB debugging was off and the phone will not boot, use the volume key at boot. Magisk checks for the key earlier than Android does, so timing guides written for Android's own Safe Mode may be too late.

The FAQ describes the timing like this:

| What you do | What happens |
| --- | --- |
| Press volume down a few seconds before the boot animation and release it when the animation appears | Magisk Safe Mode only. Modules are disabled and Android Safe Mode is not triggered. |
| Press volume down a few seconds before the animation and hold it until the system boots | Both Magisk Safe Mode and Android Safe Mode. Modules are disabled after you boot normally again. |
| Press it when the animated logo is already showing | May trigger Android Safe Mode without disabling modules. |

Once the phone boots with modules off, open the Magisk app, remove the module that caused the problem and reboot.

## Bootloop after patching the boot image

The FAQ covers modules only. For a loop right after flashing a patched image, the installation guide has these checks:

- Make sure you patched the right partition. Devices with boot ramdisk need the image that contains it (`boot.img`, `init_boot.img` or `vendor_boot.img`), and devices without it need `recovery.img`. The Magisk app shows the Ramdisk result on its Home screen.
- Make sure the image came from the same firmware build that is on the phone.
- On devices with a separate `vbmeta` partition, the guide lists an optional `fastboot flash vbmeta --disable-verity --disable-verification vbmeta.img` step. It notes this may wipe your data.

If you cannot recover, the way back is to flash the stock image for your exact firmware again with `fastboot`. This is general fastboot practice, not a step spelled out in the Magisk FAQ.

**Samsung is different.** The official guide says never to restore the `boot`, `init_boot`, `recovery` or `vbmeta` partitions to stock on those devices, because it can brick the phone and the only recovery is a full firmware restore with a data wipe.

## Root not detected or apps detect root

- **Magisk shows as not installed.** The app cannot find a working install. Re-check which partition you patched and flashed, using the Ramdisk line in the app.
- **Apps detect root.** The FAQ says Magisk no longer handles root hiding. It points to separate Magisk or Zygisk modules for that. We have not tested any of them, so we do not promise that a banking or payment app will work.

## When a factory reset is unavoidable

The installation guide describes a data wipe as the last-resort recovery on Samsung phones and for some `vbmeta` changes. Before you get there, try Safe Mode and `magisk --remove-modules`, since both leave your data alone.

## Preventing the next bootloop

- Turn on USB debugging before you experiment with modules, so the ADB recovery works.
- Add one module at a time and reboot after each.
- Keep your device's stock firmware image on your computer.

## FAQ

### How do I get out of a Magisk bootloop?

Wait for automatic Safe Mode after two failed boots, or run `magisk --remove-modules` over ADB, or use the Safe Mode option in the Magisk app if Android still starts.

### Does rooting void the warranty?

Policies vary by maker. The Magisk guide says Samsung's Knox warranty bit is tripped by installing Magisk and cannot be reset. Check your manufacturer's terms.

### Will Magisk pass Play Integrity?

The FAQ does not say. It states that root hiding is no longer part of Magisk and is done by third-party modules, so results depend on those and on your device.

### Is it safe to flash a patched boot image from the internet?

No. The official guide warns against flashing an image patched by someone else or on another device.

---

*Toolbit is not affiliated with or endorsed by the Magisk project or its developer.*
