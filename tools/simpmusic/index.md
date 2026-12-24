---
title: "SimpMusic: Free Ad-Free YouTube Music Client (Android)"
description: "SimpMusic is a free, open-source YouTube Music client for Android, iOS and desktop. Download v2.9.0: background playback, lyrics, equalizer, offline."
---

# SimpMusic

**SimpMusic is a free, open-source YouTube Music client for Android, iOS, Windows, macOS and Linux that plays YouTube Music and YouTube without ads and in the background.** It is built with Compose Multiplatform by [maxrave-dev](https://github.com/maxrave-dev/SimpMusic) and released under the GPL-3.0 licence. The latest GitHub release is **v2.9.0** (19 December 2026). The README adds features from Spotify, SponsorBlock and Return YouTube Dislike, such as synced lyrics, an equalizer, crossfade and offline playback.

Toolbit is not affiliated with SimpMusic, its author, YouTube or Google. The official source is the [GitHub repository](https://github.com/maxrave-dev/SimpMusic). Every fact on this page comes from the README or the v2.9.0 release notes, and we have not tested the app ourselves. The README calls the app beta software, so expect bugs.

## What is SimpMusic?

SimpMusic is an alternative front end for YouTube Music. You search, browse Home, Charts, Podcasts and Moods and Genres, and play songs and videos in a custom interface. The README says it uses a hidden YouTube Music API "with some tricks" to get its data, and takes ideas from InnerTune and stream extraction help from SmartTube.

The project's legal notice describes SimpMusic as a free, non-commercial, educational client that does not host any audio or video. All content is streamed from YouTube's servers. The author encourages users to subscribe to YouTube Premium to support creators, and says users are responsible for following their local copyright laws and the terms of the platforms they use.

## Features in detail

The README lists many features. The main ones are:

- **Free playback, no ads.** Play music or video from YouTube Music and YouTube without ads and in the background. Premium users get a high quality stream of up to 256 kbps (Opus or AAC), according to the README.
- **Lyrics.** Synced lyrics from SimpMusic Lyrics, LRCLIB, BetterLyrics, Spotify (needs login) and YouTube Transcript, with word-by-word Apple Music-style lyrics, romanization for 12 languages, shareable lyric images and AI translation (beta, with your own API key or the Kilo provider).
- **Sound.** A ten-band equalizer with presets and AutoEq headphone profiles, Delay and Reverb effects, DJ-style crossfade, and the phone's system equalizer on Android. v2.9.0 adds equalizer presets per output device.
- **Library and sync.** Likes, followed artists, saved albums and podcasts, playlists and listening history sync between phone and computer. Playlists stay synced with YouTube Music.
- **Discovery.** Home, Charts, Podcasts and Moods and Genres from YouTube Music data, a radio builder, a daily Replay Mix, and notifications from followed artists.
- **Offline.** Caching and offline playback, plus smart downloads of the songs you play most on Android and iOS.
- **Listen Together.** Shared rooms that play in sync with friends, joined by QR code or link. The README says they are compatible with Metrolist.
- **Your listening.** On-device analytics with charts and a listening calendar, and SimpMusic Wrapped with monthly recap playlists.
- **Integrations.** SponsorBlock, Return YouTube Dislike, ListenBrainz scrobbling, Last.fm scrobbling (Full build), Discord Rich Presence, Android Auto, Cast (Full build) and a sleep timer.
- **Looks.** Four Now Playing styles, Light, Dark, AMOLED and color themes, home screen widgets, and 1080p video with subtitles.

## Platforms and requirements

| Platform | What you need | Release file |
|---|---|---|
| Android | An Android phone. The README also mentions a vivo-specific build | `SimpMusic-full-*.apk` or `SimpMusic-foss-*.apk` |
| iOS | iOS 16 or newer, plus an IPA signer and your own certificate | `SimpMusic-*-unsigned.ipa` |
| Windows | Windows (use the x64 build on ARM64) | `SimpMusic-Windows-installer.zip` |
| macOS | macOS 15 or newer | `.dmg` (Apple silicon or Intel) |
| Linux | Any distribution; x64 build on ARM64 | `.AppImage` |

You also need an internet connection for streaming. The README mentions YouTube and Spotify sign-ins, multi-account support and a log-in guide for the desktop app.

## Downloads and versions

The v2.9.0 release on GitHub has these files:

| File | Size on GitHub |
|---|---|
| `SimpMusic-full-universal-release.apk` | 57 MiB |
| `SimpMusic-foss-universal-release.apk` | 54.8 MiB |
| `SimpMusic-full-arm64-v8a-release.apk` | 30.3 MiB |
| `SimpMusic-foss-arm64-v8a-release.apk` | 28.6 MiB |
| Further ABI builds (armeabi-v7a, x86_64) and a vivo build | 28 to 32 MiB |
| `SimpMusic-Windows-installer.zip` | 262 MiB |
| `SimpMusic-2.9.0-mac-aarch64.dmg` and `-mac-amd64.dmg` | 257 and 271 MiB |
| `SimpMusic-x86_64.AppImage` | 191 MiB |
| `SimpMusic-2.9.0-c2162d5-unsigned.ipa` | 33.1 MiB |

The download button on this page uses the **Full** universal APK, and the other platform files are listed under it. The README also points to IzzyOnDroid and F-Droid listings and a nightly build on the project website. The [install guide](/simpmusic/how-to-install) walks through each platform.

## Full or FOSS build

Every Android release comes in two builds, and the desktop and iOS apps are the Full build. This table is from the README:

| | Full | FOSS |
|---|---|---|
| Crash reports | Sentry (open source) | None |
| Usage statistics | Sentry, can be turned off in Settings, About us | None |
| Google Cast | Yes | No (no Google Play Services) |
| Last.fm scrobbling | Yes | No |

The README says that if you want neither crash reports nor usage statistics, use the FOSS version. It also says the FOSS build has no tracker or third-party server for collecting user data. If a signed-in user turns on "Send back to Google", SimpMusic sends listening history to Google through the YouTube Music tracking API.

## What changed in v2.9.0

The release notes highlight:

- **Lyrics sources in your order**, with KuGou and NetEase word-by-word lyrics and lrc.red added, and romanization for more scripts.
- **Block songs and artists** from Home, radio and the Endless queue.
- **Equalizer presets per output**, plus more playback effects such as chorus, flanger, night mode and mono.
- **Secure DNS and media quality** choices on phones, and more control over downloads.
- **Share as image** for songs, albums, playlists and artists, and a song recognition history.

The notes also list fixes, such as a startup crash after setting a SOCKS proxy by hostname and iOS songs failing with a "not a bot" message.

## How SimpMusic compares

The README does not compare SimpMusic with other apps in a benchmark, so this page does not either. It does name related projects:

- **YouTube Music itself.** SimpMusic reads YouTube Music data and shows it in its own interface. The README says the ad-free experience is like using a browser with an ad blocker.
- **InnerTune and SmartTube.** The README credits them for the idea of reading YouTube Music data and for stream extraction.
- **Metrolist.** The README says SimpMusic's Listen Together rooms are compatible with it.

See other [mobile tools](/mobile-tools) in the catalogue.

## Limits and things to know

- **Beta software.** The README warns the app is in beta and may have many bugs or crash. Because it depends on YouTube Music, it says player errors will happen and are normal.
- **It relies on unofficial access.** SimpMusic uses a hidden YouTube Music API, so YouTube changes can break playback until the app is updated.
- **iOS needs signing.** The IPA is unsigned. You must sign and install it with a tool such as [Feather](/feather) or ESign, using your own certificate.
- **Desktop limits.** The README says some Linux distributions may have stability issues, and ARM64 users on Windows and Linux should use the x64 build.
- **Lyrics can be wrong.** Lyrics come from LRCLIB and other sources and are matched by string and duration, so some songs get the wrong lyrics.
- **Terms of service.** The README says users are responsible for complying with local copyright law and the terms of the platforms they access.
- **Privacy depends on the build.** The Full build sends crash reports, and sends usage analytics unless you opt out.
- **Contributions.** The README says every pull request needs an accepted issue first, and it has a policy against AI-driven submissions.

## FAQ

### What is SimpMusic?

SimpMusic is a free, open-source YouTube Music client. It plays music and video from YouTube Music and YouTube without ads and in the background, on Android, iOS, Windows, macOS and Linux.

### Is SimpMusic free?

Yes. The README says it has no ads, no premium features, no subscriptions and no hidden fees. It is released under the GPL-3.0 licence. The author accepts optional donations.

### Is SimpMusic an official YouTube app?

No. It is an independent project. The README calls it a custom client that parses the public content and APIs of YouTube and YouTube Music. Toolbit is not affiliated with it either.

### Which build should I pick, Full or FOSS?

Choose Full if you want Google Cast and Last.fm scrobbling. Choose FOSS if you want no crash reports, no usage statistics, no Google Play Services and no tracking, according to the README. For most phones the universal APK works, and the arm64-v8a build is smaller.

### Does SimpMusic need a YouTube account?

The README does not say an account is required. It describes YouTube sign-ins for personalised data and multiple accounts, and says YouTube Music Premium users get streams of up to 256 kbps.

### Does SimpMusic collect my data?

The README says the FOSS version has no tracker or third-party server for collecting user data. The Full version sends usage analytics (you can opt out) and crash reports (always sent).

### How do I install SimpMusic on iPhone?

Download the unsigned IPA from the release, then sign and install it with an IPA signer using your own certificate. See the [install guide](/simpmusic/how-to-install) and the [Feather](/feather) page.

### Why do I see player errors?

The README says that because SimpMusic depends on YouTube Music, player errors will happen and are normal. Update to the latest release and report persistent problems on GitHub.
