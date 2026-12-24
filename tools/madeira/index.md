---
title: Madeira: Run Windows PC Games on iPhone (Sideload)
description: Madeira is an open-source iPhone app that runs Windows PC games with FEX-Emu and Wine. See requirements, the IPA, licence and limits.
---

# Madeira

Madeira is a free, open-source iPhone app that runs Windows PC games on an iPhone. According to its README, "Madeira runs Windows PC games on an iPhone, with no jailbreak", and games run "as they are, unmodified, inside a single iOS app". The latest GitHub release is v0.3.1, published on 24 December 2026.

The short answer: Madeira is not on the App Store. You download the IPA file (about 384 MiB) from this page, sideload it with your own Apple ID using a tool such as SideStore, AltStore or Sideloadly, and enable JIT before you play. It needs an iPhone on iOS 26 or later. The README calls Madeira "an active research project": many games start and some play well, but performance and compatibility vary from game to game.

Madeira is an independent project. It is not made by, endorsed by or affiliated with Apple, Microsoft or Valve, and Toolbit is not affiliated with it either. Apple, iPhone, Windows and Steam are trademarks of their respective owners.

## What Madeira is

The README describes Madeira as a way to run Windows games on an iPhone without a jailbreak. It does this by combining several open-source components in one app, instead of streaming the game from another computer. This page is a catalogue entry: it summarises what the project says and links to its official downloads.

## How it works

The README lists four layers:

| Layer | What it does, according to the README |
|---|---|
| FEX-Emu | Translates the game's x86 and x86-64 code to ARM64 as it runs. |
| Wine 11.22 | Provides Windows. It is built for ARM64EC, so Wine itself runs natively and only the game's own code is translated. 32-bit games run through WoW64. |
| DXMT | Draws Direct3D 9, 10 and 11 with Metal. |
| madeira-d3d12 | Madeira's own Direct3D 12 implementation on Metal, converting DXIL shaders at run time with Apple's Metal Shader Converter. |

iOS apps cannot start other programs, so the README says everything runs in one process, and even Wine's server runs as a thread.

## Features in detail

All items below come from the project README. Toolbit has not tested them.

### Game library

A library with artwork, search and a Windows desktop session. For a Windows game you already own, you copy its folder into the app's Wine drive with the Files app and add its `.exe`, `.bat` or `.cmd` from the library.

### Steam

You can sign in to Steam, browse the games you own, install and update them, and start them through Valve's own Windows Steam client, which Madeira calls Madeira Dock. Steam Cloud saves sync when Madeira starts and before a game starts. The README says saves that changed on both sides are never overwritten without asking, and anything a sync replaces is backed up.

### Controls

Bluetooth controllers work through XInput, and there are customisable on-screen touch controls. Keyboard, mouse and trackpad input is passed to games as real input.

### Video and audio

Cutscenes and music play through FFmpeg, VideoToolbox and AudioToolbox, according to the README.

### Japanese games

A per-game Japanese locale is available for Japanese games and visual novels whose text shows as squares or gibberish or that do not start. It uses Shift-JIS (code page 932) and a bundled Japanese font.

## Requirements

| Item | What the README says |
|---|---|
| Device | An iPhone on iOS 26 or later, the only version Madeira currently runs on reliably; development happens on recent Pro iPhones |
| JIT | Required. iOS only allows it while a debugger is attached; Madeira can use StikDebug or its built-in StikJIT helper |
| Apple ID | Needed to sideload; a free account works, but its signing expires after 7 days |
| Extras | Some 64-bit games need Microsoft's Visual C++ runtime, which is not included |

On iOS 27, the README says the built-in helper can pair the iPhone itself, without a computer. The README does not give storage or memory requirements beyond these, so check the settings screen: it shows a "Ready to play" message when JIT and Memory+ both show a green check.

## Licence

Madeira is licensed under GPL-3.0-or-later with the "Madeira Converter Exception", an additional permission that allows it to work with Apple's Metal Shader Converter. The repository has a `LICENSE` file and a `LICENSE-EXCEPTION.md` file. The README adds that the projects it builds on keep their own licences upstream: Wine fork LGPL-2.1-or-later, and FEX-Emu and DXMT forks keep upstream MIT code with Madeira's changes under GPL-3.0-or-later and the exception.

## Madeira compared with other ways to play PC games on a phone

| Approach | What it is | Where Madeira differs |
|---|---|---|
| Game streaming from your own PC | The game runs on a computer and you see a video stream | Madeira runs the game on the iPhone itself |
| Cloud gaming services | The game runs on a provider's servers | Madeira runs the game locally and needs no provider |
| Native iPhone games | Built for iOS and distributed through the App Store | Madeira runs Windows games, is sideloaded and is a research project |

This comparison is general and makes no claim about speed or quality.

## Limits and things to know

- **Research project.** The README says to expect rough edges, and that performance and compatibility vary per game.
- **iOS 26 or later.** Other versions are not described as reliable.
- **JIT needed.** The app cannot be offered on the App Store, because JIT needs a debugger.
- **Weekly refresh with a free Apple ID.** The signing of a free account expires after 7 days, so the app needs refreshing weekly with the installer that signed it. Games and saves are kept across reinstalls, according to the README.
- **Sideloading is your choice.** Toolbit does not install anything for you. Use your own Apple ID, and read the project's documentation before you install.
- **Games are your responsibility.** Use only games you have the right to run, and follow their terms and Steam's terms.
- **Large download.** The IPA is about 384 MiB.

## Where to get help

The README links documentation for JIT setup, the game library, Steam, controllers, media and licensing, and a Discord server. Start with the [project repository](https://github.com/willfaust/madeira) and its issue tracker.

## FAQ

### What is Madeira?

A free, open-source iPhone app that runs unmodified Windows PC games on an iPhone, using FEX-Emu, Wine and Metal-based graphics layers.

### Is Madeira on the App Store?

No. The README says that because JIT needs a debugger, Madeira cannot be offered on the App Store. You sideload the IPA.

### Which iPhones and iOS versions work?

An iPhone on iOS 26 or later. The README says iOS 26 is the only version it currently runs on reliably, and development happens on recent Pro iPhones.

### Do I need a jailbreak?

No. The README says Madeira runs "with no jailbreak". You do need JIT, which iOS only allows while a debugger is attached.

### Do I need a computer?

For sideloading you use a tool such as SideStore, AltStore or Sideloadly. On iOS 27 the README says the built-in helper can pair the iPhone without a computer.

### Does it work with every game?

No. The README says many games start and some play well, but performance and compatibility vary.

### Can I play my Steam games?

The README describes signing in to Steam and starting games through Valve's Windows Steam client. Toolbit has not tested it.

### Is Madeira free?

Yes. It is open source, and the README does not describe a paid version. You need an Apple ID; a free account works.

### Which licence does Madeira use?

GPL-3.0-or-later with the Madeira Converter Exception.

### Where do I report problems?

Use the issue tracker in the GitHub repository or the project's Discord server linked in the README.
