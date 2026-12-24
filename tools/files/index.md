---
title: Files: Free Open-Source File Manager for Windows
description: Files is a free, open-source file manager for Windows with tabs, dual pane, tags and built-in Git. See features, install options and how it compares.
---

# Files

Files is a free, open-source file manager for Windows. It adds tabs, a dual-pane view, a columns layout, colour tags, a command palette and a built-in Git view, and it is meant to be used alongside the File Explorer that comes with Windows, not to remove it. The latest GitHub release is v4.4, published on 6 December 2026, under the MIT licence by the Files Community.

One thing to know first: the GitHub releases for Files carry no downloadable files. The project hands out the app through the Microsoft Store, a free classic installer on its website, and several package managers. This page explains each route and links to the official project pages. The download button on this page opens the GitHub releases page, which is the closest official download location on GitHub.

## What Files is

The project README describes Files as a modern file manager that helps users organise their files and folders. Its stated mission is to build the best file manager for Windows, built in the open so everyone can take part. Feedback and bug reports on GitHub shape the work. The README lists robust multitasking, file tags, deep integrations and an intuitive design as the main strengths.

The project website calls it "the file manager Windows deserves": a cleaner, more modern way to browse files, with tabs and tags when you need them. It is built and maintained by the open-source community and is a standalone app. You can keep using File Explorer next to it.

## Features in detail

The descriptions below come from the project README and the official website files.community. The pages describe the current stable version.

### Tabs and layouts

- **Tabs.** Browse several folders in one window. Press Ctrl+Shift+T to reopen a tab you closed by mistake.
- **Dual pane.** Open two folders next to each other in one window and drag files from one to the other.
- **Columns layout.** Each folder you open appears in a new column next to the last one, so you can see the whole path at a glance.
- **Compact overlay.** Keep a small Files window on top of your other apps.

### Finding things and running commands

- **Omnibar and command palette.** Open the palette from the Omnibar and type what you want to do, such as "dual pane" or "hidden items". Every command has a keyboard shortcut that you can change.
- **Filter a folder.** Press Ctrl+Shift+F and type part of a name to show only matching items.
- **Your own shortcuts.** Change any keyboard shortcut, or give one to a command that has none.
- **Custom toolbar.** Put your most used commands, such as Copy path, on the toolbar and choose which ones show a label.

### Organising files

- **Colour tags.** Mark files and folders with tags like Work or Photos. Click a tag in the sidebar to see everything that has it.
- **Folder sizes.** See how big each folder is directly in the file list, either per folder with View size or for all folders in Settings.
- **Sort files and folders together.** Mix folders in with files instead of listing them first.
- **File hashes.** Check a file's MD5, SHA-1 or SHA-256 hash in Properties.

### Archives

- **Smart extract.** Press Ctrl+Shift+E on an archive and Files picks the destination: a single item lands in the current folder, and many items go into a new folder.
- **Password protection.** Protect a new 7z or ZIP file with a password, or split a 7z file into smaller parts.

### Developer features

- **Built-in Git.** Inside a repository, see which files changed and each one's last commit, author and SHA. Switch branches, pull or push from the status bar.
- **Open in your code editor.** Open the current folder in VS Code or the editor you pick in Settings.
- The documentation also lists a terminal, cloud drives, FTP servers and third-party integrations as features. See the project docs for details.

### Look and feel

- **Custom backgrounds.** Put your own picture behind Files, choose how it fits and how much shows through, or give a single folder its own background.
- **Double-click to go up.** Double-click an empty spot in a folder to go up one level.
- The app supports many interface languages. The project says translations are done by the community.

## How to get Files

The official download page at files.community/download lists these ways to install. The install guide on this site has the steps for each:

| Route | Cost | Notes |
| --- | --- | --- |
| Microsoft Store (recommended by the project) | Paid | Your purchase funds development, updates install automatically, one click to install and remove. |
| Classic installer | Free | The same app as the Store version, opens in App Installer, and Files checks for new versions and updates in one click. |
| WinGet | Free | `winget install -e --id FilesCommunity.Files`. The page says the package is maintained by a third party. |
| Chocolatey | Free | `choco install files`. Third-party package. |
| Scoop | Free | `scoop install nonportable/files-np`. Third-party package. |
| PowerShell | Free | `Add-AppxPackage -AppInstallerFile` with the project's appinstaller address. Run in Windows PowerShell as administrator; PowerShell 7 does not work. |
| Offline install | Free | Download a set of package files and install them in order. Available for x64 and arm64. |

There is also a Files Preview version that can be installed alongside the stable release and gives early access to new features. On 24 December 2026 the download page listed stable version 4.4.0.0 and preview version 4.4.2.0.

The README says Files depends on community support and asks users to consider buying it from the Microsoft Store or sponsoring the project on GitHub if they use the classic installer. The free routes are free to install and use.

## Requirements

- **Windows.** Files is a Windows app. The pages checked for this listing do not state a minimum Windows version, so check the project's documentation before installing on an older system.
- **Windows Update and Delivery Optimization services.** The project says installation needs these two services. Modified versions of Windows that remove them, such as debloated or stripped builds, are not supported.
- **App Installer.** The classic installer opens in App Installer, which comes with Windows. If you see "Cannot open app package", the documentation says the App Installer component needs an update.
- **Processor.** The offline package supports x64 (AMD and Intel) and the bundle name includes arm64.

## How Files compares with File Explorer

Files is not a replacement that removes File Explorer. The project describes using it alongside File Explorer. The difference is the feature set: tabs, dual pane, columns, colour tags, a command palette and built-in Git are part of Files. This page does not compare it with other third-party file managers, because the project does not make such comparisons itself.

## Limits to know before you start

- **No files on the GitHub release.** The release page lists no downloadable assets, so you cannot get the app from GitHub directly. Use the routes in the table above.
- **Windows only.** There is no macOS or Linux version.
- **The best-supported route is paid.** The project recommends the Microsoft Store version and asks for support, but the classic installer and package managers are free.
- **Third-party packages.** WinGet, Chocolatey and Scoop packages are maintained by third parties, according to the official download page.
- **Updates restart the app.** Installing an update restarts Files, so save your work first.
- **Unsupported Windows variants.** Modified Windows builds that remove Windows Update or the Store are not officially supported.

## Privacy and licence

Files is released under the MIT licence, and the repository also carries the MPL-2.0 text, according to the files in the repository. The source code is on GitHub. The pages checked for this listing do not describe what data the app collects, so read the privacy page at files.community/privacy if that matters to you.

## Screenshot and credits

The screenshot on this page is the project's own README image. Files is built and maintained by the Files Community and contributors.

## FAQ

### Is Files free?

The app is open source under the MIT licence. You can install it free of charge with the classic installer or a package manager. The Microsoft Store version costs money, and the purchase supports the developers.

### Is Files a replacement for File Explorer?

No. The project describes it as a file manager to use alongside File Explorer.

### Does Files work on macOS or Linux?

No. Files is made for Windows.

### Why is there no download on the GitHub release page?

The project distributes the app through the Microsoft Store, its website installer and package managers. The GitHub release for v4.4 carries release notes and a changelog link but no app files.

### What is the difference between Files and Files Preview?

Files Preview can be installed alongside the stable version and gives early access to new features and improvements.

### Does Files support tabs and two folders at once?

Yes. It has tabs and a dual-pane view where you can drag files from one folder to the other.

### Can Files show Git information?

Yes. Inside a repository it shows changed files and each one's last commit, author and SHA, and lets you switch branches, pull and push from the status bar.

### How does Files update?

It checks for updates when it opens and periodically while it runs, and shows an indicator on the toolbar when one is available. Installing an update restarts the app.

### What should I do if the installer says "Cannot open app package"?

The documentation says your device needs an update for the App Installer component. You can update it from the Microsoft Store app or with the App Installer installer from Microsoft.

### Where do I find the log file?

In Files, open Settings, then About, then Open log location. The project says usernames and paths are masked in the log so it can be shared when reporting an issue.
