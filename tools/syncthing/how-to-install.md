---
title: "How to Install Syncthing on Windows, macOS and Linux"
description: "Download and run Syncthing on Windows, macOS or Linux, open its web interface and share your first folder."
---

# How to install Syncthing

These steps use version 2.2.0. Download from the [official GitHub releases page](https://github.com/syncthing/syncthing/releases/latest) or [syncthing.net](https://syncthing.net).

## Before you start

The release files are the core program, which you run and then control through a web page in your browser. For a window and tray icon you can add one of the separate front ends listed in the [README](https://github.com/syncthing/syncthing#getting-started). Install Syncthing on each computer you want to sync.

## Windows

1. Download `syncthing-windows-amd64-v2.2.0.zip` and extract it.
2. Run `syncthing.exe` from the extracted folder.
3. Your browser should open the interface. If it does not, open the address the program prints.

## macOS

1. Download `syncthing-macos-universal-v2.2.0.zip` and extract it.
2. Run the `syncthing` program from the extracted folder. macOS may ask you to confirm because it was downloaded.

## Linux

1. Download `syncthing-linux-amd64-v2.2.0.tar.gz`.
2. Extract it and run the program:

```bash
tar -xzf syncthing-linux-amd64-v2.2.0.tar.gz
cd syncthing-linux-amd64-v2.2.0
./syncthing
```

For other CPU types, pick the matching archive from the release.

## Keep it running

The README says there are examples for running Syncthing in the background in [the etc directory](https://github.com/syncthing/syncthing/tree/main/etc) of the repository. Docker instructions are in the repository too.

## Share a folder

Follow the project's [getting started guide](https://docs.syncthing.net/intro/getting-started.html): open the interface, add the other device by its device ID, accept it on the other side, then share a folder.

## Troubleshooting

- Syncthing syncs deletions as well as changes, so keep a separate backup.
- Ask on the [Syncthing forum](https://forum.syncthing.net) or the [GitHub issues page](https://github.com/syncthing/syncthing/issues).

Back to the [Syncthing overview](/syncthing).
