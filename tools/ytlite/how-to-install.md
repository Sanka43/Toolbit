---
title: "How to Install YTLite (YouTube Plus) on iPhone and iPad"
description: "Install YTLite v6.0.3 (YouTube Plus) on iOS: jailbreak package, TrollStore with TrollFools, or a GitHub Actions build. Requirements explained."
---

# How to install YTLite (YouTube Plus)

YTLite, now called YouTube Plus, is a tweak for the iOS YouTube app, so installing it means adding a tweak to YouTube. There are three routes in the project's README and FAQ: a jailbreak, TrollStore with TrollFools, or building a ready-made app with GitHub Actions. These steps follow the [README](https://github.com/dayanch96/YTLite#readme), its [English FAQ](https://github.com/dayanch96/YTLite/blob/main/FAQs/FAQ_EN.md) and the v6.0.3 release. Toolbit is not affiliated with YTLite, YouTube or Google, and we have not tested these steps ourselves.

## Before you start

Check these points first:

- **iOS 14 or newer.** The FAQ says YouTube Plus supports iOS 14 and above.
- **A supported YouTube version.** On a device that is not jailbroken, the YouTube app must work with your iOS version. The FAQ lists YouTube 19.20.2 as the latest for iOS 14, 20.21.6 for iOS 15, and any version for iOS 16 and newer.
- **A subscription.** The README says versions from 5.2 onward need one. The last free version is [5.2b4](https://github.com/dayanch96/YTLite/releases/tag/v5.2b4).
- **Your own YouTube app.** The README says a decrypted IPA cannot be provided for legal reasons. Toolbit does not provide or link to one either.

## Step 1: Download from the official source

Use the download button on the [YTLite page](/ytlite) or open the [latest release](https://github.com/dayanch96/YTLite/releases/latest). The v6.0.3 release has three `.deb` packages: `iphoneos-arm`, `iphoneos-arm64` and `iphoneos-arm64e`. The README does not say which one belongs to which device, so check the release page and the FAQ if you are unsure. Only download files from the project's own release page.

## Install on iPhone and iPad (iOS)

YTLite only runs on iOS. The README and FAQ give three routes, and the right one depends on your device and iOS version.

### Route A: jailbroken device

The FAQ describes this route for a jailbroken device:

1. [Jailbreak your device](https://ios.cfw.guide/get-started/), using the guide linked in the FAQ.
2. Install the latest YouTube version your iOS release supports from the App Store.
3. Install YouTube Plus as a tweak. The FAQ points to the author's page at [dvntm0.github.io](http://dvntm0.github.io/#jb) for the jailbreak instructions.
4. Open YouTube and look for YouTube Plus in its settings.

The `.deb` files on the release page are the tweak packages for this route.

### Route B: TrollStore and TrollFools

This second route from the FAQ needs a device where TrollStore works:

1. [Install TrollStore](https://ios.cfw.guide/installing-trollstore/) by following the guide linked in the FAQ.
2. Install [TrollFools](https://github.com/Lessica/TrollFools/releases/) from its releases.
3. Install the latest supported YouTube version from the App Store.
4. Use TrollFools to inject YouTube Plus into the YouTube app. The FAQ links the [YTLite releases](https://github.com/dayanch96/YTLite/releases/) as the source of the tweak.

### Route C: build an app with GitHub Actions

The README describes a third route that builds a full app in your own copy of the repository. It needs a decrypted YouTube IPA that you supply yourself.

1. Fork the repository with the fork button at the top right.
2. In your fork, open **Settings**, then **Actions**, and enable **Read and Write** permissions.
3. Click **Sync fork**, and **Update branch** if it is out of date.
4. Open the **Actions** tab and select **Create YouTube Plus app**.
5. Click **Run workflow** on the right side.
6. Tick or untick the tweaks you want to integrate: YouPiP, YTUHD, Return YouTube Dislikes, YouQuality and DontEatMyContent.
7. Paste the direct download link of your decrypted IPA into the provided field. The README says it must be a direct link to the file and not a web page, or the process fails.
8. Enter the tweak version from the releases (the latest is selected by default). You can also change the bundle ID and the display name.
9. Check every input, then click **Run workflow** and wait for the build to finish.
10. Download the app from the Releases section of your fork. If you cannot see it, add `/releases` to your fork's address, for example `github.com/user/YTLite/releases`.

A second option in the README is to supply your own link to a beta tweak file. The README says that is mainly for people who already have a beta build, and that the tweak version field is then ignored.

The result is an IPA that still needs to be installed on your device. For that you need a sideloading tool such as [Feather](/feather) or [Ksign](/ksign), and the usual signing requirements of your chosen tool apply. This page does not cover that step in detail.

## First start and settings

After installation, open the YouTube app and go to its settings. The README says the YouTube Plus preferences are there. Some bundled tweaks have separate entries: YTUHD under video quality preferences and YouQuality under video overlay settings.

The README warns that combining tweaks with similar functionality in one app can lead to an "Incompatible Tweaks Detected" notice. It says the developer cannot guarantee safe use in that case, so avoid stacking several YouTube tweaks.

The tweak can also save, load and restore its settings, which helps when you rebuild or reinstall the app.

## Update and uninstall

- **Updating.** Download the newer release from the [releases page](https://github.com/dayanch96/YTLite/releases) and repeat your install route. If you build with GitHub Actions, sync your fork and run the workflow again. Newer YouTube versions may need a newer tweak version, and the README lists the latest confirmed YouTube version (21.50.4 on 21 December 2026).
- **Uninstalling.** On a jailbroken device, remove the tweak in your package manager. With TrollFools, remove the injected tweak or reinstall the original YouTube app from the App Store. A built app is removed like any other app. The README gives no uninstall steps, so these are generic suggestions.

## Troubleshooting

### The YouTube app will not open or crashes

Check that your YouTube version matches your iOS version, using the FAQ table above. A newer YouTube app than your iOS release supports will not run. Reinstall the app from the App Store and try the tweak again.

### The YouTube Plus settings do not appear

Make sure the tweak is really injected into the app you are opening. Restart YouTube fully and look in its settings again. If you built your own app, check that the workflow finished without errors.

### The build workflow fails

The README says the most common problem is the IPA link. It must be a direct link to the file, not a link to a page. Also check that **Read and Write** permissions are enabled for Actions in your fork.

### I see an "Incompatible Tweaks Detected" message

You have more than one tweak with similar functions in the same app. Remove the extra tweak, or continue at your own risk as the notice says.

### I cannot find the right file

Open the [release page](https://github.com/dayanch96/YTLite/releases/tag/v6.0.3) and read the FAQ. Ask in the project's issue tracker if you are still stuck, and do not install files from sources you do not trust.

For what the tweak does and its limits, see the [YTLite page](/ytlite).
