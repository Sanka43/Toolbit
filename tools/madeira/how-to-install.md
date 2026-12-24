---
title: How to Install Madeira on iPhone (Sideload the IPA)
description: Sideload the Madeira IPA on an iPhone with your Apple ID, enable JIT with StikDebug or built-in StikJIT, then add your first game.
---

# How to install Madeira on iPhone

Madeira is installed by sideloading, not from the App Store. The project README says that because JIT needs a debugger, Madeira cannot be offered on the App Store. This guide follows the README and its JIT documentation for release v0.3.1; Toolbit has not tested these steps on a device.

## Before you start

- Use an iPhone on iOS 26 or later. The README says it is the only version Madeira currently runs on reliably.
- Have an Apple ID for sideloading. A free account works, but its signing expires after 7 days.
- Pick a sideloading tool: the README names SideStore, AltStore, Sideloadly and Plume, "or a similar tool".
- Plan for JIT. Madeira can use StikDebug or its built-in StikJIT helper, and on iOS 27 the built-in helper can pair the iPhone itself.
- Keep about 384 MiB free for the IPA, plus space for games.
- Remember that this is a research project. Expect rough edges.

## Install on iOS

### Step 1: Download the IPA

Use the download button on this page, which links to `Madeira-0.3.1.ipa` (402,593,416 bytes) in the GitHub release. The release also has a `.sha256` file and a source zip.

### Step 2: Sideload it

Open the IPA in your sideloading tool and sign it with your own Apple ID. Follow that tool's own instructions, because the steps differ between tools. With a free account, the app must be refreshed every 7 days using the installer that signed it. Madeira's own refresh is off by default, according to the README. Your games and saves are kept across reinstalls.

### Step 3: Turn on JIT

Open Madeira and enable JIT. The README's JIT documentation says the default Automatic method uses StikDebug when it is installed, and otherwise uses the built-in StikJIT with a guided setup.

For StikDebug, the documented steps are: install StikDebug, import this iPhone's pairing file into it, install and connect LocalDevVPN, then tap Enable JIT in Madeira. Built-in StikJIT needs iOS 26 or later and a normal sideloaded install, and it is unavailable in the simulator and inside LiveContainer. On iOS 27 it can pair in-app through Developer Mode.

### Step 4: Check Ready to play

In Settings, check that JIT and Memory+ both show a green check. Madeira then says Ready to play.

### Step 5: Add a game

For Steam games, use Sign in to Steam in the library. For a Windows game you already have, copy its whole folder into Madeira, then wine, then drive_c with the Files app, tap the plus button in the library, and choose its `.exe`, `.bat` or `.cmd`. Some 64-bit games need Microsoft's Visual C++ runtime, which is not included.

## Verify the download

Download only from the GitHub releases of `willfaust/madeira` or the links in the README. Compare the SHA-256 value in the `.sha256` file with your copy: on Windows use `Get-FileHash`, and on macOS or Linux use `shasum -a 256`. At the time of writing the release lists `461a53d58c0a64bd61e9e23951cb6db94c3e6e0d1e92a2998b2e20fdc98c1b3d` for `Madeira-0.3.1.ipa`. Do not sideload copies from unknown sites.

## First run

1. Open Madeira and follow the first-run JIT setup.
2. Open Settings and confirm Ready to play.
3. Add one small game first and check that it starts.
4. Connect a Bluetooth controller if you have one, or set up the on-screen touch controls.
5. If a Japanese game shows squares or gibberish, enable the per-game Japanese locale, as described in the README.

## Updating

Download the newer IPA from the releases page and sideload it again. The README says your games and saves are kept across reinstalls. If you use a free Apple ID, refresh the signing every 7 days.

## Uninstalling

Delete the app from the home screen like any other app. Games you copied into its folder go with it, so copy anything you want to keep first.

## Troubleshooting

- **JIT does not turn on.** Check the pairing file, the VPN and the Developer Disk Image, as the JIT documentation lists. Madeira shows the error instead of silently switching methods.
- **The app stops opening after a week.** A free Apple ID signing expires after 7 days. Refresh it with the installer that signed it.
- **A game does not start or runs badly.** The README says compatibility and performance vary from game to game.
- **Japanese text looks broken.** Use the per-game Japanese locale.
- **Other problems.** Search the issue tracker of the repository or ask on the project's Discord server linked in the README.
