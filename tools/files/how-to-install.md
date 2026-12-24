---
title: How to Install Files File Manager on Windows
description: Install the Files file manager on Windows from the Microsoft Store, the free classic installer, WinGet, Chocolatey, Scoop, PowerShell or offline files.
---

# How to install Files on Windows

Files is a free, open-source file manager for Windows. The GitHub releases for Files contain no downloadable app files, so you install it from the routes the project lists on its download page at files.community/download. This guide explains each route, in the order the project suggests, and what to do if an install fails.

## Before you start

1. Use a normal, unmodified Windows. The project says installation needs the Windows Update and Delivery Optimization services, and that modified versions of Windows with those services removed are not supported.
2. Pick one route from the list below. You only need one.
3. Close File Explorer windows you are working in. Files can run next to Explorer, but you should save your work before installing anything.

| Route | Cost | Best for |
| --- | --- | --- |
| Microsoft Store | Paid | The easiest route, and the one the project recommends to support development. |
| Classic installer | Free | Installing without the Store. |
| WinGet | Free | Command-line installs on Windows with WinGet. |
| Chocolatey | Free | People who already use Chocolatey. |
| Scoop | Free | People who already use Scoop. |
| PowerShell | Free | Installing the package directly with Windows PowerShell. |
| Offline install | Free | A computer with no internet access at install time. |

Two versions exist. Files (stable) is the recommended one. Files Preview can be installed alongside stable and gives early access to new features. On 24 December 2026 the download page listed stable 4.4.0.0 and preview 4.4.2.0.

## Install on Windows

### Option 1: Microsoft Store (recommended)

1. Open the download page at files.community/download and choose the Files tile, or search for Files in the Microsoft Store.
2. Select Get or buy the app. The project notes that buying Files from the Store helps pay for development.
3. When the install finishes, open Files from the Start menu.

The Store version updates automatically, and you can remove it with one click.

### Option 2: classic installer (free)

1. Open files.community/download, choose Other ways to install, then pick Classic installer.
2. Choose Download installer. Windows opens it in App Installer, which comes with Windows.
3. Follow the App Installer window and select Install.
4. Open Files from the Start menu.

This is the same app as the Store version. Files checks for new versions and updates in one click. The project asks you to consider sponsoring it if you use this free route.

### Option 3: WinGet

1. Open a terminal.
2. Run: `winget install -e --id FilesCommunity.Files`
3. Start Files from the Start menu when it finishes.

The download page notes that this package is maintained by a third party.

### Option 4: Chocolatey

1. Open a terminal.
2. Run: `choco install files`

This package is also noted as maintained by a third party.

### Option 5: Scoop

1. Open a terminal.
2. Run: `scoop install nonportable/files-np`

Scoop users should also note the third-party package notice on the download page.

### Option 6: PowerShell

1. Open Windows PowerShell as administrator. PowerShell 7 will not work for this route.
2. Run the command shown on the download page: `Add-AppxPackage -AppInstallerFile https://cdn.files.community/files/stable/Files.Package.appinstaller`

### Option 7: offline install

1. On the download page, choose Other ways to install, then Offline install.
2. Choose your processor, x64 for AMD and Intel computers.
3. Download the files the page lists: two VCLibs packages, the Windows App Runtime package and the Files package bundle.
4. Install them in the order listed on the page.

Use only the files linked from files.community/download, and compare them with what the page lists.

## First run

1. Start Files from the Start menu.
2. Press Ctrl+Shift+T to reopen a tab you closed by mistake.
3. Open the Omnibar and type "dual pane" to find the dual pane command, or "hidden items" to show hidden files.
4. Press Ctrl+Shift+F in a folder and type part of a name to filter it.
5. Open Settings to change shortcuts, the toolbar and the background.

The command palette shows the shortcut for each command, so use it if a shortcut above does not work for you.

## Updating

Files checks for updates when it opens and periodically while it runs, and shows an indicator on the toolbar when an update is available. You can also update from the Microsoft Store, or by downloading the classic installer again. Installing an update restarts Files, so save your work first. If an update fails, make sure you have a stable internet connection and enough free disk space, restart your computer and try again.

## Uninstalling

The Store version can be removed with one click from the Store. For other routes, use Settings, then Apps, and remove Files like any other Windows app, or use your package manager's uninstall command. Your own files are not stored inside the app.

## Troubleshooting

- **"Cannot open app package" appears.** Your computer needs an update for the App Installer component. Update it from the Microsoft Store app or install the latest App Installer from Microsoft.
- **The install fails with no clear error.** Check that the Windows Update and Delivery Optimization services are enabled. The project's documentation describes opening Services, setting both to Manual, starting them and trying the install again. This applies to modified Windows builds, which the project does not officially support.
- **The PowerShell command fails.** Make sure you used Windows PowerShell as administrator, not PowerShell 7.
- **You cannot find a download on GitHub.** That is expected: the GitHub release has no app files. Use one of the routes above.
- **You need to send a log.** Open Settings, then About, then Open log location. The project says usernames and file paths are masked in the log.

For anything else, use the Troubleshooting page at files.community/docs, or open an issue in the GitHub repository.
