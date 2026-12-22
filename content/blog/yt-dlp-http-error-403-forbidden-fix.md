---
title: "yt-dlp \"HTTP Error 403: Forbidden\": Causes and Fixes"
meta_title: "yt-dlp HTTP Error 403 Forbidden: Fixes"
description: "yt-dlp failing with 403 Forbidden or \"unable to download video data\"? Update first, then try cookies, network checks and the issue tracker."
excerpt: "A 403 from yt-dlp usually means the site rejected the request. Work through updating, cookies, your network and the issue tracker, in that order."
published_at: 2026-12-22
updated_at: 2026-12-22
tool: yt-dlp
---

"HTTP Error 403: Forbidden" means the server understood yt-dlp's request and refused it. The fix depends on why. Work through the steps below in order: update yt-dlp, pass fresh browser cookies, check your network, then look for an open issue.

This guide is compiled from the official [yt-dlp README](https://github.com/yt-dlp/yt-dlp#readme), the project's FAQ and its GitHub issues. We have not reproduced every 403 ourselves, and sites change often, so a step that works today may stop working later. If you still need to install the program first, see [how to install yt-dlp](/yt-dlp/how-to-install). The [yt-dlp page](/yt-dlp) lists the current release.

Use yt-dlp only for content you have the right to download, and respect each site's terms.

## What a 403 means

A 403 is a refusal, not a missing file. The site (or a service in front of it, such as Cloudflare) decided your request should not get the video. The yt-dlp FAQ describes one common case: Cloudflare's anti-bot checks decide that yt-dlp is not a web browser and block it.

The same error also appears for other reasons, so it helps to read the whole error message, not only the number.

## Step 1: Update yt-dlp

Sites change often, and the project says that if you hit any error, the first step is to run the latest version. The README states that yt-dlp warns you when your version is more than 90 days old.

If you use the release binary, run:

```bash
yt-dlp -U
```

If you installed with pip, run the same install command again. For other package managers, follow that manager's own update command.

The README lists three release channels: `stable` (the default), `nightly` and `master`. It calls `nightly` the recommended channel for regular users, because `stable` can lag behind site changes. To switch a binary to nightly:

```bash
yt-dlp --update-to nightly
```

One side effect to know about: the updater asks the GitHub API for new releases. On a shared network you may get a 403 from GitHub itself, because your IP address has hit the API rate limit. The README says you can avoid the check by naming a release, for example `--update-to stable@2026.12.06`, or by setting a GitHub token in the `YTDLP_UPDATER_TOKEN` environment variable.

## Step 2: Pass cookies from your browser

Some sites only serve a video to a request that looks like your normal browser session. yt-dlp can read cookies straight from an installed browser:

```bash
yt-dlp --cookies-from-browser firefox "VIDEO_URL"
```

Replace `firefox` with the browser you actually use. For the Cloudflare case the FAQ gives a longer recipe:

1. Open the site in your browser so the cookies are fresh. The FAQ says they must be from within the past 30 minutes.
2. Copy your browser's full, current user-agent string.
3. Run yt-dlp with both options:

```bash
yt-dlp --cookies-from-browser firefox --user-agent "YOUR_USER_AGENT" "VIDEO_URL"
```

The FAQ says this reportedly works best with Firefox, and that some users had trouble with Edge. It also requires the cookies to come from a browser on the same IP address that yt-dlp uses.

If you export cookies to a file with `--cookies`, treat that file like a password. The FAQ warns that exporting from the browser saves cookies for all sites, not only the one you are downloading from.

The cookies come from a logged-in browser, so be careful which account you use. Using your own account is your decision, and some sites restrict automated access in their terms.

## Step 3: Check your network and IP address

Cookies and requests need to match the IP address that fetches the video. Things worth ruling out:

- **A VPN or proxy.** Turn it off, or use the same connection for the browser and for yt-dlp.
- **Your IP address.** Try a different network, such as your phone's hotspot, to see whether the error changes. The FAQ ties the Cloudflare case to the IP address.
- **Different machines.** If you took cookies from one computer and ran yt-dlp on a server, the IP address will not match.

If a different network works, the address is the likely cause, not yt-dlp.

## Step 4: Look at the issue tracker

If the steps above fail, search the [yt-dlp issues](https://github.com/yt-dlp/yt-dlp/issues) for the site name and "403". Many 403s are site-wide changes that need a code fix, and the issue will say so.

When you open a new issue, the project's contributing guide asks you to include the full verbose output. Run your failing command again with `-vU` added:

```bash
yt-dlp -vU "VIDEO_URL"
```

Paste everything it prints. Also read the contributing guide first: the maintainers say many reports are rejected for being on an old version or missing the URL.

## Other errors that look similar

- **Separate audio and video, or a merge error.** yt-dlp needs [ffmpeg](https://www.ffmpeg.org/) to merge streams. The FAQ also covers an "incorrect codec parameters" error that older ffmpeg versions can cause.
- **A JavaScript runtime warning for YouTube.** The README lists `yt-dlp-ejs` and a JavaScript runtime such as Deno, Node.js, Bun or QuickJS as highly recommended for full YouTube support. If yt-dlp warns about missing components, read the [EJS wiki page](https://github.com/yt-dlp/yt-dlp/wiki/EJS).
- **Slow or throttled downloads** are a different problem from 403 errors.

## What not to do

Do not use yt-dlp to get around DRM or to download content you have no right to copy. The project does not support that, and Toolbit does not either.

## Frequently asked questions

### Why does yt-dlp say 403 Forbidden?

The site rejected the request. Common reasons are an old yt-dlp version, missing or stale browser cookies, bot detection by a service like Cloudflare, or an IP address the site does not trust.

### How do I update yt-dlp?

Run `yt-dlp -U` for the release binary. For pip, run the original install command again. See the [yt-dlp page](/yt-dlp) for the current version.

### Do I need cookies?

Not for most downloads. Try updating first. Add `--cookies-from-browser` when the site seems to require a logged-in or browser-like session, or when the FAQ's Cloudflare case matches.

### Does a VPN help or hurt?

It can do either. Cookies and requests must use the same IP address, so a VPN that changes your address between steps can cause a 403.

### Is downloading legal?

It depends on the content and where you live. Download only what you own, what is in the public domain or what a licence allows.

---

*Toolbit is not affiliated with or endorsed by the yt-dlp project.*
