---
title: How to Install Lutris on Linux (Packages and Flatpak)
description: Install Lutris on Linux from Flathub, your distribution's packages, the GitHub deb or the AppImage, then add Wine and your first game. Steps and fixes.
---

# How to install Lutris on Linux

Lutris is a free, open-source game launcher for Linux. This guide covers every install route the project lists, what to install alongside it, how to run your first game and what to do when something fails. It is based on the Lutris README, the project's downloads page at lutris.net and the v0.5.23 release (26 November 2026). Commands are copied from the project's downloads page, so check that page if your distribution has changed.

## Before you start

1. Use an up-to-date Linux system. The project says Lutris is compatible with any current Linux system, relying on Python 3 and GTK libraries, on any desktop environment.
2. Install Wine and current graphics drivers if you plan to play games made for Windows. The project says this gives a smooth experience, because Lutris cannot ship every component in its runtime. This is not needed if you run Lutris from Flatpak.
3. Pick one route from the table. You only need one.

| Route | Best for |
| --- | --- |
| Flatpak (Flathub) | Most distributions, with Wine not needed separately. |
| Distribution package | Fedora, openSUSE, Arch, Manjaro, Solus, Gentoo and others. |
| deb from GitHub | Ubuntu, Elementary and Linux Mint. |
| Debian repository | Debian, with automatic updates. |
| AppImage | Trying Lutris without a package manager. |
| Source | Developers and testers. |

## Install on Linux

### Option 1: Flatpak from Flathub

With Flatpak set up on your system, the project lists this command:

```bash
flatpak install flathub --user -y net.lutris.Lutris
```

For the beta version, the project lists:

```bash
flatpak install flathub-beta --user -y net.lutris.Lutris
```

### Option 2: Your distribution's packages

The project downloads page lists these commands:

```bash
# Fedora
sudo dnf install lutris

# openSUSE
sudo zypper in lutris

# Arch Linux and Manjaro (Arch Extra; the page notes Manjaro updates are delayed)
sudo pacman -S lutris

# Solus
sudo eopkg install lutris

# Clear Linux
sudo swupd bundle-add lutris
```

Other routes from the same page: Lutris is pre-installed on Nobara, available in Pop!_OS through the COSMIC Store, in the Gentoo portage tree (`games-util/lutris`), in the Mageia App Db, and as a SlackBuild at slackbuilds.org. On CentOS Stream and derivatives such as RHEL 9 or Rocky Linux 9, the package is in EPEL, so enable EPEL first.

### Option 3: deb package for Ubuntu, Elementary and Linux Mint

The project says a deb package is available from the release page on GitHub. Download `lutris_0.5.23_all.deb` (about 2.4 MB) from the latest release, then install it with your package tool, for example:

```bash
sudo apt install ./lutris_0.5.23_all.deb
```

The `apt install ./file` form is a general apt feature, not a command from the project, and it pulls in dependencies from your configured sources.

### Option 4: Debian repository

For Debian, the project says packages are available on the openSUSE Build Service, and shows how to add a repository to receive updates. Follow the exact commands on the project downloads page at lutris.net, because they include the repository address, a signing key and the Debian release name. After adding the repository, the last two steps are:

```bash
sudo apt update
sudo apt install lutris
```

### Option 5: AppImage

The AppImage on the GitHub release (`Lutris-0.5.23-x86_64.AppImage`, about 131 MiB) is the file the download button on this page uses.

1. Download the file.
2. Make it executable: `chmod +x Lutris-0.5.23-x86_64.AppImage`
3. Run it: `./Lutris-0.5.23-x86_64.AppImage`

The README says that if Lutris is not installed from your package manager, some features such as browser integration support will be missing. The project's advice is to keep the latest release installed even if you also try other builds.

### Option 6: Steam Deck

For SteamOS, the project says to switch to Desktop Mode, open the Discover store, then search for and install Lutris.

### Option 7: From source

Lutris is written in Python and needs no compilation. The project says you do not need to install it: clone the repository, enter the folder and run `./bin/lutris -d`. You must satisfy the Python 3 dependencies (PyGObject3 and PyYAML) with your package manager. The project warns that Virtualenv and Pyenv are not supported, and that you should not use `setup.py install`.

## First run

1. Start Lutris from your application menu, or run `lutris` in a terminal.
2. Add games. Lutris can connect to Humble Bundle, GOG and Steam, and you can also install from community installer scripts on lutris.net.
3. Optional: create an account at lutris.net and link it, so the client can fetch your library. The README says only a token is stored, in `~/.cache/lutris/auth-token`.
4. For a game that needs Wine, make sure Wine is installed (unless you use Flatpak). Lutris will use a custom Wine build optimised for games when playing.
5. Click the game and press Play.

You can also install or launch a game from the terminal with a `lutris:` link, for example `lutris lutris:quake`.

### Controller tips on the Steam Deck

The project downloads page says to select "Create Steam shortcut" during installation to play from the Steam Deck UI. To use a controller in Desktop Mode, open Steam settings, go to Controller, open Desktop Configuration and set it to Disabled, then hold the Steam key to control the mouse.

## Updating

Update Lutris the way you installed it. Use your package manager for distribution packages, `flatpak update` for Flatpak, and download the newer AppImage or deb from the releases page. If you added the Debian repository, `sudo apt update` and `sudo apt upgrade` bring in new versions.

## Uninstalling

Remove the package with your package manager or `flatpak uninstall net.lutris.Lutris`. The README says Lutris keeps its data under `~/.local/share/lutris`, with the game database in `pga.db` and game settings in `games/*.yml`. Deleting that folder removes your library records and settings, so back it up first if you may reinstall. The command line also offers `--export` and `--import` to move games as archives.

## Troubleshooting

- **A game does not start:** check that Wine and graphics drivers are installed and recent. The project says these are needed for games made for Windows. Run `lutris -d` to see debug messages.
- **The client crashes:** the README suggests running through gdb to troubleshoot segmentation faults: `gdb -ex r --args "/usr/bin/python3" "./bin/lutris"`.
- **Missing dependencies when running from source:** install Lutris once through your package manager, even an older version, so all dependencies are available.
- **Browser integration does not work:** this feature needs Lutris installed from your package manager, according to the project.
- **Cannot reach the library:** log in again from the client. The client does not store your password, only a token.
- **The installer fails on your distribution:** open the project's bugtracker on GitHub and report the problem with your distribution and the command you ran.

If you are still stuck, use the forums or the Discord linked from lutris.net.
