---
title: "scrcpy Typing, MediaCodec Crash and Wayland Problems: Fixes"
meta_title: "scrcpy Keyboard, MediaCodec and Wayland Fixes"
description: "scrcpy won't type special characters, crashes with a MediaCodec exception, or misbehaves on Wayland or KDE? Fixes from the official scrcpy FAQ and docs."
excerpt: "Once scrcpy connects, the next problems are usually typing, the video encoder or the desktop environment. Here is what the official FAQ and docs say for each."
published_at: 2026-12-25
updated_at: 2026-12-25
tool: scrcpy
---

If scrcpy already connects to your phone but typing, the video encoder or your Linux desktop causes trouble, the fixes are different from the connection errors. This guide covers those, and is compiled from the official [scrcpy FAQ](https://github.com/Genymobile/scrcpy/blob/master/FAQ.md) and the [keyboard](https://github.com/Genymobile/scrcpy/blob/master/doc/keyboard.md) and [video](https://github.com/Genymobile/scrcpy/blob/master/doc/video.md) docs. We have not tested them on a device.

For "device unauthorized", "adb not found" and similar errors, see [scrcpy Device Unauthorized and Other ADB Errors](/blog/scrcpy-device-unauthorized-and-adb-errors). The [scrcpy page](/scrcpy) has downloads and [how to install scrcpy](/scrcpy/how-to-install) has the setup steps. The FAQ's first advice for any error is to upgrade to the latest version.

## Special characters will not type

The FAQ says the default text injection method is limited to ASCII characters. A trick allows some accented characters, but that is all. Its fix is to change the keyboard mode so that scrcpy simulates a physical keyboard.

The keyboard doc lists these modes:

- `--keyboard=sdk` is the default and works everywhere, but is limited to ASCII and some other characters.
- `--keyboard=uhid` (or `-K`) simulates a physical HID keyboard using the UHID kernel module on the device. The doc recommends it if you use scrcpy regularly, and says you set the keyboard layout once.
- `--keyboard=aoa` simulates a physical HID keyboard using the AOAv2 protocol.
- `--keyboard=disabled` turns keyboard input off.

```bash
scrcpy --keyboard=uhid
```

## Letters behave oddly with the default keyboard

The keyboard doc explains that by default scrcpy sends numbers and special characters as text events, but letters as key events so that games read keys like WASD correctly. If that causes typing problems, it offers two options:

```bash
scrcpy --prefer-text      # letters as text; breaks keyboard behaviour in games
scrcpy --raw-key-events   # always inject raw key events
```

The doc also says you can switch to UHID instead of `--prefer-text`. If held keys cause performance problems in a game, `--no-key-repeat` stops repeated key events from being forwarded.

## Mouse and keyboard do nothing on some phones

The FAQ says some devices need an option that allows simulating input. In developer options, enable **USB debugging (Security settings)**, described as "Allow granting permissions and simulating input via USB debugging". The FAQ states that you must reboot the device once after setting it.

## A MediaCodec exception or crash

The FAQ says that if you get an exception related to `MediaCodec`, such as a `java.lang.IllegalStateException` raised from `android.media.MediaCodec.native_dequeueOutputBuffer`, you should try another encoder.

The video doc explains that a device may have several encoders, and the default one can have issues or even crash. To list them:

```bash
scrcpy --list-encoders
```

Then pick one by name. The doc's example is:

```bash
scrcpy --video-codec=h264 --video-encoder=OMX.qcom.video.encoder.avc
```

That encoder name is only the doc's example for one device. Use a name from your own `--list-encoders` output.

## Video decoding on the computer

The video doc says the video is decoded on the computer, using the first available hardware decoder by default and software decoding otherwise. You can force software decoding with:

```bash
scrcpy --hwdec=disabled
```

The doc lists `--hwdec=auto` as the default. The FAQ does not tie this option to a specific error, so treat it as something to try, not a documented fix.

## Linux: Wayland and KDE problems

- **Wayland:** the FAQ says SDL uses x11 by default on Linux. You can change the video driver with an environment variable:

```bash
export SDL_VIDEODRIVER=wayland
scrcpy
```

On some distributions, at least Fedora per the FAQ, the `libdecor` package must be installed manually. The FAQ cites scrcpy issues [2554](https://github.com/Genymobile/scrcpy/issues/2554) and [2559](https://github.com/Genymobile/scrcpy/issues/2559).

- **KWin compositor:** on Plasma Desktop, the compositor is disabled while scrcpy is running. The FAQ's workaround is to disable "Block compositing", with details in [issue 114](https://github.com/Genymobile/scrcpy/issues/114#issuecomment-378778613).

## OTG mode on Windows

If `scrcpy --otg` (or `--keyboard=aoa` or `--mouse=aoa`) says `Could not find any USB device`, or only unrelated USB devices show up, the FAQ says there may be a driver problem. It points to [issue 3654](https://github.com/Genymobile/scrcpy/issues/3654) and three of its comments for the steps.

## FAQ

### Why can't scrcpy type accented or non-English characters?
The default `sdk` keyboard mode is limited to ASCII and some other characters, per the keyboard doc. Use `--keyboard=uhid` or `--keyboard=aoa` to simulate a physical keyboard.

### Do I need to install anything on the phone for UHID?
The doc says UHID uses the UHID kernel module on the device. It does not describe any app install, and scrcpy itself needs none on the phone.

### What does a MediaCodec exception mean?
The FAQ treats it as an encoder problem on the device. Try another encoder from `scrcpy --list-encoders`.

### Is a crash always the encoder?
No. The FAQ lists the MediaCodec exception as one known crash cause. If another message appears, upgrade scrcpy first, then check the FAQ for the matching entry.

---

*Toolbit is not affiliated with or endorsed by scrcpy or Genymobile.*
