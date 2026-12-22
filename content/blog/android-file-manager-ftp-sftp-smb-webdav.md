---
title: "Material Files: Android File Manager with FTP, SFTP, SMB and WebDAV"
meta_title: "Material Files: Android FTP, SFTP, SMB, WebDAV"
description: "Material Files is an open source Android file manager with root, archive and NAS support (FTP, SFTP, SMB, WebDAV). What it does and where to get it."
excerpt: "A free, open source file manager for Android 5.0+ that can also browse FTP, SFTP, SMB and WebDAV servers. Here is what the README lists."
published_at: 2026-12-22
updated_at: 2026-12-22
tool: material-files
---

Material Files is an open source file manager for Android 5.0 and later with a Material Design interface. This summary is compiled from its README, not tested on a device. Downloads are on the [Material Files page](/material-files) and [how to install](/material-files/how-to-install).

## What it can do

From the README:

- **NAS support:** view and manage files on FTP, SFTP, SMB and WebDAV servers.
- **Root support:** view and manage files with root access.
- **Archives:** view, extract and create common compressed files.
- **Breadcrumb navigation** through the filesystem.
- **Themes:** custom colors and night mode with optional true black.
- **Linux-aware:** it understands symbolic links, file permissions and SELinux context, and uses Linux system calls rather than parsing `ls` output.

## Using it with a NAS or server

The README says it supports these protocol types but does not document setup steps. Typically you need the server address and your account details; check the project's issues and docs for protocol-specific options. This guide does not claim performance or encryption details beyond the protocol names.

Prefer SFTP over plain FTP when you have a choice, since FTP sends data unencrypted in general.

## Where to get it

The README links Google Play, F-Droid and a universal APK on GitHub. Pick one source and keep to it for updates.

## FAQ

### Does it need root?
No. Root support is optional.

### Which Android versions?
Android 5.0 and later per the README.

---

*Toolbit is not affiliated with or endorsed by Material Files.*
