---
title: "YTLite (YouTube Plus): YouTube Tweak for iOS"
description: "YTLite, now called YouTube Plus, is an iOS tweak for the YouTube app with 100+ options: downloads, SponsorBlock, PiP and 4K. Needs a subscription."
---

# YTLite (YouTube Plus)

**YTLite, now named YouTube Plus, is a tweak for the YouTube app on iOS that adds over a hundred customizable options, including downloads, interface changes, player settings and built-in SponsorBlock.** It is not a standalone app. It adds a "YouTube Plus" section to the settings of a YouTube app that you have already modified or jailbroken. The latest GitHub release is **v6.0.3** (21 December 2026), and the README lists YouTube 21.50.4 as the latest confirmed compatible version. Since version 5.2 the README says it requires a subscription, and 5.2b4 is the last free version.

The project is by [dayanch96](https://github.com/dayanch96/YTLite). Toolbit is not affiliated with YTLite, its author, YouTube or Google. The official source is the [GitHub repository](https://github.com/dayanch96/YTLite). Everything on this page comes from the README, its English FAQ and the v6.0.3 release. We have not run the tweak ourselves.

## What is YTLite?

YTLite is the former name of the project. The README title now reads "YouTube Plus (ex. YTLite)", and the repository, the release files and the package name (`com.dvntm.ytlite`) still carry the old name. The README describes it as "a flexible enhancer for YouTube on iOS". Instead of replacing YouTube with another app, it changes how the official YouTube app looks and behaves.

Its settings live inside YouTube. The README says "YouTube Plus preferences can be found in the YouTube Settings". There is no separate icon to open. After you install the tweak, you open the YouTube app, go to its settings and find the YouTube Plus entry there.

## Features in detail

The README groups the main features like this:

- **Downloads.** Save videos, audio (with audio track selection), thumbnails, posts and profile pictures.
- **Copying.** Copy video, comment and post information.
- **Interface customization.** Remove elements from the feed, reorder tabs, turn on an OLED mode and use a Shorts-only mode.
- **Player settings.** Gestures, a default video quality and a preferred audio track.
- **Settings management.** Save, load and restore your settings, and clear the cache once or automatically each time the app starts.
- **SponsorBlock.** Built in, so no separate tweak is needed.
- **And more.** The README closes the list with "and much, much more", and describes the whole package as having over a hundred options.

### Bundled tweaks

The release also integrates several other tweaks that the README describes in its "Tweak Integration Details" section. You can choose which of them to include when you build your own app with GitHub Actions (see the [install guide](/ytlite/how-to-install)).

| Tweak | Author | What the README says it does |
|---|---|---|
| YouPiP | PoomSmart | Enables the native Picture-in-Picture feature for videos in the iOS YouTube app |
| YTUHD | PoomSmart | Unlocks 1440p (2K) and 2160p (4K) resolutions |
| Return YouTube Dislikes | PoomSmart | Brings back dislikes on the YouTube app |
| YouQuality | PoomSmart | Lets you view and change video quality from the video overlay |
| DontEatMyContent | therealFoxster | Stops the notch or Dynamic Island from cutting into 2:1 video content |

The README says each tweak has its own preferences in the YouTube settings: YouPiP, Return YouTube Dislikes and DontEatMyContent in the main YouTube settings, YTUHD under "Video quality preferences" and YouQuality under "Video overlay".

## Platforms and requirements

YTLite is for iOS only. The README and its FAQ give these requirements:

| Item | What you need |
|---|---|
| Device | An iPhone or iPad running iOS 14 or newer |
| YouTube app | The official YouTube app, at a version your iOS release supports |
| Install route | A jailbreak, TrollStore with TrollFools, or a YouTube app that has the tweak built in |
| Subscription | Required from version 5.2 onward, according to the README |

The FAQ lists the newest YouTube version each iOS release can run if you sideload onto a device that is not jailbroken:

| iOS version | Latest supported YouTube version |
|---|---|
| iOS 14 | 19.20.2 |
| iOS 15 | 20.21.6 |
| iOS 16 and newer | Any version YouTube itself supports |

If your iOS version is no longer supported by the latest YouTube app, the FAQ suggests three routes: jailbreak the device, install the latest supported YouTube version from the App Store and add YouTube Plus as a tweak; install TrollStore and TrollFools, then inject YouTube Plus; or find a compatible IPA and build the app with GitHub Actions.

## Downloads and versions

The v6.0.3 release on GitHub has three package files, one per architecture:

| File | Size on GitHub |
|---|---|
| `com.dvntm.ytlite_6.0.3_iphoneos-arm.deb` | 13.5 MiB |
| `com.dvntm.ytlite_6.0.3_iphoneos-arm64.deb` | 13.5 MiB |
| `com.dvntm.ytlite_6.0.3_iphoneos-arm64e.deb` | 13.5 MiB |

The download button on this page uses the `arm64` package. The README does not say which package fits which device, so check the project's FAQ and release page if you are unsure. A `.deb` is a tweak package for jailbreak package managers and for injection tools. It is not an app you can tap to install on a stock iPhone.

The README's "Supported YouTube Version" section says the latest confirmed YouTube version is 21.50.4, tested on 21 December 2026 with YouTube Plus 6.0.3.

### What changed in v6.0.3

The release notes list four changes:

- Added a "Hide Ask button" option to the Shorts settings.
- Fixed hiding of the Search, More, Mute and Subscribe buttons in Shorts on newer YouTube versions.
- Fixed the YouTube Plus button and the button hiding under the player on iPad.
- Fixed missing tab titles in the native tab bar.

## Subscription and licence

The README states: "Starting from version 5.2, YTPlus requires a subscription. The last free version is 5.2b4." It does not describe the price or the payment method on its main page, so this page does not either. Check the repository and its FAQ before you decide.

The repository has no licence file. That means the source and release files come with no stated open-source licence, so Toolbit shows no licence for this tool. We also show no screenshots here, because without a licence we have no stated permission to reuse the project's images. You can see them in the [README](https://github.com/dayanch96/YTLite#screenshots).

## How YTLite compares

The README does not compare YTLite with other tweaks or apps, so this page does not rank it against any. The README does show how it fits with other projects:

- **The official YouTube app.** YTLite changes it rather than replacing it. You still need a YouTube app, and the README says it cannot supply one for legal reasons.
- **Its bundled tweaks.** YouPiP, YTUHD, Return YouTube Dislikes, YouQuality and DontEatMyContent are separate projects by PoomSmart and therealFoxster that YTLite integrates. The README tells you to read their own repositories for source code and details.
- **Other tweaks.** The README warns against mixing: the "Incompatible Tweaks Detected" notice in its screenshots says the developer does not recommend combining tweaks with similar functionality in the same app.

See other [mobile tools](/mobile-tools) in the catalogue, such as [Feather](/feather), which signs and installs apps on iOS.

## Limits and things to know

- **It is only a tweak.** You need a YouTube app to apply it to. The README says a decrypted IPA cannot be provided "due to legal reasons", so you must supply your own.
- **Subscription.** Version 5.2 and later require one, according to the README. The last free version is 5.2b4.
- **iOS version limits.** On a device that is not jailbroken, the YouTube app version you can run depends on your iOS version (see the table above).
- **Tweak conflicts.** The README says the developer cannot guarantee safe use when you combine tweaks with similar functionality.
- **YouTube changes.** The tweak modifies the YouTube app, and the README's tested-version note shows it follows YouTube releases. Update the tweak when a new version appears.
- **Terms of service.** Modifying the YouTube app may go against YouTube's terms. This page makes no claim about legality, and you are responsible for how you use it.
- **Untested here.** Toolbit has not run YTLite. Features come from the README only.

## FAQ

### What is YTLite?

YTLite is the earlier name of YouTube Plus, a tweak for the iOS YouTube app by dayanch96. It adds over a hundred options to the app's settings, including downloads, interface customization, player settings and built-in SponsorBlock.

### Is YTLite the same as YouTube Plus?

Yes. The README title is "YouTube Plus (ex. YTLite)". The repository, the package name and the release files still use the YTLite name.

### Is YTLite free?

Not any more, according to the README. Starting from version 5.2 it requires a subscription, and the last free version is 5.2b4. The README main page does not give prices.

### Is YTLite a standalone app?

No. It is a tweak that changes the official YouTube app. You install it into a YouTube app by jailbreaking, by injecting it with TrollStore and TrollFools, or by building a YouTube Plus app with GitHub Actions.

### Which iOS versions does it support?

The FAQ says YouTube Plus supports iOS 14 and above. On a device that is not jailbroken, the YouTube app version matters too: iOS 14 tops out at YouTube 19.20.2, iOS 15 at 20.21.6, and iOS 16 and newer can use any version YouTube supports.

### Does YTLite work on Android, Windows or Mac?

No. The README describes it only as an enhancer for YouTube on iOS, and the release contains only iOS packages.

### Where do I find the YouTube Plus settings?

Open the YouTube app and go to its settings. The README says the preferences are in the YouTube Settings. Some bundled tweaks have their own entries, such as video quality preferences for YTUHD.

### Does Toolbit provide a YouTube IPA?

No. Toolbit links only to the project's GitHub releases. The README says a decrypted IPA cannot be supplied for legal reasons, and Toolbit does not host or link to such files.

### Is Toolbit affiliated with YTLite or YouTube?

No. Toolbit is an independent catalogue of open tools. It is not affiliated with YTLite, its author, YouTube or Google.
