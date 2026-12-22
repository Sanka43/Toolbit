---
title: "Ventoy Secure Boot and \"Not Booting\" Fixes"
meta_title: "Ventoy Secure Boot and Not Booting Fixes"
description: "Ventoy not booting or blocked by Secure Boot? Enroll the key, check the UEFI option, update safely and know when to disable Secure Boot."
excerpt: "Ventoy can boot with Secure Boot on, but some computers need a one-time key enrollment or a firmware option. Here is what the official guide says."
published_at: 2026-12-22
updated_at: 2026-12-22
tool: ventoy
---

Ventoy can boot with Secure Boot turned on, but a computer may need a one-time key enrollment or a firmware setting first. If the blue enrollment screen does not appear, or you get an error screen, you will usually have to turn Secure Boot off for that computer.

This guide is compiled from the official Ventoy documentation: [Get started](https://www.ventoy.net/en/doc_start.html) and [About Secure Boot in UEFI mode](https://www.ventoy.net/en/doc_secure.html). We have not tested Secure Boot on specific hardware. For installing Ventoy itself, see [how to install Ventoy](/ventoy/how-to-install). The [Ventoy page](/ventoy) lists the current release.

## How Secure Boot works with Ventoy

Secure Boot is a firmware feature that only starts software the computer trusts. Ventoy's documentation says:

- Secure Boot support has been included by default since Ventoy 1.0.76.
- The Windows installer has an **Option → Secure Boot Support** menu entry. The Linux script has a `-s` option, which the documentation says is off by default.
- In theory, Ventoy can boot whether Secure Boot is on or off in the firmware.
- If Secure Boot is on, a blue screen should appear the first time you boot Ventoy on that computer, and you follow the on-screen guide to enroll a key.

Two details the documentation stresses:

- Key enrollment is **once per computer**, the first time you boot Ventoy there.
- **Since Ventoy 1.1.13**, you need to enroll a new key because of the UEFI CA 2023 change. If you enrolled an older key before, enroll again.

The step-by-step enrollment screens are in the official [Secure Boot guide](https://www.ventoy.net/en/doc_secure.html). Follow that page for your Ventoy version, since the screens come from your computer's firmware and differ by maker.

## Check this firmware option first

The documentation says that on some computers you must turn on **Allow Microsoft 3rd Party UEFI CA** in the UEFI firmware settings for Ventoy to boot. Open your firmware setup, look for that option under the Secure Boot settings, enable it and save.

## Ventoy's default bypasses Secure Boot checks

The documentation says that by default Ventoy's policy fully bypasses Secure Boot, which means all EFI files can be booted without any check. If you want Ventoy to follow the UEFI Secure Boot policy instead, the documentation points to Ventoy's Global Control Plugin settings, described on its Secure Boot Policy page.

That matters for your decision. The default makes ISOs easy to boot, but it does not give you the same protection as a strict Secure Boot setup.

## If you see an error screen

The documentation says that if you get some error screen instead of the expected blue screen, for example a message from the firmware maker, the Secure Boot method does not work with your machine. Its advice is to turn off the Secure Boot option in the installer and disable Secure Boot in the firmware.

If you only need to use the drive occasionally, turning Secure Boot off in the firmware for that session is the simplest path. Turn it back on afterwards.

## When Ventoy2Disk fails

The docs have a dedicated page for when the Windows installer fails to install or update. Use it before reformatting anything. The documentation also mentions a Ventoy LiveCD for when `Ventoy2Disk.exe` keeps failing.

## Installing again versus updating

Installing formats the drive and removes all data, according to the documentation. Updating is a separate option (`-u` in the Linux script, **Update** in Windows). Use the update option when you only want a newer Ventoy. The partition style choice (MBR or GPT) applies only to installation and is ignored during an update. Back up anything important either way.

On Linux, the documentation's script options also include `-r` to leave free space at the end of the disk, `-g` for GPT and `-L` to set the label of the main partition.

## Using the rest of the drive

After installation the drive has two partitions, per the documentation. The first is formatted as exFAT by default, and you copy ISO files there. You can reformat it manually with other file systems such as NTFS, FAT32, UDF, XFS or ext2/3/4. The documentation also says you can use it as a plain drive for storing files.

## Persistence

Ventoy has a persistence plugin for Linux live ISOs, but we could not load its official page while writing this guide, so we are not describing the setup here. See the Persistence Plugin entry in the Ventoy documentation menu.

## Frequently asked questions

### Does Ventoy work with Secure Boot?

Yes, with a one-time key enrollment on each computer. Some computers also need the Microsoft third-party UEFI CA option turned on. See the [Ventoy page](/ventoy) for platforms.

### Will updating erase my ISOs?

The update option is designed to keep your files, per the documentation. A fresh install formats the drive. Back up before either.

### Why does an ISO not boot?

The Secure Boot method may not suit your computer, or the ISO may not work with Ventoy's boot modes. Test the ISO on another computer. If you only need to write a single image, [Etcher](/etcher) is another route.

### Can I use the rest of the drive for files?

Yes. The documentation says the drive can double as a normal storage drive without affecting Ventoy.

---

*Toolbit is not affiliated with or endorsed by the Ventoy project.*
