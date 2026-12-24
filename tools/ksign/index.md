---
title: "Ksign: Free iOS IPA Signer, the Esign-Style App"
description: "Ksign is a free, open-source iOS and iPadOS code-signing app with an Esign-style interface, built on Feather. Download v1.6 and sign IPA files on your device."
---

# Ksign

**Ksign is a free, open-source code-signing app for iPhone and iPad that signs IPA files and installs them on the device, with an interface modelled on Esign.** It is released under the GPL-3.0 license by [Nyasami](https://github.com/Nyasami/Ksign). The latest release on GitHub is **v1.6** (24 May 2026), which ships one file, `Ksign.ipa` (about 15.6 MiB).

Toolbit is not affiliated with Ksign or its author. The official source is the [Ksign GitHub repository](https://github.com/Nyasami/Ksign). The README warns that the project has no website outside GitHub and that sites hosting copies of the app are often malicious, so download only from the repository.

## What is Ksign?

Ksign is a **sideloading app**. Sideloading means installing an app that did not come from the App Store. An iOS app file is an **IPA**, and iOS only runs one that carries a valid code signature. A signing app re-signs the IPA with certificate material so the phone accepts it.

The README describes Ksign as "yet another codesigning app" and asks what would happen "if Feather and Esign had a child". The author says Esign reached end of service and many people moved to other signing apps. Ksign takes [Feather](/feather) as its base and recreates the Esign look as closely as possible, so Esign users feel at home and switch apps less.

The README gives a second reason: the app was built for the product manager Khoindvn to share his certificates, so more people can sideload without buying a certificate themselves. Sections below explain what that means for you in practice.

## What Ksign can do

These points come from the README and the v1.6 release notes:

- **Sign and install IPA files** from the device.
- **Esign-style interface** on top of Feather's code.
- **Bulk install** (new in v1.6): install several apps in one go.
- **idevice installation method** (new in v1.6) and **RSD support** (new in v1.6, contributed by claration, the author of Feather).
- **Tweak injection** with an injection path setting, and **injection into app extensions** (v1.6).
- **`.bundle` files as tweaks**, copied into the app (v1.6, community contribution).
- **iOS 26 optimization** (v1.6).
- **Fixes in v1.6**: an empty display name in `Info.plist`, the URL scheme for Ksign, and signing of apps with unusual bundles.
- **Translations**: v1.6 updated German, Russian, Arabic and Vietnamese.

The release notes are the source for version-specific items. The README does not list further features, so this page does not either.

## How Ksign fits the sideloading landscape

iOS sideloading tools fall into three groups. **Companion-app tools** such as [AltStore](/altstore) sign with a free Apple ID and renew the signature every week. **Computer installers** such as [iloader](/iloader) and [Impactor](/impactor) push an IPA to the phone over USB. **On-device signers** such as Ksign and [Feather](/feather) take an IPA and certificate material and do the signing on the phone itself.

On-device signers suit people who already have signing material and want to manage apps without a computer. They also depend on that material staying valid. If you are choosing between Ksign and Feather, the practical difference is the interface (Esign-style or Feather's own) and the release pace shown in the table below. Both are open source under GPL-3.0, so you can read the code in each repository before you install.

## Requirements

- An **iPhone or iPad**. The Xcode project in the repository sets the iOS deployment target to 16.0, so iOS 16 or newer is the practical floor.
- **Signing material.** Ksign signs with a certificate. You can use your own developer certificate and provisioning profile. The README also says the app lets people use certificates shared by Khoindvn. Details of that process are not in the README, so check the project's [issues page and Discord](https://github.com/Nyasami/Ksign-public/issues) linked from it.
- A way to put `Ksign.ipa` on the phone the first time. The [install guide](/ksign/how-to-install) covers this.

## How Ksign compares

| | Ksign | Feather |
|---|---|---|
| Base | Built on Feather's code | The original app |
| Interface | Modelled on Esign | Feather's own |
| Latest release on GitHub | v1.6, 24 May 2026 | v2.10.1, 9 December 2026 |
| License | GPL-3.0 | GPL-3.0 |
| Install methods | idevice method and RSD support added in v1.6 | Local server and pairing routes |

See the [Feather page](/feather) for that app. [AltStore](/altstore) and [SideStore](/sidestore) are a different style of sideloader that sign with a free Apple ID and refresh apps on a weekly cycle. For a computer-based installer, see [iloader](/iloader) or [Impactor](/impactor).

## Limits and things to know

- **It is not a certificate provider.** Ksign signs; the certificate comes from you or from a source you choose. Certificates that are shared or issued by others can be revoked at any time, and apps signed with a revoked certificate stop opening. This is how Apple's signing works, not a statement from the project.
- **Check where certificates come from.** Using certificates you do not control is a trust and legal question you should weigh yourself. Toolbit does not supply or recommend certificates.
- **Signing does not make an app safe.** Only install IPA files from sources you trust.
- **Release pace.** The v1.6 notes say it had been about half a year since the previous release. The latest release on GitHub is from May 2026, so check the repository for newer activity.
- **Support is on GitHub and Discord.** The README points to an issues page (Ksign-public) and a Discord server.
- **Apple can change the rules.** Sideloading depends on Apple's signing system.

## Download

The latest release is **v1.6**, published on 24 May 2026, with one asset: `Ksign.ipa` (about 15.6 MiB). Use the download button on this page, or open the [GitHub releases page](https://github.com/Nyasami/Ksign/releases/latest). Size is as listed by GitHub for this release. The how-to guide explains [how to install Ksign](/ksign/how-to-install).

## FAQ

### What is Ksign?

Ksign is a free, open-source iOS and iPadOS code-signing app. It signs IPA files and installs them on the device, and its interface is modelled on Esign.

### Is Ksign free?

Yes. The app is open source under the GPL-3.0 license. The signing certificate is a separate matter: you need one from the Apple Developer Program or another source.

### What is the difference between Ksign and Feather?

Ksign is built on Feather's code and recreates the Esign interface. Feather has its own interface and a more recent release (v2.10.1). See the [Feather page](/feather).

### Does Ksign need a computer?

Ksign signs and installs on the device. The first install of the `.ipa` needs another sideloading method, which may use a computer. The README does not say more about pairing or other install requirements.

### Which iOS version does Ksign need?

The repository's Xcode project targets iOS 16.0. The v1.6 release notes say the app is optimized for iOS 26.

### Where do I get Ksign safely?

Only from the [official GitHub releases](https://github.com/Nyasami/Ksign/releases/latest). The README warns that other sites hosting Ksign are often malicious.

### Does Ksign collect data?

The README makes no statement about analytics or tracking, so this page makes none either. Read the source code in the repository if this matters to you. Toolbit has no access to what you do inside the app.

### How do I install Ksign?

Download `Ksign.ipa` from the latest release and install it with a sideloading method, then add your certificate in the app. See the [Ksign install guide](/ksign/how-to-install).
