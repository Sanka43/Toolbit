---
title: "AltStore vs SideStore vs Impactor: Which iPhone Sideloader to Use"
meta_title: "AltStore vs SideStore vs Impactor: Which to Use"
description: "AltStore, SideStore and Impactor all install IPA files with a free Apple Account. Compare refresh method, computer needs and limits, then pick one."
excerpt: "All three sign apps with your own Apple Account. They differ in how apps get refreshed, whether a computer must stay on, and whether the project is still maintained."
published_at: 2026-12-22
updated_at: 2026-12-22
tool: altstore
---

AltStore, SideStore and Impactor all install `.ipa` files on a non-jailbroken iPhone using your own Apple Account. They differ in what happens after the first install. AltStore refreshes apps through a companion app on your computer. SideStore refreshes them on the phone. Impactor installs from a computer each time, and its repository is now archived.

This comparison is compiled from the official AltStore and SideStore documentation and from the project pages Toolbit lists. We have not tested all three side by side on one device. Versions: [AltStore](/altstore) 2.3, [SideStore](/sidestore) 0.7.0-alpha and [Impactor](/impactor) 2.7.3.

## The short answer

- Pick **SideStore** if you want apps to refresh without a computer on the same network, and accept alpha-stage software.
- Pick **AltStore** if you want the longer-established project and are fine with AltServer on a computer, or with its Remote AltServer option.
- Pick **Impactor** only for a one-off install from a computer. The repository is archived, so it gets no new fixes.

## How each one refreshes apps

Apps signed with a free Apple Account expire after 7 days, so the refresh method is the main difference.

| | AltStore | SideStore | Impactor |
| --- | --- | --- | --- |
| Refreshes apps | In the background, through AltServer on a computer on the same Wi-Fi or connected by USB | On the device, through a local VPN (LocalDevVPN) | Re-sign and install again from the computer |
| Needs a computer after setup | Yes, or a Remote AltServer | No, only for the first install | Yes, for every install |
| Project status | Maintained, release 2.3 | Community maintained, alpha release | Repository archived |

AltStore's documentation says it tries to refresh apps automatically through the week, and recommends starting AltServer at computer startup. It also describes **Remote AltServers**, which let AltStore Classic install and refresh apps without your own computer, using LocalDevVPN and Wi-Fi (not cellular).

SideStore's FAQ says it resigns apps with your personal certificate, then uses a specially designed VPN to make iOS accept the install, and refreshes apps in the background. You need a computer only during installation.

## Computer needs

- **AltStore** installs through AltServer on Windows or macOS. The troubleshooting guide asks Windows users to install iTunes and iCloud from Apple's website, not from the Microsoft Store.
- **SideStore** cannot be opened straight from the phone. The first install comes from a computer, using a tool such as [iloader](/iloader) or Impactor. See our [iloader guide](/blog/iloader-guide) for that route.
- **Impactor** runs on Windows, macOS and Linux with the phone connected.

## Free Apple Account limits

Apple's limits apply to all three. The docs of the two active projects state:

- **3 active apps** at a time on a free account. AltStore lets you sideload more but keep only 3 active, and deactivating an app backs up its data. SideStore's FAQ counts SideStore itself in the 3.
- **10 App IDs.** AltStore says you can register up to 10 App IDs at a time, each lasting a week, and an app with extensions uses more than one. SideStore says at most 10 different apps in a week.
- A paid Apple Developer account removes the 3-app limit and extends the expiry to 365 days, according to SideStore's FAQ.

For the full explanation, see [free Apple Account sideloading limits](/blog/free-apple-account-sideloading-7-day-limit-explained).

## Maintenance and risks

- **AltStore** is open source under AGPL-3.0, with active documentation. Check [altstore.io](https://altstore.io) for current support and iOS versions, since the GitHub release only holds the app and AltServer comes from the website.
- **SideStore** labels its current release alpha, and its FAQ says the project is in a public beta state. Expect rough edges and read its issue tracker before you update iOS.
- **Impactor** is archived, so it is read-only and gets no updates. The last release still downloads, but a new iOS version may break it.

Any tool that signs with your Apple Account carries account risk. SideStore's FAQ says older, busy Anisette servers can cause Apple Account locks, and recommends official servers or your own.

## Decision table

| Your situation | Pick |
| --- | --- |
| You want to avoid keeping a computer on for refreshes | SideStore, or AltStore with a Remote AltServer |
| You already keep a Windows or Mac computer on at home | AltStore |
| You need one app installed once and have a computer in front of you | Impactor |
| You want the most actively documented option | AltStore |

## Switching between them

SideStore's FAQ says you can move apps from AltStore or Sideloadly: keep the original app on your phone, then sideload the same or a newer IPA through SideStore, and it should appear in your list with its data intact. We have not tested that.

## FAQ

### Is SideStore better than AltStore?

Not for everyone. SideStore refreshes on the device, but it is alpha software. AltStore is more established but needs AltServer or a Remote AltServer.

### Does Impactor still work?

The last release, 2.7.3, still downloads. Its repository is archived, so it will not be fixed if iOS changes break it.

### Which sideloader needs no computer after setup?

SideStore. AltStore can also work without your own computer through Remote AltServers.

### Can I use two at once?

They share the same free-account limits, so installing from both counts against the same 3 active apps and 10 App IDs.

---

*Toolbit is not affiliated with or endorsed by AltStore, SideStore, Impactor or Apple.*
