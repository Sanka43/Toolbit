---
title: "How to Install Feather on iPhone and iPad (IPA Signer)"
description: "Step-by-step guide to installing Feather v2.10.1 on iOS: get Feather.ipa, install it, add your certificate, sign an app and fix common errors."
---

# How to install Feather

Feather is installed like any other sideloaded app: you download `Feather.ipa` from the official GitHub release and put it on your iPhone or iPad. After that, Feather signs and installs other apps itself. These steps follow the project's [README](https://github.com/claration/feather#readme), its [how-it-works notes](https://github.com/claration/feather/blob/main/.github/HOW_IT_WORKS.md) and the v2.10.1 release notes. Toolbit is not affiliated with the project.

## Requirements

- An **iPhone or iPad**. The Xcode project sets the iOS deployment target to 16.0.
- A **developer certificate** (`.p12` file with its password) and a matching **`.mobileprovision`** profile from the Apple Developer Program. Feather does not supply these.
- A way to install `Feather.ipa` the first time (see the methods below).
- For the pairing install route only: a **pairing file** and a VPN app (the how-it-works notes name LocalDevVPN).

## Step 1: Download Feather.ipa

Use the download button on the [Feather page](/feather), or open the [latest release](https://github.com/claration/feather/releases/latest) and download `Feather.ipa` (about 13.5 MiB in v2.10.1). Only download from the `claration/feather` repository.

## Step 2: Install Feather with a sideloading tool

The README gives two shortcuts: an **Add AltSource** button that adds the project's repository to AltStore-compatible apps, and a direct link to the latest `Feather.ipa`. Pick one method.

### With AltStore or SideStore

Open the IPA in [AltStore](/altstore) or [SideStore](/sidestore), or add the Feather source from the README, and install it from there. Both use a free Apple ID, so Feather will then need refreshing on their schedule.

### With a computer tool

Desktop sideloaders such as [iloader](/iloader) or [Impactor](/impactor) can install an IPA over USB. Choose the one you already use, add `Feather.ipa` and follow its prompts.

## Step 3: Add your certificate in Feather

1. Open Feather and find its certificate section.
2. Import your `.p12` file, enter its password and import the `.mobileprovision` profile.
3. Check the certificate details screen. Feather shows information about your certificates, so you can see that it was accepted.

## Step 4: Sign and install an app

1. Add an IPA to the library, either by importing a file or from a source (an AltStore repository).
2. Open the app's page and pick the signing options you need, for example Liquid Glass patching, entitlements merging or a tweak (`.deb` or `.dylib`).
3. Sign the app and install it. Feather uses the install route set in its settings.

The v2.10.1 release also added an alert before a download starts from a URL scheme, so you will see a prompt when a link tries to start one.

## Step 5: Choose the install route

Feather's how-it-works notes describe two routes:

- **Server route.** Works without a computer. The project says it is less reliable. It relies on a local HTTPS server and an outside helper that supplies the install manifest.
- **Pairing route.** Needs a pairing file and a VPN, so you need a computer for the first setup. The release notes recommend Impactor for retrieving the pairing file.

## Troubleshooting

### The app will not sign or install

Check that your certificate and profile match, that the profile is not expired and that the certificate has not been revoked. The v2.10.1 notes include a fix for a crash while checking certificate revocation, so update to the latest version first.

### The install does not start

On iOS 18 the server route depends on a Safari web view and the helper service. Try the pairing route, which the project describes as more reliable.

### Pairing install fails

Confirm that the VPN is on and that the pairing file is current. Retrieve a new pairing file with Impactor if the old one stopped working.

### Importing on Mac Catalyst fails

v2.10.1 includes a fix for Mac Catalyst importing issues. Update to the latest `Feather_Catalyst.zip`.

### An app asks for a higher iOS version

Open the app's details in Feather. v2.10.1 shows the minimum iOS information there.

### Where do I report a bug?

Open an issue in the [Feather repository](https://github.com/claration/feather/issues). Include your Feather and iOS versions.
