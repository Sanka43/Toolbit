---
title: "How to Install Ksign on iPhone and iPad (IPA Signer)"
description: "Step-by-step guide to installing Ksign v1.6 on iOS: get Ksign.ipa, install it, add a certificate, sign an app and fix common errors."
---

# How to install Ksign

Ksign is installed like any other sideloaded app. You download `Ksign.ipa` from the official GitHub release and put it on your iPhone or iPad. After that, Ksign signs and installs other apps. These steps follow the project's [README](https://github.com/Nyasami/Ksign#readme) and the v1.6 release notes. Toolbit is not affiliated with the project.

## Requirements

- An **iPhone or iPad**. The Xcode project sets the iOS deployment target to 16.0.
- **Signing material**: your own developer certificate and provisioning profile, or a certificate source you trust. The README mentions certificates shared by Khoindvn, but does not describe the steps.
- Another sideloading method to install `Ksign.ipa` the first time.

## Step 1: Download Ksign.ipa

Use the download button on the [Ksign page](/ksign), or open the [latest release](https://github.com/Nyasami/Ksign/releases/latest) and download `Ksign.ipa` (about 15.6 MiB in v1.6). The README warns that websites hosting copies of Ksign are often malicious, so use GitHub only.

## Step 2: Install Ksign

Pick one method. The README gives no install procedure of its own, so these are the common ways to install any IPA.

### With Feather

If you already use [Feather](/feather), add `Ksign.ipa` to its library, sign it with your certificate and install it. Ksign is built on Feather, so the steps feel familiar.

### With AltStore or SideStore

Open the IPA in [AltStore](/altstore) or [SideStore](/sidestore) and install it. Both use a free Apple ID, so Ksign will need refreshing on their schedule.

### With a computer tool

Desktop sideloaders such as [iloader](/iloader) or [Impactor](/impactor) can install an IPA over USB. Pick the one you already use, add `Ksign.ipa` and follow its prompts.

## Step 3: Add a certificate in Ksign

1. Open Ksign and find its certificate section.
2. Import your certificate file with its password and the provisioning profile, if you have your own.
3. If you use a shared certificate, follow the instructions given by its source. The README does not cover that process, so ask on the project's issues page or Discord.

Remember that a certificate you do not control can be revoked, and the apps signed with it stop opening.

## Step 4: Sign and install an app

1. Import an IPA into Ksign.
2. Choose the signing options you need. In v1.6 these include an injection path for tweaks, injection into app extensions and `.bundle` files as tweaks.
3. Sign the app and install it. v1.6 adds bulk install for several apps and an idevice installation method.

## After the install: keep it working

- **Note the certificate you used.** If apps stop opening, the first thing to check is whether the certificate behind them is still valid.
- **Keep a copy of `Ksign.ipa`.** If you need to reinstall, a saved copy of the exact release you used saves a download. Check the checksums or the size on the releases page (16,394,645 bytes for v1.6) before you reuse it.
- **Update from GitHub only.** When a new release appears, download it from the same repository and install it over the old one with the same method.
- **Back up what matters.** Signed apps depend on your signing material, so keep your own copies of the certificate files in a safe place.

## Troubleshooting

### The app will not sign

Check that the certificate and profile match and are still valid. v1.6 fixed signing for apps with unusual bundles, and for apps whose `Info.plist` has an empty display name. Make sure you run v1.6 or newer.

### The app stops opening after a while

The certificate may have been revoked or expired. Sign the app again with a valid certificate.

### The install does not start

Try another install method in the app. v1.6 added the idevice method. If a method needs a pairing file or VPN, set that up first. The README does not give details, so check the issues page.

### A link to Ksign does not open the app

v1.6 includes a fix for the URL scheme. Update to the latest release.

### Where do I get help or request a feature?

The README points to the [Ksign issues page](https://github.com/Nyasami/Ksign-public/issues) and to a Discord server linked from the README.

### Is there a newer version?

Check the [releases page](https://github.com/Nyasami/Ksign/releases). The latest listed on GitHub when this page was written is v1.6.
