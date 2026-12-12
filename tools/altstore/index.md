---
title: "AltStore: Alternative App Store for iPhone and iPad"
description: "AltStore is a free open-source app store for non-jailbroken iPhone and iPad that installs and refreshes apps with your Apple ID through AltServer."
---

# AltStore

AltStore is an iPhone and iPad app that sideloads other apps (`.ipa` files) using just your Apple ID. It re-signs apps with your personal development certificate and sends them to AltServer, a companion app on your computer, which installs them back onto the device over Wi-Fi sync. It is made by [Riley Testut](https://github.com/altstoreio/AltStore) and distributed under the AGPL-3.0 licence. Toolbit is not affiliated with or endorsed by AltStore. The official sources are the [AltStore GitHub repository](https://github.com/altstoreio/AltStore) and [altstore.io](https://altstore.io).

## What AltStore does

- **Installs apps over Wi-Fi** through AltServer.
- **Re-signs and installs any app** with your Apple ID.
- **Refreshes apps in the background** so they do not expire, when your device is on the same Wi-Fi as AltServer.
- **Handles app updates** directly in AltStore.

## Downloads and platforms

The latest GitHub release, version 2.3, contains `AltStore_Classic_Notarized_2_3.ipa`, the AltStore Classic app. AltStore needs iOS 14 or later.

AltServer, the computer half you need for installing and refreshing, is not in this GitHub release. Get it from [altstore.io](https://altstore.io). The [installation guide](/altstore/how-to-install) explains the setup.

## Frequently asked questions

### Do I need a computer?

Yes. AltStore relies on AltServer running on a computer on the same Wi-Fi to install apps and refresh them every 7 days.

### Is AltStore free?

AltStore Classic and its source code are free. The licence is AGPL-3.0, and the author gives extra permission to reuse their own original code without restriction.

### How is it different from SideStore?

[SideStore](/sidestore) is a fork of AltStore that refreshes apps on the device itself, without AltServer.

### Where can I read more?

The project keeps an FAQ at [altstore.io/faq](https://altstore.io/faq/).
