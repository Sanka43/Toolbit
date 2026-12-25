---
title: "SideStore: Sideload iPhone Apps Without a Computer Running"
description: "Download SideStore, a free open-source AltStore fork that installs and refreshes sideloaded apps on your iPhone or iPad without AltServer."
---

# SideStore

SideStore is an iPhone and iPad app that sideloads other apps (`.ipa` files) using just your Apple ID. It is a community-driven fork of AltStore whose main difference is that it refreshes your apps on the device itself, so you do not need a computer running AltServer every week. It is maintained by the [SideStore team](https://github.com/SideStore/SideStore) under the AGPL-3.0 licence. Toolbit is not affiliated with or endorsed by SideStore. The official source is the [SideStore GitHub repository](https://github.com/SideStore/SideStore).

## What SideStore does

- **Installs apps with your Apple ID.** SideStore re-signs apps with your personal development certificate and installs them.
- **Refreshes apps in the background.** Apps signed with a free account expire after 7 days; SideStore renews them before that happens.
- **Works without a tethered computer.** It uses a local VPN app, LocalDevVPN, so iOS accepts the installs on the device itself.

## Who it is for

People who want apps outside the App Store, such as emulators, on a non-jailbroken iPhone or iPad, and who would rather not keep a computer available for refreshing.

## Downloads and platforms

The latest GitHub release, 0.7.0-alpha, contains one file: `SideStore.ipa`. The project labels this version alpha, so expect rough edges. SideStore needs iOS 14 or later.

You cannot open an `.ipa` straight on the phone. The first install is done once from a computer, with a sideloading tool such as [iloader](/iloader) or [Impactor](/impactor), which can also place the pairing file SideStore needs. The [installation guide](/sidestore/how-to-install) walks through it.

## Frequently asked questions

### Do I still need a computer?

Only for the first install and the pairing file. After that, SideStore refreshes apps on the device using LocalDevVPN.

### What if SideStore stops refreshing?

Most refresh failures come from the VPN connection, the pairing file or the Anisette server. See [SideStore not refreshing: LocalDevVPN and anisette fixes](/blog/sidestore-not-refreshing-localdevvpn-anisette-fixes), and for import errors, [SideStore pairing file errors](/blog/fix-sidestore-pairing-file-errors).

### Is SideStore free?

Yes. It is open source under the AGPL-3.0 licence and works with a free Apple ID.

### How many apps can I sideload?

Free Apple accounts are limited by Apple to a small number of active sideloaded apps at once, and each lasts 7 days unless refreshed.

### How is it different from AltStore?

AltStore refreshes apps through AltServer on a computer on the same Wi-Fi. SideStore does the refresh on the device itself.
