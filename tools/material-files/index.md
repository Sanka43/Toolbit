---
title: "Material Files: Open-Source File Manager for Android"
description: "Download Material Files, a free open-source Material Design file manager for Android with archive, root, FTP, SFTP, SMB and WebDAV support."
---

# Material Files

Material Files is an open-source file manager for Android 5.0 and later that follows Material Design closely. It is made by [Hai Zhang](https://github.com/zhanghai/MaterialFiles) under the GPL-3.0 licence. Toolbit is not affiliated with or endorsed by the project. The official source is the [Material Files GitHub repository](https://github.com/zhanghai/MaterialFiles).

## What Material Files does

- **Breadcrumb navigation** through the file system.
- **Root support** to view and manage files with root access.
- **Archives:** view, extract and create common compressed files.
- **Network storage:** browse and manage files on FTP, SFTP, SMB and WebDAV servers.
- **Themes:** custom colours and a night mode with optional true black.
- **Linux-aware:** it understands symbolic links, file permissions and SELinux context, using Linux system calls instead of parsing `ls`.

It is open source, so you can check what it does with root access, which was one of the author's reasons for writing it.

## Downloads and platforms

Version 1.7.5 on GitHub releases provides `app-release-universal.apk`, an F-Droid-flavour APK and an `.aab` bundle. It is an Android app only. It is also on Google Play and F-Droid; those builds are signed differently, so updates only come from the store you installed from. See the [installation guide](/material-files/how-to-install).

## Frequently asked questions

### Is Material Files free?

Yes. It is open source under the GPL-3.0 licence.

### Does it need root?

No. Root is optional and only needed for files outside normal storage.

### Can it replace Android's built-in file picker?

No. The author notes it is not a replacement for Android's DocumentsUI and relies on it for things like SD card access.
