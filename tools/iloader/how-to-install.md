---
title: "How to Install and Use iloader on Windows, macOS and Linux"
description: "Step-by-step iloader setup: install the prerequisites, download the right file for your system, connect your iPhone and sideload SideStore."
---

# How to install iloader

These steps use version 2.4.4. Always download from the [official GitHub releases page](https://github.com/nab138/iloader/releases/latest) or [iloader.app](https://iloader.app).

## Before you start

You need a computer, a USB cable, your iPhone or iPad, and an Apple ID. iloader talks to the device through usbmuxd, so install it for your system first:

- **Windows:** install iTunes from Apple.
- **macOS:** nothing to install.
- **Linux:** usually already present. If not, install `usbmuxd` with your package manager.

## Windows

1. Install iTunes if you have not already.
2. Download `iloader-windows-x64.msi` (installer) or `iloader-windows-x64.exe`.
3. Run the file and follow the prompts.
4. Open iloader.

## macOS

1. Download `iloader-darwin-universal.dmg`.
2. Open it and drag iloader into Applications.
3. Open iloader. If macOS warns you about the app, confirm that it came from the official release before allowing it.

An alternative is `iloader-darwin-universal.app.tar.gz`, which contains the app bundle.

## Linux

Pick the file that matches your CPU and distribution:

| System | File |
| --- | --- |
| Debian or Ubuntu, x86_64 | `iloader-linux-amd64.deb` |
| Debian or Ubuntu, ARM | `iloader-linux-arm64.deb` |
| Fedora or Red Hat, x86_64 | `iloader-linux-x86_64.rpm` |
| Fedora or Red Hat, ARM | `iloader-linux-aarch64.rpm` |
| Any, x86_64 | `iloader-linux-amd64.AppImage` |
| Any, ARM | `iloader-linux-aarch64.AppImage` |

For a Debian package:

```bash
sudo apt install ./iloader-linux-amd64.deb
```

For an RPM on Fedora:

```bash
sudo dnf install ./iloader-linux-x86_64.rpm
```

For an AppImage, make it executable and run it:

```bash
chmod +x iloader-linux-amd64.AppImage
./iloader-linux-amd64.AppImage
```

NixOS users can install `iloader` from nixpkgs-unstable. Community packages for Arch and Fedora COPR also exist but are unofficial.

## Using iloader

1. Plug your iPhone or iPad into the computer.
2. Open iloader.
3. Sign in with your Apple ID.
4. Choose an action, such as installing SideStore, or pick an `.ipa` file to install.

## If something goes wrong

- Open "View Logs" in the app. If it shows nothing, set the log level to Debug.
- Saved log files are in `%APPDATA%\me.nabdev.iloader\logs` on Windows, `~/Library/Application Support/me.nabdev.iloader/logs` on macOS and `~/.local/share/me.nabdev.iloader/logs/` on Linux.
- Copy the full error message when asking for help on the idevice Discord server or in a [GitHub issue](https://github.com/nab138/iloader/issues).
- Login problems: update to the latest version, then use "Reset Anisette State" before signing in again.
- Error codes such as -80045, 503 or a missing pairing file are covered in the [iloader guide: install SideStore and fix errors](/blog/iloader-guide).

Back to the [iloader overview](/iloader).
