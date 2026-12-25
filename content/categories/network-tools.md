---
title: "Network Tools: File Sharing, Sync, Remote Desktop"
description: "Free open-source tools for sending files to nearby devices, syncing folders, controlling a computer remotely and downloading media you have the right to save."
---

# Internet and network tools

These are free, open-source programs that move files or screens between devices over a network: send a file to the phone next to you, keep folders in sync across computers, control another machine remotely, or save media from the web. Every tool here is built and released by its own project on GitHub. Toolbit lists them and links to the official downloads; nothing runs on our servers.

## Send files to nearby devices

[LocalSend](/localsend) shares files and messages between devices on the same local network, with no internet connection and no account. When a device does not show up, the cause is usually the router, a firewall, a VPN or a phone permission: see [LocalSend not finding devices: fixes](/blog/localsend-not-finding-devices-fix).

## Control a computer remotely

[RustDesk](/rustdesk) lets you view and control one device from another, and you can run its server yourself. For how it differs from commercial products, read [RustDesk vs AnyDesk vs TeamViewer](/blog/rustdesk-vs-anydesk-vs-teamviewer).

## Keep folders in sync

[Syncthing](/syncthing) keeps folders in sync directly between your own devices, with no server holding your files. [Syncthing vs Resilio Sync vs Nextcloud](/blog/syncthing-vs-resilio-sync-vs-nextcloud) explains when a device-to-device tool fits and when a self-hosted server does.

## Download audio and video

[yt-dlp](/yt-dlp) is a command-line program that downloads audio and video from many websites. Use it only for content you have the right to save. If a site starts refusing downloads, see [yt-dlp HTTP Error 403 Forbidden: causes and fixes](/blog/yt-dlp-http-error-403-forbidden-fix).

## How to choose

- **One-off transfers between devices in the same room:** LocalSend. It works only on the local network.
- **The same folders on several devices, all the time:** Syncthing. Sync is not a backup: a deleted file is deleted everywhere.
- **Helping someone or reaching your own computer from elsewhere:** RustDesk.
- **Saving media from a web page:** yt-dlp, from a terminal.
