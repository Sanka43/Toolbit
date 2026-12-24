---
title: "BHTwitter: Twitter/X Tweak for iOS (Download)"
description: "BHTwitter is a free iOS tweak for the Twitter/X app: video downloads, themes, custom tab bar, undo Tweet. Rootless, rootfull, IPA and TrollStore builds."
---

# BHTwitter

**BHTwitter is a tweak for the Twitter (X) app on iOS that adds video downloads, themes, a custom tab bar, an app icon changer and other options.** It is not a standalone app. It modifies the official app, and the project publishes it as rootless and rootfull jailbreak packages, a sideloaded IPA and a TrollStore build. The latest GitHub release is **4.4** (13 May 2025), and its note reads "Fix all the crashes in the newer versions." The README also warns that sign-in and Tweeting may fail, because X added attestation that blocks modified clients.

The project is by [BandarHL](https://github.com/BandarHL/BHTwitter). Toolbit is not affiliated with BHTwitter, its author, Twitter, X or X Corp. The official source is the [GitHub repository](https://github.com/BandarHL/BHTwitter). Everything here comes from the README and the 4.4 release page. We have not run the tweak ourselves.

## What is BHTwitter?

The README describes BHTwitter as "an awesome tweak for Twitter that enhances your experience with additional features and customization options." It says you can get rid of ads and gain access to Twitter Blue features for free. The project name, package name (`com.bandarhl.bhtwitter`) and README all use the older Twitter name.

The README adds one caveat about how the features work: "we heavily rely on feature flags. If a feature doesn't work anymore, it's because Twitter most likely removed support for it." So a feature listed below may stop working when the app changes.

## Features in detail

The README groups the features into four lists.

### General enhancements

- Download videos, even from private accounts.
- Load photos in the highest quality available.
- Save Tweets as images.
- Undo Tweet.
- Enable voice Tweets and voice messages in DMs.
- Enable the new DM search UI.

### UI customization

- Custom tab bar.
- Themes, like Twitter Blue.
- App icon changer.
- Font changer.
- Padlock.
- Disable the edge-to-edge Tweet style.
- Always open links in Safari.
- Hide the Spaces bar.
- Hide topic Tweets.
- No history feature.
- Disable RTL (right-to-left).
- Disable the video layer caption.

### Interaction and behavior

- Twitter Circle feature.
- Copy profile information.
- Translate bio.
- Confirm alerts before you Tweet, Like or Follow.

### Developer tools

- FLEX, a debugging tool.

## Platforms and requirements

BHTwitter is for iOS only. The README does not state a minimum iOS version, so this page does not either. What it does list is four deployment types:

| Type | What the README says |
|---|---|
| Rootless | A `.deb` package built for rootless jailbreaks (`arm64`) |
| Rootfull | A `.deb` package built for rootfull jailbreaks (`arm`) |
| Sideloaded | An IPA you install with a sideloading tool |
| TrollStore | A build for TrollStore |

For the sideloaded and TrollStore builds you also need the official app as a decrypted IPA. The README says to provide a valid URL to a decrypted IPA when you build with GitHub Actions, or to put the IPA in the `packages` folder when you build locally. Toolbit does not supply or link to such a file.

## Downloads and versions

The 4.4 release on GitHub has four files:

| File | Size on GitHub |
|---|---|
| `com.bandarhl.bhtwitter_4.4-1+debug_iphoneos-arm64.deb` | 7.0 MiB |
| `com.bandarhl.bhtwitter_4.4-1+debug_iphoneos-arm.deb` | 7.0 MiB |
| `BHTwitter-sideloaded.ipa` | 159 MiB |
| `BHTwitter-trollstore.tipa` | 159 MiB |

The download button on this page uses the `arm64` package, which the README says is the rootless build. The README describes the rootfull build as the `arm` package. It does not explain what the prebuilt IPA and TIPA contain, so read the release page before you use them.

The README's build instructions name the rootless output `com.bandarhl.bhTwitter_4.2_iphoneos-arm64.deb` and the rootfull one `com.bandarhl.bhTwitter_4.2_iphoneos-arm.deb`. Those examples show an older version number and different capitalization, while the 4.4 release files use lowercase names.

## Build it yourself

The README lets you build BHTwitter instead of downloading a release.

- **Locally.** Install Theos, and cyan for sideload or TrollStore builds. Clone the repository with `--recursive`, make `build.sh` executable and run it with `--rootfull`, `--rootless`, `--trollstore` or `--sideloaded`. No option means a sideloaded build.
- **GitHub Actions.** Fork the repository, enable workflows, run "Build and Release BHTwitter" and choose `rootfull`, `rootless`, `sideloaded` or `trollstore`. For sideloaded and TrollStore you provide the URL of a decrypted IPA. For the two jailbreak types any value works.

The [install guide](/bhtwitter/how-to-install) walks through each route.

## Licence

The repository has no licence file, so Toolbit shows no licence for this tool. We also show no screenshots, because without a licence we have no stated permission to reuse the project's images. The README has four, which you can view in the [repository](https://github.com/BandarHL/BHTwitter#screenshots).

## How BHTwitter compares

The README does not compare BHTwitter with other tweaks or clients, so this page does not rank it against any. What the README does say:

- **The official app.** BHTwitter modifies it. It does not replace it.
- **Third-party clients.** The README warning says X added attestation "to prevent the use of third-party or modified clients", and that the maintainers cannot do anything against it.

For other iOS tools in the catalogue, see [YTLite](/ytlite), a tweak for the YouTube app, and [Feather](/feather), which signs and installs apps. All are in [mobile tools](/mobile-tools).

## Limits and things to know

- **Sign-in and Tweeting may fail.** The README asks users not to open issues about them, because X attestation blocks modified clients and "we cannot do anything against this".
- **Features depend on feature flags.** If X removes support for a flag, the matching feature stops working.
- **Needs your own app.** The sideloaded and TrollStore builds need a decrypted IPA, which the README expects you to provide.
- **No stated minimum iOS version.** The README does not list one.
- **Recent activity.** The 4.4 release is from 13 May 2025. Check the repository for newer commits before you rely on it.
- **Terms of service.** Modifying the app may go against the terms of X. This page makes no claim about legality, and you are responsible for how you use it.
- **Untested here.** Toolbit has not run BHTwitter. Features come from the README only.

## FAQ

### What is BHTwitter?

BHTwitter is a tweak for the Twitter (X) app on iOS by BandarHL. It adds features such as video downloads, themes, a custom tab bar, an app icon changer and undo Tweet.

### Is BHTwitter free?

The README mentions no payment, and the releases are downloadable from GitHub. The repository has no licence file, so no licence terms are stated.

### Is BHTwitter an app?

No. It is a tweak that changes the official Twitter/X app. You install it on a jailbroken device, inject it with TrollStore, or sideload a modified app.

### Can I still sign in and Tweet with BHTwitter?

The README says X added attestation that blocks modified clients, so sign-in and Tweeting may fail, and the maintainers cannot fix it. It asks users not to report these problems as issues.

### Which iOS versions does it support?

The README does not say. Check the release page and repository issues before you install.

### What is the difference between the rootless and rootfull packages?

The README builds a rootless package as an `arm64` `.deb` and a rootfull package as an `arm` `.deb`. Pick the one that matches how your jailbreak works.

### Does BHTwitter work on Android?

No. The README describes it only as a tweak for Twitter on iOS, and the release contains only iOS files.

### Does Toolbit provide a decrypted IPA?

No. Toolbit links only to the project's GitHub releases. The README expects you to provide your own decrypted IPA for sideloaded and TrollStore builds.

### Is Toolbit affiliated with BHTwitter or X?

No. Toolbit is an independent catalogue of open tools. It is not affiliated with BHTwitter, its author, Twitter or X Corp.
