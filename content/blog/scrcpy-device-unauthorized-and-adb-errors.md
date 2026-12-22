---
title: "scrcpy \"Device Unauthorized\" and Other ADB Errors: How to Fix Them"
meta_title: "scrcpy \"Device Unauthorized\" and ADB Errors: Fixes"
description: "Fix scrcpy unauthorized, adb not found, no devices and black screen errors: USB debugging prompts, cables, several devices and wireless mode."
excerpt: "Most scrcpy errors come from adb, not scrcpy itself. Here is what each message means and what the official FAQ says to do."
published_at: 2026-12-22
updated_at: 2026-12-22
tool: scrcpy
---

scrcpy runs `adb` commands to connect to your phone, so when `adb` fails, scrcpy fails. The scrcpy FAQ says this is typically a problem in your environment, not a bug in scrcpy. The error message usually tells you which part is wrong.

This guide is compiled from the official scrcpy [FAQ](https://github.com/Genymobile/scrcpy/blob/master/FAQ.md) and [connection documentation](https://github.com/Genymobile/scrcpy/blob/master/doc/connection.md). We have not tested every step on a device. If scrcpy is not installed yet, see [how to install scrcpy](/scrcpy/how-to-install). The [scrcpy page](/scrcpy) has the current release.

The FAQ's first advice for any error is to upgrade to the latest version, so do that before anything else.

## First check: does adb see the phone?

Plug in the phone and run:

```bash
adb devices
```

Your phone should be listed with the status `device`. If it is missing, or shows another status, the message below tells you what to fix. On Windows the scrcpy release already includes `adb.exe`, so run the command from the scrcpy folder.

You also need USB debugging turned on in the phone's developer options. The FAQ links to Android's [instructions for enabling adb debugging](https://developer.android.com/studio/command-line/adb.html#Enabling).

## "Device is unauthorized"

The error looks like this:

```text
ERROR: Device is unauthorized:
ERROR:     -->   (usb)  0123456789abcdef          unauthorized
ERROR: A popup should open on the device to request authorization.
```

scrcpy's FAQ says a popup should appear on the phone when you connect, and you must authorize USB debugging. Unlock the phone, look for the prompt and accept it.

If no popup appears, these steps are the usual ones from the Android debugging documentation, though we have not confirmed that they work on every phone:

1. Unplug the cable.
2. In developer options, use **Revoke USB debugging authorizations**.
3. Turn USB debugging off and on again.
4. Plug the cable back in and accept the prompt.

The FAQ also points to a popular [Stack Overflow thread](https://stackoverflow.com/questions/23081263/adb-android-device-unauthorized) for the case where the popup never opens.

## "Could not find any ADB device"

This means `adb devices` shows nothing. The FAQ's advice:

- Check that USB debugging is enabled.
- On Windows, you may need a USB driver for your phone. See Android's [OEM driver list](https://developer.android.com/studio/run/oem-usb.html), or the separate [Google USB driver](https://developer.android.com/studio/run/win-usb) for Google devices.
- Try another cable or USB port. The FAQ says a "Device disconnected" warning can be fixed this way.

## "adb not found"

scrcpy needs `adb` on your `PATH`. The FAQ says that on Windows the current folder counts, and `adb.exe` ships in the release, so it should work out of the box. If you run scrcpy from another folder, or installed it a different way, make sure `adb` is on your `PATH`.

## A version conflict between adb copies

If you see something like `adb server version (41) doesn't match this client (39); killing...`, two programs are using different adb versions. The FAQ says to use the same adb version everywhere, or tell scrcpy which binary to use with the `ADB` environment variable:

```powershell
$env:ADB = 'C:\path\to\your\adb.exe'
scrcpy
```

On Linux and macOS use `export ADB=/path/to/your/adb`.

## Several devices connected

```text
ERROR: Multiple (2) ADB devices:
ERROR: Select a device via -s (--serial), -d (--select-usb) or -e (--select-tcpip)
```

Pick one device:

```bash
scrcpy -s 0123456789abcdef   # by serial
scrcpy -d                    # the one USB device
scrcpy -e                    # the one TCP/IP device
```

The serial is the first column of `adb devices`. For a wireless device it is the `ip:port` text. You can also set the `ANDROID_SERIAL` environment variable.

## Mouse and keyboard do not work

On some phones scrcpy can show the screen but not control it. The FAQ says to enable **USB debugging (Security settings)**, described as "Allow granting permissions and simulating input via USB debugging", in developer options, then reboot the phone once. Our [Xiaomi note on the scrcpy page](/scrcpy) mentions this too. Where the option appears depends on the phone maker.

If special characters will not type, the FAQ says the default text method is limited to ASCII, and suggests switching to the physical keyboard simulation mode described in the scrcpy keyboard docs.

## Use scrcpy over Wi-Fi

The connection documentation says the phone must be on the same network as the computer. The automatic way, with the phone connected by USB first:

```bash
scrcpy --tcpip
```

scrcpy finds the phone's IP address, enables TCP/IP mode if needed and connects. If the phone already listens for adb connections, give the address:

```bash
scrcpy --tcpip=192.168.1.1
```

The manual way, from the same documentation:

1. Connect the phone by USB and put it on the same Wi-Fi network.
2. Find its IP address in **Settings → About phone → Status**.
3. Run `adb tcpip 5555`, then unplug the phone.
4. Run `adb connect DEVICE_IP:5555`, then start `scrcpy`.
5. When you finish, run `adb disconnect`.

The documentation also notes that Android 11 and later has a wireless debugging option that skips the USB step.

## Crashes and other problems

- **A `MediaCodec` exception:** the FAQ suggests trying another video encoder. See the scrcpy video documentation.
- **OTG mode on Windows reports "Could not find any USB device":** this is usually a driver problem. The FAQ links to scrcpy issue 3654.
- **Linux with Wayland:** the FAQ says SDL uses X11 by default, and shows `SDL_VIDEODRIVER=wayland` as the setting to try.

## Frequently asked questions

### Why does adb say unauthorized?

The phone has not accepted this computer for USB debugging. Unlock the phone and accept the popup. If none appears, revoke USB debugging authorizations in developer options and reconnect.

### How do I use scrcpy over Wi-Fi?

Connect the phone by USB once, then run `scrcpy --tcpip`. The phone and computer must be on the same network.

### Why can't I click on my Xiaomi phone?

Turn on **USB debugging (Security settings)** in developer options and reboot the phone. The FAQ describes this for devices where input simulation is blocked.

### Do I need to install anything on the phone?

No. See the [scrcpy page](/scrcpy).

---

*Toolbit is not affiliated with or endorsed by the scrcpy project or Genymobile.*
