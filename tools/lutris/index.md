---
title: Lutris: Open-Source Game Launcher for Linux
description: Lutris is a free, open-source Linux game launcher that runs games from many platforms via Wine and emulators. See features, requirements and downloads.
---

# Lutris

Lutris is a free, open-source game launcher for Linux. It gives you one place to install and start video games from many eras and platforms, by combining existing emulators, engine re-implementations and compatibility layers such as Wine. The latest GitHub release is v0.5.23, published on 26 November 2026, under the GPL-3.0 licence, by the Lutris project and its contributors.

The short answer for most people: Lutris runs on current Linux systems with Python 3 and GTK, it is usually installed from your distribution's package manager or from Flathub, and Windows games also need Wine and up-to-date graphics drivers unless you use the Flatpak. This page also offers the AppImage from the GitHub release as a download.

## What Lutris is

The project README describes Lutris as a tool that helps you install and play games "from all eras and from most gaming systems". It does not replace the engines that run the games. Instead it uses emulators, engine re-implementations and compatibility layers that already exist, and puts one interface in front of them so you can launch everything from a single library.

The client can connect with services such as Humble Bundle, GOG and Steam, which makes your game libraries available inside Lutris. Game downloads and installations are automated through scripts that anyone can write and share.

## Features in detail

### Scripted installers

Lutris installations are fully automated through scripts, written in either JSON or YAML. The README points to `docs/installers.rst` in the repository and to lutris.net for the syntax. Because installers are scripts, community members can add support for a game without changing Lutris itself.

### Game library and accounts

You can create an optional account at lutris.net and link it with the client, which lets the client fetch your library from the website. Through the website you can also sync your Steam library to your Lutris library. The README says the client stores only a token when connected, and your login credentials are never saved. The token is kept in `~/.cache/lutris/auth-token`.

### Layered configuration

Settings live in layers. System defaults are in `system.yml`, runner settings are in `runners/*.yml` and per-game settings are in `games/*.yml`. The README states that game-specific configuration overrides runner-specific configuration, which in turn overrides the system configuration. The library itself is an SQLite database file called `pga.db`. Most files are under `~/.local/share/lutris`, and the README says you should not need to edit them by hand, since everything can be changed from the client.

### Runners

Runners are the programs Lutris uses to run a game, such as Wine versions or emulators. Lutris can download runners from lutris.net. The command line lists known runners and Wine versions, and installs or removes a runner with `--install-runner` and `--uninstall-runner`. The project downloads page also says that when you play Windows games Lutris uses a custom version of Wine optimised for games.

### Command-line options

The README lists options including:

- `--list-games` and `--installed` to list your games
- `--json` to print the list in JSON format
- `--install` to install a game from a YAML file
- `--exec` to run a program inside the Lutris runtime
- `--output-script` to generate a bash script that runs a game without the client
- `--export` and `--import` to move games as archives, with `--dest` for the folder
- `--reinstall` to reinstall a game
- `--version` and `--debug`

### lutris: links

You can pass a `lutris:` link and a game identifier, for example `lutris lutris:quake`. Lutris installs the game if it is not installed yet and launches it otherwise. With `--reinstall` it always installs.

## System requirements

| Item | Requirement |
| --- | --- |
| Operating system | A current Linux distribution |
| Runtime | Python 3 and GTK libraries, any desktop environment |
| Windows games | A recent Wine and graphics drivers (not needed for the Flatpak) |
| Cost | Free; the project is community-supported and accepts donations |
| Account | Optional (lutris.net) |

The project downloads page says Lutris is compatible with any up-to-date Linux system and that packages are provided for current distributions. It does not state minimum hardware, and the real requirements depend on the games you run.

## Which download should I use?

The v0.5.23 release has two files. `Lutris-0.5.23-x86_64.AppImage` (about 131 MiB) is the file the download button on this page uses. `lutris_0.5.23_all.deb` (about 2.4 MB) is a Debian-style package, which the project downloads page recommends for Ubuntu, Elementary and Linux Mint. Many distributions also carry Lutris in their own repositories, and the project publishes a Flatpak on Flathub. The [install guide](/lutris/how-to-install) walks through each route.

## How Lutris compares with other ways to play

| Approach | What it does | Trade-off |
| --- | --- | --- |
| Lutris | One launcher over Wine, emulators and engine re-implementations, with installer scripts | You may need to install Wine and drivers yourself |
| Running Wine by hand | Direct control of one Wine setup | Each game is configured manually |
| A single emulator | Runs one system well | Only that system |

The comparison is general. This page makes no claims about game compatibility, speed or the number of games, because the project does not publish such figures in its README.

## Limits and things to know

- Lutris is Linux-only. There is no Windows or macOS build.
- It relies on other software. A game works only if its Wine version, emulator or engine and your drivers support it.
- Windows games need Wine installed, unless you use the Flatpak, according to the project downloads page.
- Running from the source folder is possible, but the project recommends installing Lutris at least once through your package manager so all dependencies are present.
- The project warns against `setup.py install`, and says virtualenv and pyenv are not supported. Use the Python provided by your distribution.
- Installer scripts are community-written. Read what a script will download before you run it.
- Toolbit hosts no files, and has not tested Lutris with any game.

## Where to get help

The project points to lutris.net for the downloads page, forums and the bugtracker on GitHub. For setting it up step by step, read the [install guide](/lutris/how-to-install).

## FAQ

### What is Lutris?

Lutris is a free, open-source game launcher for Linux that installs and runs games from many platforms through Wine, emulators and engine re-implementations.

### Is Lutris free and open source?

Yes. It is released under the GPL-3.0 licence and the source is on GitHub. The project is community-supported and accepts donations.

### Does Lutris run on Windows or macOS?

No. Lutris is for Linux.

### Do I need Wine to use Lutris?

For Windows games, yes. The project downloads page says to install a recent Wine unless you run Lutris from Flatpak. Lutris also uses a custom Wine build optimised for games when playing.

### Do I need a Lutris account?

No. An account at lutris.net is optional and is used to sync your library.

### Does Lutris store my password?

The README says the client stores only a token and never saves your login credentials.

### Can Lutris use my Steam, GOG or Humble Bundle library?

The README says the client can connect with those services to make your libraries available.

### How do I install Lutris?

Use your distribution's package manager, Flathub, the deb package from the GitHub release, or the AppImage. The install guide has the commands the project lists.

### What is an installer script?

A JSON or YAML file that describes how to download and set up a game, so Lutris can automate the install.

### Which file should I download?

The AppImage works without a package manager. On Ubuntu, Elementary or Linux Mint the project suggests the deb package from the release page.
