---
title: "How to Use iloader to Install SideStore on iPhone (and Fix Errors)"
meta_title: "iloader Guide: Install SideStore on iPhone, Fix Errors"
description: "Install SideStore on iPhone with iloader from Windows, macOS or Linux, then fix login -80045, 503, pairing file and 0xe8008024 errors."
excerpt: "Install SideStore from Windows, macOS or Linux, finish the setup on your iPhone, and fix the login, pairing file and provisioning errors people report most."
published_at: 2026-12-12
updated_at: 2026-12-12
image: iloader-app-window.webp
image_alt: "iloader window with an iPhone 13 selected, SideStore and LiveContainer install buttons, and Anisette server settings"
image_credit: "iloader 1.0.0 screenshot from the official repository. The current version may look different."
image_credit_url: https://github.com/nab138/iloader
tool: iloader
---

iloader is a free, open-source desktop app that installs SideStore and other IPA files on an iPhone or iPad. You connect the device by USB, sign in with an Apple Account, and choose **Install SideStore (Stable)**. You then trust the app on your phone, turn on Developer Mode, and refresh SideStore once over LocalDevVPN.

**Is iloader safe?** It is open source under the MIT licence and the developer says the downloads are built by GitHub Actions from that code, but Toolbit has not audited it. You type your Apple Account password into the app, so use a separate Apple Account for sideloading. [Details below.](#is-iloader-safe)

The computer part is short. The iPhone steps afterwards are easy to miss, and Apple login errors are common, so this guide covers both in detail.

It is based on iloader 2.4.4, released on 5 December 2026. We compiled it from the official iloader and SideStore documentation, the iloader release notes and its GitHub issue tracker. We have not tested these steps on a device ourselves, and where a fix comes from user reports we say so.

## What is iloader?

iloader is a sideloading tool for Windows, macOS and Linux, made by the developer nab138. Sideloading means installing an app from a file instead of the App Store. iloader signs that file with your own Apple Account and puts it on your device.

Its main job is setting up [SideStore](/sidestore), an app that lives on your iPhone and installs or refreshes other apps from there. iloader also places the pairing file SideStore needs. According to SideStore's documentation, you only need the computer for that first installation.

The app gives you three ways to install:

| Option | Best for | Free app slots used |
| --- | --- | --- |
| SideStore (Stable) | Most people | 1 for SideStore, plus 1 per app |
| LiveContainer + SideStore | Running more apps than the 3-app limit allows | 1 for both together |
| Import IPA | Installing one specific `.ipa` file you already have | 1 per app |

## What you need before you start

- An iPhone, iPad or iPod touch on iOS or iPadOS 15 or later, **with a passcode set**
- A computer running 64-bit Windows, macOS or Linux
- A USB cable
- An Apple Account (Apple ID). It can be different from the one signed in on your phone.
- A Wi-Fi connection. SideStore's documentation says mobile data is not suitable.
- [LocalDevVPN](https://docs.sidestore.io/docs/installation/prerequisites) from the App Store, installed on the iPhone

LocalDevVPN lets SideStore talk to the phone it is running on. SideStore says no remote server is involved.

Your computer also needs a service that can talk to Apple devices:

- **Windows:** install iTunes. SideStore recommends the version downloaded directly from Apple, with the Apple Devices app as the alternative.
- **macOS:** nothing extra.
- **Linux:** install `usbmuxd` if your distribution doesn't already include it.

## Step 1: Download iloader safely

There are two official sources: [iloader.app](https://iloader.app) and the [iloader GitHub repository](https://github.com/nab138/iloader). Copies on other download sites are not official, and the developer never sells the app.

The [iloader page on Toolbit](/iloader) links straight to the GitHub release files. Pick the one for your system:

| System | File to download |
| --- | --- |
| Windows (64-bit) | `.msi` (SideStore's recommendation) or `.exe` |
| macOS, Intel or Apple silicon | `.dmg` |
| Ubuntu or Debian | `.deb` |
| Fedora or openSUSE | `.rpm` |
| Other Linux | `.AppImage` |

For Linux commands and ARM file names, see [how to install iloader on each platform](/iloader/how-to-install).

## Step 2: Install SideStore with iloader

1. Unlock your iPhone and connect it to the computer by USB.
2. Tap **Trust** on the iPhone if asked, and enter your passcode.
3. Open iloader and sign in with your Apple Account. Enter the two-factor code if you get one.
4. Select your iPhone in the device list. If it isn't there, refresh the list.
5. Choose **Install SideStore (Stable)** and wait for it to finish.

Want LiveContainer as well? Choose **LiveContainer + SideStore** in the last step.

## Step 3: Finish the setup on your iPhone

SideStore will not open until you trust it, so don't stop when iloader says it is done.

1. Open **Settings > General > VPN & Device Management**.
2. Under Developer App, tap your Apple Account name, then **Trust**. On iOS 18 and later the button is **Allow & Restart**.
3. On iOS 16 and later, open **Settings > Privacy & Security**, scroll to the bottom and turn on **Developer Mode**. The iPhone restarts.
4. Open LocalDevVPN and tap **Connect**.
5. Open SideStore and sign in with the same Apple Account you used in iloader.
6. Go to **My Apps** and tap the **7 DAYS** counter next to SideStore.
7. If SideStore asks to revoke or create a signing certificate, accept.

A successful refresh sends you back to the Home Screen. That is expected, and you can open SideStore again afterwards.

Do this refresh before you install anything else. SideStore's documentation says the first refresh corrects the app group ID that iloader's install leaves behind. If the refresh fails, read [SideStore not refreshing: LocalDevVPN and anisette fixes](/blog/sidestore-not-refreshing-localdevvpn-anisette-fixes).

If you chose LiveContainer, you also need to import SideStore's certificate into it. Follow the [LiveContainer + SideStore setup steps](https://livecontainer.github.io/docs/installation/lc_sidestore).

## Limits of a free Apple Account

These limits come from Apple, so iloader can't remove them:

- **7 days:** apps stop opening unless they are refreshed within seven days.
- **3 apps:** you can have three sideloaded apps at once, and SideStore counts as one.
- **10 App IDs:** you can register ten in any seven-day period.

Refreshing needs Wi-Fi and LocalDevVPN connected. Open SideStore once or twice a week and check the counters. For more detail, see the [free Apple Account 7-day limit explained](/blog/free-apple-account-sideloading-7-day-limit-explained).

The paid Apple Developer Program costs $99 a year. SideStore's FAQ says it removes the three-app limit and extends the expiry to 365 days. LiveContainer is the free way around the app limit, because it runs other apps inside itself.

## How to update SideStore

SideStore's [FAQ](https://docs.sidestore.io/docs/faq) says it supports over-the-air updates: when an update is available, an update button appears in the app, and you tap it. Open SideStore on Wi-Fi with LocalDevVPN connected, and keep it open on the Home Screen until it finishes. The [troubleshooting guide](https://docs.sidestore.io/docs/troubleshooting) says that if an update hangs near the end, go to the Home Screen so it can finish.

If SideStore won't launch or the update fails, the [common issues page](https://docs.sidestore.io/docs/troubleshooting/common-issues) tells you to reinstall SideStore with iloader. Long-pressing the app and choosing **Reinstall > From Source** is its fix for the "Could not locate signing certificate" error. Nightly builds are optional: the FAQ says you can enable beta updates and pick "nightly" in Settings, and that data is not guaranteed on unofficial or nightly builds.

We have not tested these steps on a device.

## iloader errors and how to fix them

**Update iloader before you try anything else.** Many Apple login errors reported in late 2026 were fixed by a new release. This table matches each error to the [iloader release notes](https://github.com/nab138/iloader/releases):

| Error | What the release notes say |
| --- | --- |
| `-80045` This action cannot be completed at this time | Temporary fix in 2.3.7 (13 October) |
| `503` Service Temporarily Unavailable | Fixes in 2.3.8, 2.3.9 and again in 2.4.2 |
| `403` on an SMS two-factor code | Addressed in 2.4.1 |
| `429` Too Many Requests | Eased in 2.3.3 and 2.3.4 |
| Other login failures | 2.4.3: reset the Anisette state, then log in |
| App extension is missing a valid provisioning profile | Fixed in 2.3.0 |

### iloader login failed

1. Install the latest version of iloader.
2. Choose **Reset Anisette State** in iloader, then sign in again. Anisette is the device data Apple expects with a login.
3. Check your password, which is case-sensitive, and the date and time on your computer.
4. If you see `429`, wait a while before trying again.

Users in [issue 1252](https://github.com/nab138/iloader/issues/1252) report that resetting Anisette also cleared error `-22410`.

If iloader signs in but **SideStore** doesn't, the fix is inside SideStore. Its [common issues page](https://docs.sidestore.io/docs/troubleshooting/common-issues) has current steps for 503, -22441 and -45063.

### iloader doesn't detect my iPhone

Unlock the phone, reconnect the cable and look for the Trust prompt. On Windows, open iTunes to see whether it finds the iPhone. If iTunes can't see it either, reinstall iTunes or change the cable. On Linux, restart the service with `sudo systemctl restart usbmuxd`.

### Device does not have pairing file

The iloader developer's advice in [issue 333](https://github.com/nab138/iloader/issues/333) is to check that you have the latest version, and that the phone has a passcode and is unlocked on the Home Screen. If that is already true, replace the pairing file:

1. Connect the iPhone by USB and open iloader.
2. Click **Delete Stored Pairing**.
3. Select your device and tap **Trust** on the iPhone.
4. Click **Manage Pairing File**.
5. Click **Place** next to SideStore.

A pairing file can stop working after an iOS update or a device reset. If replacing it doesn't help, restart both the iPhone and the computer. You can also make a fresh file with [idevice_pair](/idevice-pair): see how to [create a pairing file with idevice_pair](/blog/fix-sidestore-pairing-file-errors).

### Provisioning profile banned (0xe8008024)

We found no confirmed fix for this one. iOS rejects the provisioning profile made with your Apple Account, so the app won't install or open.

In [issue 583](https://github.com/nab138/iloader/issues/583), the developer said the problem was not isolated to iloader. Several users got working again by signing in with a different Apple Account. One user's [detailed test](https://github.com/nab138/iloader/issues/653) found that new certificates and App IDs on the affected account made no difference.

### Where to find iloader logs

Click **View Logs** in the app. If it is empty, set the log level to Debug and repeat the action. Copy the full error when you ask for help on GitHub or the idevice Discord server.

## Is iloader safe?

iloader's source code is public under the MIT licence, and the developer says the downloads are built by GitHub Actions from that code. Anyone can check it, but that is no guarantee, and Toolbit has not audited the code.

The main risk is your Apple Account, because you type its password into the app. The developer's own FAQ tells users to be cautious for that reason. The banned-profile reports above are a second reason for care.

We recommend using **a separate Apple Account just for sideloading**. Your photos, purchases and backups then stay on an account that never touches these tools.

Be as careful with the apps themselves. Install IPA files only from developers you trust, and only apps you have the right to use.

## Frequently asked questions

### Is iloader free?

Yes. iloader is free and open source, and the developer says they never sell it. Anyone charging for it is unofficial.

### Can I use iloader without a computer?

No. iloader runs on Windows, macOS or Linux. After SideStore is installed, you can install and refresh apps on the iPhone itself. You may need the computer again to replace a pairing file.

### Does iloader need a jailbreak?

No. It installs apps with an Apple development certificate tied to your account.

### Does iloader work on iOS 27?

At least one user reports installing apps with iloader on iOS 27, but the [iOS 27 compatibility issue](https://github.com/nab138/iloader/issues/509) was still open when we checked on 12 December 2026. Read it before you update your iPhone.

### Why did my sideloaded apps stop opening?

The seven-day signature has probably expired. Connect to Wi-Fi and LocalDevVPN, open SideStore and refresh your apps. If SideStore itself has expired, install it again with iloader.

### What is the difference between iloader and SideStore?

iloader runs on your computer and does the first installation. SideStore runs on your iPhone and handles installing and refreshing apps after that.

### What is iloader-next?

It is a rewrite of iloader that includes a web version, currently in beta. iloader 2 now receives only important bug fixes. The developer recommends the desktop version over the web one.

---

*Toolbit is not affiliated with or endorsed by iloader, SideStore, LiveContainer or Apple. The iloader name and logo belong to their developer.*
