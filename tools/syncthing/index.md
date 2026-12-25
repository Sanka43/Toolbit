---
title: "Syncthing: Free Continuous File Synchronization"
description: "Download Syncthing, a free open-source program that keeps folders in sync between your computers, with a web interface and no central server."
---

# Syncthing

Syncthing is a continuous file synchronisation program. It keeps files in sync between two or more computers. It is developed by the [Syncthing project](https://github.com/syncthing/syncthing) and released under the MPL-2.0 licence. This page describes version 2.2.0. Toolbit is not affiliated with or endorsed by the Syncthing project. The official source is the [Syncthing GitHub repository](https://github.com/syncthing/syncthing), and the project's site is [syncthing.net](https://syncthing.net). For how it compares with other sync options, see [Syncthing vs Resilio Sync vs Nextcloud](/blog/syncthing-vs-resilio-sync-vs-nextcloud).

## What Syncthing does

- **Syncs folders between devices.** Changes made on one computer are carried over to the others you have paired.
- **Puts safety first.** The project lists, in order, that it should be safe from data loss, secure against attackers, easy to use, automatic, universally available, and for individuals.
- **Runs on common systems.** The project's goal is to run on every common computer, and the release has builds for Windows, macOS, Linux and BSD.

## What the release files are

The files on the releases page are the core program: a command-line program with a built-in web interface. They are not a desktop app with a window of its own. The README points to several separate graphical front ends for Windows, Mac and Linux, and to examples for keeping Syncthing running in the background. Docker is also supported.

## Who it is for

Syncthing suits people comfortable with a short setup who want to keep folders matched across their own machines without a central cloud service.

## Downloads and platforms

The official builds for version 2.2.0 are on GitHub releases.

| Platform | Files |
| --- | --- |
| Windows (64-bit) | `syncthing-windows-amd64-v2.2.0.zip` |
| macOS (universal) | `syncthing-macos-universal-v2.2.0.zip` |
| Linux (64-bit) | `syncthing-linux-amd64-v2.2.0.tar.gz` |
| Other | BSD and other CPU architectures also have builds |

See the [installation guide](/syncthing/how-to-install) and the project's [getting started guide](https://docs.syncthing.net/intro/getting-started.html).

## Frequently asked questions

### Is Syncthing free?

Yes, it is open source under MPL-2.0.

### Does it have a desktop app?

The release is a command-line program with a web interface. Separate community front ends exist for Windows, Mac and Linux; the README links a list.

### Does it use a cloud server?

It is built to sync directly between your devices. See the project's documentation for details on how devices find each other.

### Is it a backup?

No. It keeps copies matched, so a deletion can sync to your other devices too. Keep a separate backup.
