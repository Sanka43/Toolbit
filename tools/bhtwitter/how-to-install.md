---
title: "How to Install BHTwitter on iPhone: Jailbreak, IPA, TrollStore"
description: "Install BHTwitter 4.4 on iOS: rootless or rootfull package, sideloaded IPA, TrollStore build, or build it yourself with Theos or GitHub Actions."
---

# How to install BHTwitter

BHTwitter is a tweak for the Twitter (X) app on iOS, so installing it means adding a tweak to that app. The project offers four builds: rootless, rootfull, sideloaded and TrollStore. These steps follow the project's [README](https://github.com/BandarHL/BHTwitter#readme) and the 4.4 release. The README does not include a step-by-step install guide for the downloaded files, so where it is silent this page says so and gives general pointers. Toolbit is not affiliated with BHTwitter, Twitter or X, and we have not tested these steps ourselves.

## Before you start

- **Read the warning.** The README says X added attestation to block third-party and modified clients, so sign-in and Tweeting may not work, and the maintainers cannot change that.
- **Pick your route.** Jailbroken device: use a `.deb`. TrollStore device: use the TrollStore build. Anything else: use a sideloaded app.
- **Your own app for IPA builds.** Sideloaded and TrollStore builds you make yourself need a decrypted IPA of the app. The README expects you to provide it. Toolbit does not supply or link to one.
- **Minimum iOS version.** The README does not state one. Check the repository before you install.

## Step 1: Download from the official source

Use the download button on the [BHTwitter page](/bhtwitter) or open the [latest release](https://github.com/BandarHL/BHTwitter/releases/latest). Release 4.4 has `com.bandarhl.bhtwitter_4.4-1+debug_iphoneos-arm64.deb` (rootless), `com.bandarhl.bhtwitter_4.4-1+debug_iphoneos-arm.deb` (rootfull), `BHTwitter-sideloaded.ipa` and `BHTwitter-trollstore.tipa`. Only download files from the project's own release page.

## Install on iPhone and iPad (iOS)

### Route A: jailbroken device (rootless or rootfull)

The README says rootless builds are `arm64` packages and rootfull builds are `arm` packages.

1. Check whether your jailbreak is rootless or rootfull. This depends on the jailbreak you use.
2. Download the matching `.deb`: `iphoneos-arm64` for rootless, `iphoneos-arm` for rootfull.
3. Install the package with your jailbreak's package manager or a file installer. The README gives no further steps for this.
4. Make sure the official Twitter/X app is installed, then open it and look for the BHTwitter options in its settings.

### Route B: TrollStore

The README lists a TrollStore build. It says that when you build it yourself you get `BHTwitter-trollstore.ipa`, and the release provides `BHTwitter-trollstore.tipa`.

1. Make sure TrollStore works on your device. The README gives no TrollStore setup steps.
2. Download `BHTwitter-trollstore.tipa` from the release.
3. Open the file with TrollStore and install it.

### Route C: sideloaded IPA

1. Download `BHTwitter-sideloaded.ipa` from the release.
2. Sign and install it with a sideloading tool such as [Feather](/feather) or [Ksign](/ksign), using your own certificate or account. These tools are suggestions of ours, not part of the BHTwitter README.
3. Trust the profile if iOS asks, then open the app.

The README does not describe what the prebuilt IPA contains, so read the release page before you rely on it.

## Build it yourself with GitHub Actions

This route builds an IPA or package in your own copy of the repository.

1. Fork the repository.
2. Enable workflows in the **Actions** tab of your fork.
3. Select the **Build and Release BHTwitter** workflow.
4. Choose the deployment type: `rootfull`, `rootless`, `sideloaded` or `trollstore`.
5. For sideloaded and TrollStore, enter a valid URL to a decrypted IPA. For rootfull and rootless, the README says any value works.
6. Run the workflow and wait for it to finish, then download the result from the releases of your fork.

## Build it yourself locally

The README describes a local build with Theos.

1. Install [Theos](https://github.com/theos/theos).
2. For sideload or TrollStore builds, install [cyan](https://github.com/asdfzxcvbn/pyzule-rw).
3. Clone the repository with its submodules and make the script executable:

```bash
git clone --recursive https://github.com/BandarHL/BHTwitter
cd BHTwitter
chmod +x ./build.sh
./build.sh [OPTIONS]
```

The options are:

- `--rootfull` for a rootfull package.
- `--rootless` for a rootless package.
- `--trollstore` for a TrollStore build.
- No option, or `--sideloaded`, for a sideloaded build.

For sideloaded and TrollStore builds, place your IPA in the `packages` folder first. The README says it must be named `com.atebits.Tweetie2.ipa`. The output appears in the same folder. Rootless and rootfull builds need no IPA.

## First start and settings

After installation, open the app and check its settings for the BHTwitter options. The README does not say where in the settings they sit, so look through the settings screens. The README also says it relies heavily on feature flags, so if one option does nothing, X has most likely removed support for it.

## Update and uninstall

- **Updating.** Download the newer release from the [releases page](https://github.com/BandarHL/BHTwitter/releases) and repeat the route you used. Build routes need a new run of the workflow or script.
- **Uninstalling.** On a jailbroken device, remove the tweak in your package manager. For a TrollStore or sideloaded app, delete the app like any other. The README gives no uninstall steps, so these are general suggestions.

## Troubleshooting

### I cannot sign in or send a Tweet

The README says X attestation blocks modified clients and that the maintainers cannot fix it. It asks users not to open issues about it.

### A feature does nothing

The README says features rely on feature flags. If X removed support for one, the feature stops working.

### The app crashes

The 4.4 release note says it fixes "all the crashes in the newer versions". Make sure you use the latest release and a build that matches your device type.

### The GitHub Actions build fails

For sideloaded and TrollStore builds the IPA URL must be valid and point directly to the file. Check the workflow log for the exact error.

### I cannot tell which package I need

Rootless builds are `arm64` and rootfull builds are `arm`, according to the README. Check which type your jailbreak uses.

For what the tweak does and its limits, see the [BHTwitter page](/bhtwitter).
