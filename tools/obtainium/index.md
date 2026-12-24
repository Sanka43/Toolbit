---
title: Obtainium: Update Android Apps From Their Source
description: Obtainium is a free, open-source Android app that installs and updates apps from GitHub, GitLab, F-Droid and more. See features, limits and downloads.
---

# Obtainium

Obtainium is a free, open-source Android app that installs and updates other apps directly from their release pages, and notifies you when a new release is published. Instead of waiting for an app store to carry an update, you point Obtainium at the place where the developer publishes the APK file, such as a GitHub releases page, and it does the checking, downloading and installing. The latest GitHub release is v1.7.6, published on 18 December 2026, under the GPL-3.0 licence, by ImranR98 and contributors.

The short answer for most people: download the universal APK from this page, allow your browser or file manager to install unknown apps, install it, and add your first app by pasting its repository link. Obtainium needs Android 8.0 or newer, because the project sets the minimum SDK level to 26.

## What Obtainium is

The project describes itself in one line: "Get Android app updates straight from the source." Obtainium keeps a list of the apps you track. For each one it remembers a source URL, checks that source for new releases, and offers the update when one appears. It is built with Flutter and is Android-only. It is not an app store: it hosts no apps of its own, and everything it installs comes from the source you point it at.

This matters when a developer publishes builds on GitHub or GitLab before, or instead of, a store. It also helps when you prefer to receive an app from the author and not through a middleman.

## Features in detail

### Supported app sources

The README lists the sources Obtainium currently supports. Open-source ones include GitHub, GitLab, Forgejo (including Codeberg), F-Droid, third-party F-Droid repositories, IzzyOnDroid and SourceHut. Other sources include APKPure, Aptoide, Uptodown, itch.io, Huawei AppGallery, RuStore, SourceForge and Jenkins jobs, and two are "track-only" (APKMirror and RockMods), meaning Obtainium can tell you about a new version but not install it. There is also support for a direct APK link, and an HTML fallback that works with any page that links to APK files.

### Per-app options

Each tracked app has its own options. The options screen includes toggles to include prereleases, to fall back to older releases, to verify the "latest" tag, to use the latest asset upload as the release date, to use the release title as the version string, and a track-only mode. You can also filter release titles and release notes with regular expressions, choose a sort method, and trim the version string with a regular expression. These controls are useful for repositories that publish several files per release.

### Updates and notifications

Obtainium checks sources for new releases and notifies you when one is found. The developer guide describes periodic background checks, and says an update can optionally be installed silently in the background. Whether a silent install works depends on the installer method and your device.

### Installer methods

The developer guide lists four install strategies: the stock Android installer, Shizuku (including Dhizuku and Sui), an external installer app, and root. The stock installer works on every device and asks you to confirm each install. The other methods exist for people who want fewer prompts and are set up outside Obtainium.

### Split APKs and archives

Many apps ship as more than one file. The developer guide says Obtainium recognises `.apk`, `.xapk`, `.apkm` and `.apks` files, and optionally `.zip` archives, instead of only plain APKs.

### Crowdsourced app configurations

Some apps need a particular filter to pick the right file. The project runs a website of crowdsourced configurations at apps.obtainium.imranr.dev, where people share working setups. If an app is missing, the README says you can leave a request or contribute one.

### Verifying the download

The README publishes the package name (`dev.imranr.obtainium`), the SHA-256 hash of the signing certificate and a PGP public key with its fingerprint, so you can check that the APK you installed is the one the developer signed. Each release file also has a `.sha256` file next to it on the releases page.

## System requirements

| Item | Requirement |
| --- | --- |
| Operating system | Android 8.0 (API level 26) or newer |
| Architecture | ARM64, 32-bit ARM or x86_64 builds, plus a universal build |
| Install permission | Allow installs from the app you use to open the APK |
| Network | Internet access to reach the sources you track |
| Cost | Free, no account needed |

The README also notes that on Google TV or Fire TV you can get Obtainium through the Downloader app with the code 4982362.

## Which file should I download?

The v1.7.6 release carries several APK files. The universal file, `app-release.apk`, runs on any supported device and is the one the download button on this page uses (about 94 MB). Smaller builds exist for single processor types: `app-arm64-v8a-release.apk` (about 34 MB), `app-armeabi-v7a-release.apk` (about 31 MB) and `app-x86_64-release.apk` (about 37 MB). Most current phones use ARM64. The release also has an F-Droid flavour of each file. If you are unsure, take the universal file.

## How Obtainium compares with other ways to get apps

| Approach | How updates arrive | Trade-off |
| --- | --- | --- |
| Obtainium | Directly from each app's own release page or source | You choose each source; some sources rely on web scraping |
| App store | Through the store's own catalogue | Only what the store carries |
| Manual APK download | You check and install by hand | No update notifications |

The README says that for some sources data is gathered by web scraping, which can break when a website changes. The project calls this out as a limitation, and notes that more reliable methods may not exist for those sources.

## Limits and things to know

- Obtainium installs what the source publishes. It does not review apps, so install apps only from developers you trust.
- Some sources depend on scraping and can stop working after a site redesign.
- Track-only sources, such as APKMirror, notify you but do not install.
- Android may ask you to approve each install unless you use a method such as Shizuku or root, which you set up yourself.
- Obtainium is Android-only. There is no Windows, macOS, Linux or iOS version.
- This page shows only data from the project's GitHub repository and README. Toolbit hosts no files and has not tested every source.

## Where to get help

The project links an Obtainium Wiki at wiki.obtainium.imranr.dev, a website at obtainium.imranr.dev and the GitHub issues page. For setting it up step by step, read the [install guide](/obtainium/how-to-install).

## FAQ

### What is Obtainium?

Obtainium is a free, open-source Android app that installs and updates apps straight from their release pages, such as GitHub releases, and notifies you about new versions.

### Is Obtainium free and open source?

Yes. It is released under the GPL-3.0 licence, the source code is on GitHub, and the README describes no paid tier.

### Is Obtainium an app store?

No. It hosts no apps. It tracks sources you add, such as a repository link, and installs from them.

### Which Android versions does Obtainium support?

Android 8.0 (API level 26) and newer, according to the project's build settings.

### Which Obtainium file should I download?

The universal `app-release.apk` works on any supported device. Single-architecture builds for ARM64, 32-bit ARM and x86_64 are smaller. Most recent phones are ARM64.

### Does Obtainium update apps automatically?

It checks for new releases and sends notifications. The developer guide says updates can also be installed silently in the background, which depends on your installer method and device.

### How do I know the APK is genuine?

The README publishes the package name, the SHA-256 hash of the signing certificate and a PGP key. Compare them with the file you installed.

### Which sources can Obtainium use?

GitHub, GitLab, Forgejo and Codeberg, F-Droid, IzzyOnDroid, SourceHut, several other app sites, direct APK links and an HTML fallback. The full list is in the project README.

### Why did an app stop updating?

For some sources Obtainium reads web pages, which can break when the site changes. Check the project's issues page and the wiki.

### Is there a version for iPhone, Windows or Mac?

No. Obtainium is an Android app.
