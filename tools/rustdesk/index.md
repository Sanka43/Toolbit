---
title: "RustDesk: Free Open-Source Remote Desktop"
description: "Download RustDesk, a free open-source remote desktop app for Windows, macOS, Linux and Android that you can use with your own server."
---

# RustDesk

RustDesk is a remote desktop program written in Rust. You install it on two devices, then view and control one from the other. It is developed by the [RustDesk team](https://github.com/rustdesk/rustdesk) and released under the AGPL-3.0 licence. This page describes version 1.5.5. Toolbit is not affiliated with or endorsed by the RustDesk project. The official source is the [RustDesk GitHub repository](https://github.com/rustdesk/rustdesk). For how it compares with commercial tools, see [RustDesk vs AnyDesk vs TeamViewer](/blog/rustdesk-vs-anydesk-vs-teamviewer).

## What RustDesk does

- **Works without setup.** The README says it runs out of the box with no configuration.
- **Lets you choose the server.** You can use the project's rendezvous and relay servers, [host your own](https://rustdesk.com/server), or write your own.
- **Keeps control of your data.** Self-hosting is the project's answer to concerns about where connection data goes.
- **Runs on desktop and mobile.** Releases cover Windows, macOS, Linux and Android.

The developers state that they do not condone unauthorised access or invasion of privacy. Only connect to computers you own or have permission to use.

## Who it is for

RustDesk suits people who support family, friends or colleagues remotely, or who want their own remote access setup instead of a hosted service. There is also a paid product, RustDesk Server Pro, which is separate from the free app.

## Downloads and platforms

The official builds for version 1.5.5 are on GitHub releases.

| Platform | Files |
| --- | --- |
| Windows | `.exe` and `.msi` for x86_64, also aarch64 |
| macOS | `.dmg` for x86_64 and aarch64 |
| Linux | `.deb`, `.rpm`, AppImage, Flatpak |
| Android | universal signed `.apk`, plus arm64, armv7 and x86_64 `.apk` files |

The README also links F-Droid and Flathub. The [installation guide](/rustdesk/how-to-install) walks through each platform.

## Frequently asked questions

### Is RustDesk free?

The app is open source under AGPL-3.0 and free to download. The project also sells RustDesk Server Pro, which is a separate paid product.

### Do I need my own server?

No. It works with the project's servers by default. You can set up your own if you want more control.

### Can I control a phone or tablet?

Android is listed in the releases. This page does not cover what a given mobile build can do. Check the [project FAQ](https://github.com/rustdesk/rustdesk/wiki/FAQ).

### Is it safe to use?

Download only from the official repository. Be wary of anyone who asks you to install remote access software and give them your ID and password, because this is a common scam pattern.
