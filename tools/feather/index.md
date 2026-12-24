---
title: "Feather: Free On-Device iOS IPA Signer and Installer"
description: "Feather is a free, open-source iOS and iPadOS app that signs and installs IPA files on your device with your own Apple Developer certificate. Download v2.10.1."
---

# Feather

**Feather is a free, open-source app for iPhone and iPad that signs IPA files and installs them on the device itself, using a certificate from the Apple Developer Program.** It is released under the GPL-3.0 license by [claration (Samara)](https://github.com/claration/feather). The latest release on GitHub is **v2.10.1** (9 December 2026), which ships `Feather.ipa` for iOS and iPadOS and `Feather_Catalyst.zip`, a Mac Catalyst build.

Toolbit is not affiliated with Feather or its author. The official source is the [Feather GitHub repository](https://github.com/claration/feather). Toolbit only links to the files published there.

## What is Feather?

Feather is a **sideloading app**. Sideloading means installing an app that did not come from the App Store. An app file for iOS is called an **IPA** (iOS App Store Package). iOS only runs an IPA if it carries a valid code signature, so a sideloading tool has to re-sign the file before it can be installed.

The repository describes Feather as a free on-device iOS/iPadOS application manager and installer that uses certificates that are part of the Apple Developer Program. In practice that means you bring your own signing material, a `.p12` certificate and a `.mobileprovision` profile, and Feather does the signing and the installing on the phone. Its [how-it-works notes](https://github.com/claration/feather/blob/main/.github/HOW_IT_WORKS.md) say signing is done with Zsign, an open-source signing library, working from your IPA, `.p12` and `.mobileprovision`.

Feather is a different kind of tool from [AltStore](/altstore) and [SideStore](/sidestore). Those apps sign with a free Apple ID and need to refresh the apps every week. Feather is meant for people who already have a developer certificate.

## What Feather can do

These come from the project's README and release notes:

- **Sign and install apps** directly on the device.
- **A clean, user-friendly interface**, according to the README.
- **AltStore repository support.** You can add AltStore-style sources and install apps listed in them. The v2.10.1 release also added MikeBuildsApps as a default source.
- **App and certificate details.** View detailed information about your apps and certificates. v2.10.1 added minimum iOS information to the app details.
- **Signing options** for modifying an app, such as its appearance and support for the Files app. They include patching apps for compatibility and for Liquid Glass, Apple's newer interface style. v2.10.1 added an option to force-disable Liquid Glass and an option to merge entitlements.
- **Tweak support** for advanced users, using [Ellekit](https://github.com/tealbathingsuit/ellekit) for injection. Feather can inject `.deb` and `.dylib` files.
- **An update checker** for the apps in your library (new in v2.10.1).
- **Localization.** All translations live in `Feather/Resources/Localizable.xcstrings`, and v2.10.1 added Korean.
- **No tracking or analytics**, which is the project's own statement in its README.

## How Feather installs apps

The project explains two ways to hand a signed IPA to iOS:

1. **Local server install.** Feather serves the IPA from a server on the device and starts the install through an `itms-services://` link. Because of entitlement changes in iOS 18, the project describes an alternative that uses a small HTTPS helper (plistserver, run as plistworker) to supply the manifest while the files stay on your phone.
2. **Pairing install.** Feather connects to the device's own install service, uploads the IPA and asks it to install. This needs a **pairing file** and a VPN on the phone. The README's release note points to Impactor for retrieving a pairing file, so you need a computer once for the initial setup. The project says the pairing route is more reliable than the server route.

You do not need to understand the details to use the app. The point to know is that both routes are why the setup involves either an HTTPS helper or a pairing file. The [install guide](/feather/how-to-install) lists what to prepare.

## Requirements

- An **iPhone or iPad**. The Xcode project in the repository sets the iOS deployment target to 16.0, so iOS 16 or newer is the practical floor. Check the app's details page for the minimum iOS version of each app you sign.
- A **developer certificate** (`.p12`) and its **provisioning profile** (`.mobileprovision`) from the Apple Developer Program. Apple's program is a paid membership, so check Apple's current terms and price.
- A way to install Feather itself the first time. The [install guide](/feather/how-to-install) covers this.
- For the pairing install route, a pairing file and a VPN app, as described above.

## How Feather compares

| | Feather | AltStore / SideStore |
|---|---|---|
| Signing material | Your own developer certificate (`.p12` and `.mobileprovision`) | A free Apple ID |
| Where signing happens | On the device | AltStore uses a companion computer app; SideStore refreshes on the device |
| License | GPL-3.0 | See each project's page |
| Sources | AltStore-style repositories | Their own source catalogues |

Both approaches have limits. A free Apple ID gives short-lived signatures that must be renewed. A paid developer certificate lasts longer, but it costs money and Apple can revoke it. Feather's changelog mentions a fix for a crash while checking certificate revocation, so revoked certificates are a case the app has to deal with.

## Limits and things to know

- **You need your own certificate.** Feather does not provide one. If you do not hold a developer certificate, one of the Apple-ID-based tools above is the usual choice.
- **Signing does not make an app safe.** Only install IPA files from sources you trust. Toolbit does not host or review the apps you load into Feather.
- **The Mac Catalyst build is a separate download.** The release notes mention Mac Catalyst import fixes. The README does not describe the Catalyst build in detail, so treat it as an extra file from the release and check the repository for current status.
- **Install options depend on iOS.** The author notes that iOS 18 changed what apps may do during installs, which is why there are two install routes.
- **Apple can change the rules.** Sideloading depends on Apple's signing system, so any release can break or change how it works.

## Download

The latest release is **v2.10.1**, published on 9 December 2026. It has two assets:

- `Feather.ipa` (about 13.5 MiB), the app for iOS and iPadOS.
- `Feather_Catalyst.zip` (about 21.8 MiB), the Mac Catalyst build.

Use the download button on this page for the latest asset, or open the [GitHub releases page](https://github.com/claration/feather/releases/latest). The README also offers an "Add AltSource" button for installing from the project's own AltStore repository file. Sizes are as listed by GitHub for this release.

## FAQ

### What is Feather?

Feather is a free, open-source iOS and iPadOS app that signs IPA files and installs them on the device itself, using a certificate from the Apple Developer Program.

### Is Feather free?

Yes. The app is free and open source under the GPL-3.0 license. You still need your own developer certificate from the Apple Developer Program, which Apple sells as a paid membership.

### Does Feather need a computer?

For daily use, no: signing and installing happen on the phone. For the pairing install route, the project says you need a computer for the initial setup to get a pairing file. The server install route does not need one.

### Does Feather work without a developer certificate?

No. Feather is built for developer certificates. The README describes it as a sideloading app meant for developer certificates.

### Which iOS version does Feather need?

The repository's Xcode project targets iOS 16.0. The release notes say Feather also shows the minimum iOS version of each app in its details view.

### What is the difference between Feather and AltStore or SideStore?

AltStore and SideStore sign with a free Apple ID and refresh apps on a weekly cycle. Feather works with a developer certificate you provide. Feather can also add AltStore-style sources. See the [AltStore](/altstore) and [SideStore](/sidestore) pages.

### Does Feather collect data?

The project states in its README that it has no tracking or analytics. Toolbit has no access to what you do inside the app.

### How do I install Feather?

Download `Feather.ipa` from the latest release and install it with a sideloading tool, then add your certificate in the app. The steps are in the [Feather install guide](/feather/how-to-install).
