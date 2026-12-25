---
title: "SideStore Pairing File Errors: Create a New One with idevice_pair"
meta_title: "SideStore Pairing File Error: Fix with idevice_pair"
description: "SideStore \"no valid pairing file\" or \"ambiguous\"? Create a new pairing file with idevice_pair on Windows, macOS or Linux and place it in the app."
excerpt: "idevice_pair makes the pairing file that SideStore and similar apps need. This guide covers what it does, which option to pick, and how to validate the result."
published_at: 2026-12-22
updated_at: 2026-12-22
tool: idevice-pair
---

When [SideStore](/sidestore) reports a missing or ambiguous pairing file, idevice_pair is the tool the SideStore docs point to. It creates a pairing file for your device, either saved to disk or written straight into an app's Documents folder.

This guide is compiled from the idevice_pair README and SideStore's docs, not tested on a device. See the [idevice_pair page](/idevice-pair) and [how to install](/idevice-pair/how-to-install) for download details.

## "No pairing file": what the error means

"No pairing file" means SideStore cannot find a usable pairing file for your device, so it cannot talk to the phone it is running on. A pairing file can stop working after an iOS update or a device reset, and some users report files that SideStore does not recognise at all, as in [SideStore issue 1707](https://github.com/SideStore/SideStore/issues/1707) (open when we checked). The fix is to create a new file with idevice_pair, or to replace it with iloader, as below.

## What idevice_pair does

From the README:

- Lists devices that appear over usbmuxd, and lets Apple TV or a device running iOS 27 or later pair over the network without a cable.
- Creates a lockdown pairing file or a remote pairing (RPPairing) file, over either USB or Wi-Fi.
- Saves the file to disk, or writes it into an app's Documents directory over AFC.
- Validates that a freshly created file works.
- Shows developer mode and wireless debugging state. Wireless debugging is enabled over USB so the device can be reached over Wi-Fi later.

The README lists apps with a known pairing file location, including SideStore, LiveContainer+SideStore, StikDebug, SparseBox and Feather.

## Requirements

- Windows, macOS or Linux. On Windows the README says to install iTunes; on Linux install usbmuxd.
- An iPhone or iPad with a passcode set.

## Which pairing type to choose for SideStore

The SideStore docs give this rule:

- iOS below 17.4: choose **lockdown**, then click **load**.
- iOS 17.4 or later: choose **remote pairing**, then click **create**. The device may ask you to trust the computer.

If you installed SideStore with [iloader](/iloader), iloader can also place the pairing file for you.

## Steps

1. In SideStore, open Settings, Pairing File Management, tap "Reset Pairing Files", then force close the app (per the SideStore docs).
2. Connect your device and select it in idevice_pair.
3. Create the pairing file with the option above.
4. Relaunch SideStore and import the file when it asks. The docs give the location as `ALTPairingFile.mobiledevicepairing` under On My iPhone/iPad, SideStore (standalone) or LiveContainer, SideStore, Documents (LiveContainer+SideStore).
5. Restart SideStore again.

Alternatively the docs say you can replace the pairing file with [iloader](/blog/iloader-guide). If refreshes still fail afterwards, see [SideStore not refreshing](/blog/sidestore-not-refreshing-localdevvpn-anisette-fixes).

## FAQ

### Does idevice_pair work over Wi-Fi?
The README says devices appear over USB and Wi-Fi, and that Apple TV or iOS 27+ devices can pair over the network without a cable.

### Can it check the file?
Yes. The README lists a validation feature that checks the file you just created.

### Is a passcode required?
The README lists a device with a passcode set as a prerequisite.

---

*Toolbit is not affiliated with or endorsed by idevice_pair, SideStore or Apple.*
