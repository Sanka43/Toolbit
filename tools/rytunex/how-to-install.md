---
title: How to Install RyTuneX on Windows (Store or WinGet)
description: Install RyTuneX on Windows 10 or 11 from the Microsoft Store or WinGet, create a restore point first, then update, remove or troubleshoot it.
---

# How to install RyTuneX

RyTuneX installs on Windows 10 (20H1 and up) and Windows 11. The project README recommends the Microsoft Store and also gives a WinGet command. It says the project no longer provides packages for sideloading, so there is no installer file to download from GitHub. This guide follows the README; Toolbit has not tested these steps on every Windows build.

## Before you start

- Use Windows 10 (version 20H1 or later) or Windows 11.
- Sign in with an account that may install apps. On a work PC an administrator may need to allow it.
- Create a system restore point. The README warns: "Always create a system restore point before applying deep system tuning changes." Open the Start menu, search for "Create a restore point", choose your system drive and select Create.
- Close other tuning tools so two programs do not change the same settings.
- Do not download RyTuneX from random websites. The README says to install from the Microsoft Store to ensure authenticity and security.

## Install on Windows

### Option 1: Microsoft Store (recommended)

1. Open the Microsoft Store on your PC.
2. Search for RyTuneX, or open the listing for product ID `9PDH8M7HF2SQ` given in the README.
3. Check that the app is the one by the project author, then select Get or Install.
4. When it finishes, open RyTuneX from the Start menu.

The README lists these benefits of the Store route: automatic updates, a verified and secure installation and integration with Windows.

### Option 2: WinGet

If you prefer the command line, the README gives this command. Run it in Windows Terminal or PowerShell:

```powershell
winget install --id 9PDH8M7HF2SQ
```

Accept the source terms if WinGet asks. The ID is the Microsoft Store product ID, so WinGet installs the same Store app.

### Option 3: The releases page

The button on this page opens the GitHub releases page. At the time of writing, release v1.8.1 lists no downloadable files, so use it to read the release notes and the source code, not to get an installer.

## First run

1. Start RyTuneX and look at the Home page, which shows live CPU, GPU, RAM, disk and network graphs according to the README.
2. Open the Optimize page. Use the `Safe` preset first if you are unsure, and read the risk badge on each tweak (`Safe`, `Cosmetic`, `Moderate`, `Caution`).
3. Open an inspection flyout to see what a tweak does before you apply it.
4. Apply a small group of changes, restart Windows if asked, and test your normal work before applying more.
5. Learn where rollback is: each tweak has a rollback action, and the README describes a Revert All Changes option.

Take care with the Debloat page: removing pre-installed apps in bulk is hard to judge from names alone. Remove only apps you recognise.

## Verify the download

For a Store install, check that the Store listing shows the product ID `9PDH8M7HF2SQ` and the project author. For WinGet, the ID in the command is that same ID. If you ever find a file claiming to be a RyTuneX installer on another site, do not run it: the README says the project provides no sideload packages.

## Updating

The README lists automatic updates as a benefit of the Microsoft Store route. You can also open the Store Library and check for updates, or run `winget upgrade --id 9PDH8M7HF2SQ` for a WinGet install. Read the release notes on the releases page before large updates.

## Uninstalling

Open Settings, then Apps, then Installed apps, find RyTuneX and choose Uninstall. Removing the app does not undo the Windows settings you changed. Use rollback or Revert All Changes inside RyTuneX first, or use your restore point, if you want to go back.

## Troubleshooting

- **The Store does not find the app.** Open the product ID link from the README, update the Microsoft Store app, and check that the Store is allowed on your PC.
- **WinGet cannot find the ID.** Update the App Installer from the Store, then run `winget source update` and try again.
- **A tweak had an unwanted effect.** Roll back that item, restart Windows, and test again. If needed, use Revert All Changes or the restore point you made.
- **Settings change after a Windows Update.** The README mentions automated re-application of tuning after updates; check the Optimize page and reapply what you want.
- **Something looks wrong or crashes.** Search the issue tracker of the project repository, then open a new issue with your Windows version and the steps that cause it.
