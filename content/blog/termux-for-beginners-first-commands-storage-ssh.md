---
title: "Termux for Beginners: First Commands, Storage, Python and SSH"
meta_title: "Termux for Beginners: First Commands and Setup"
description: "After installing Termux: update packages, grant storage access, install Python and git, and start an SSH server, using the commands from the Termux wiki."
excerpt: "Your first ten minutes in Termux: update packages with pkg, give it access to shared storage, install tools and log in over SSH from your computer."
published_at: 2026-12-22
updated_at: 2026-12-22
tool: termux
---

Termux gives you a Linux-style terminal on Android without root. Once it is installed, four things get most people started: update the packages, run `termux-setup-storage` so Termux can see your files, install a few tools, and optionally start an SSH server to log in from a computer.

This guide is compiled from the official [Termux wiki](https://wiki.termux.com) pages on package management, storage and remote access. We have not run every command on a device ourselves, and package names can change. If Termux is not installed yet, follow [how to install Termux](/termux/how-to-install). The [Termux page](/termux) has the current release.

## Update packages first

Termux uses `apt` and `dpkg` underneath, but the wiki recommends the `pkg` wrapper. It runs `apt update` for you when needed and switches mirrors to spread the load.

```sh
pkg upgrade
```

The wiki suggests checking for updates at least once a week. Skipping updates raises the chance of errors when you install something later.

Useful `pkg` commands from the wiki:

| Command | What it does |
| --- | --- |
| `pkg install name` | Install a package (`pkg in` also works) |
| `pkg uninstall name` | Remove a package |
| `pkg search query` | Search for a package |
| `pkg show name` | Show details of a package |
| `pkg list-installed` | List what you have installed |
| `pkg clean` | Delete cached `.deb` files to free space |

Two limits from the wiki: do not add Debian or Ubuntu repositories to your sources, because Termux cannot use their packages, and downgrading is not supported.

## Give Termux access to your files

Termux cannot read shared storage until you allow it. Run:

```sh
termux-setup-storage
```

Accept the permission dialog, then check it worked:

```sh
ls ~/storage/shared
```

This creates shortcuts such as `~/storage/downloads`, `~/storage/dcim`, `~/storage/pictures`, `~/storage/music` and `~/storage/movies`. The wiki notes that the permission does not give write access to an external SD card or USB drives.

On Android 11 you may still see "Permission denied" after granting access. The wiki's workaround is to open Android Settings, go to the Termux app permissions, revoke Storage and grant it again.

## Install the essentials

```sh
pkg install git python nano
```

Package names here are the common ones. Check with `pkg search` if one is not found.

## Run a script

Create a small file with `nano hello.py`, type `print("hello from Termux")`, save, and run it:

```sh
python hello.py
```

If a script from elsewhere fails with a "file not found" error on its first line, the shebang may point to a path such as `/bin/sh`. The wiki explains that Termux does not follow the standard Linux directory layout, and suggests `termux-fix-shebang` to patch such scripts. It also notes that recent versions provide `termux-exec`, which allows standard shebangs.

## SSH into your phone

The wiki describes OpenSSH setup like this:

```sh
pkg install openssh
passwd
sshd
```

- `passwd` sets the password. The wiki recommends something longer than 8 to 10 characters.
- The default SSH port in Termux is **8022**, not 22.
- Stop the server with `pkill sshd`.

From a computer on the same network, connect with:

```sh
ssh -p 8022 user@phone-ip-address
```

Run `whoami` in Termux to see the user name to use. The wiki also describes public key authentication, which it calls the recommended way to log in, and warns that password login is less secure. Do not expose the phone's SSH port to the internet.

If you want file access instead of a shell, the wiki says plain FTP is insecure and that the Termux FTP server has no authentication, and recommends SFTP through OpenSSH.

## Common problems

- **Package not found or download errors.** Run `pkg upgrade` first. The wiki says mirrors rotate automatically through `pkg`, and that outdated packages can cause install errors.
- **Mixing sources.** Plugins and the app must come from the same source. The [install guide](/termux/how-to-install) covers the signature problem.

## Safety basics

Termux runs with the permissions you grant it. Only run scripts you understand, and install packages with `pkg` from the official repositories.

## FAQ

### Does Termux need root?

No. The wiki setup steps above all run as a normal Android app.

### How do I access phone storage in Termux?

Run `termux-setup-storage`, grant the permission, then look in `~/storage/shared` and the other shortcut folders.

### Why does SSH use port 8022?

The wiki lists 8022 as the default SSH port in Termux. Use `ssh -p 8022` from your computer.

### Can I use Debian packages in Termux?

No. The wiki says packages from Debian and Ubuntu are not supported. Use `pkg` instead.

---

*Toolbit is not affiliated with or endorsed by the Termux project.*
