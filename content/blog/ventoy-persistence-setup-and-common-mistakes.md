---
title: "Ventoy Persistence: How to Set It Up and Fix Common Mistakes"
meta_title: "Ventoy Persistence Setup: Backend File, Labels and Fixes"
description: "Save changes on a Ventoy live Linux USB. Create a persistence .dat file, set the right label, edit ventoy.json and extend or shrink the file."
excerpt: "Ventoy persistence needs a backend .dat file, the right label for your distro and one entry in ventoy.json. Here is the setup from the official plugin page, and where it usually goes wrong."
published_at: 2026-12-25
updated_at: 2026-12-25
tool: ventoy
---

Ventoy persistence lets a Linux live ISO keep the changes you make between boots. You do not create a separate partition. You put a persistence data file on the first partition and tell Ventoy about it in a JSON file.

This guide is compiled from the official [Ventoy Persistence Plugin page](https://www.ventoy.net/en/plugin_persistence.html), not tested on a device. For the Ventoy download and install steps, see the [Ventoy page](/ventoy) and [how to install Ventoy](/ventoy/how-to-install). For Secure Boot and boot errors, see [Ventoy Secure Boot and "Not Booting" Fixes](/blog/ventoy-secure-boot-persistence-and-boot-fixes).

## Which distros does persistence work with?

The plugin page says Arch, Ubuntu and distros based on them are supported. Its tested list gives each distro a label that the data file must carry:

| Distro (tested ISO on the page) | Label | Note from the page |
| --- | --- | --- |
| Arch Linux | `vtoycow` | Arch-based distros are also supported |
| Ubuntu, Linux Mint, elementary OS, Zorin, Kaspersky Rescue Disk | `casper-rw` | |
| MX Linux | `MX-Persist` | |
| Kali | `persistence` | Needs the `-c persistence.conf` option, and the "Live USB Persistence" boot option |
| CloneZilla | `persistence` | Needs the `-c persistence.conf` option |
| Fedora | `vtoycow` | Add `selinux=0` to the boot options |

The page marks the tested list as still being updated, so a distro that is missing from it is not proven to fail. It is simply untested there.

## Step 1: Create the backend data file

The backend file is a disk image with a label. You can download a ready-made one from the [Ventoy backend releases](https://github.com/ventoy/backend/releases), or create your own with the `CreatePersistentImg.sh` script that the plugin page links to.

On Linux, run it as root. Examples from the page:

```bash
sudo bash CreatePersistentImg.sh                      # 1 GB, ext4, label casper-rw
sudo bash CreatePersistentImg.sh -l MX-Persist        # 1 GB, ext4, label MX-Persist
sudo bash CreatePersistentImg.sh -s 2048              # 2 GB, label casper-rw
sudo bash CreatePersistentImg.sh -l persistence -c persistence.conf
```

The last command also creates a `persistence.conf` inside the file containing one line, `/ union`. The page says some distros require it, and names Debian, Kali and CloneZilla as examples.

Things the page tells you to watch:

- Pick the label for your distro. The `-l` option sets it, and the default is `casper-rw`.
- The script accepts ext2, ext3, ext4 and xfs.
- When you copy the file to the USB drive, flush the buffer with `sync`.
- The file must sit on the **first partition**. It can be in the root or any subfolder.

## Step 2: Tell Ventoy about it in ventoy.json

Create or edit `/ventoy/ventoy.json` on the first partition. The page recommends the GUI tool VentoyPlugson for this. A hand-written entry looks like this, adapted from the page's example:

```json
{
    "persistence": [
        {
            "image": "/ISO/ubuntu-20.04-desktop-amd64.iso",
            "backend": "/persistence/ubuntu_20.04_1.dat"
        }
    ]
}
```

The keys, as the page describes them:

- `image`: the full path of the ISO. Fuzzy matching is supported.
- `backend`: one data file path, or a list of paths. With a list, Ventoy shows a menu before boot.
- `autosel` (optional): which backend to select automatically. `0` boots without persistence, `1` is the first file, `2` the second, and so on. The default is 1.
- `timeout` (optional): how long the prompt menu waits, with the rule below.

The `timeout` rules on the page:

- Greater than 0: the prompt appears and selects the default after that time.
- Equal to 0: the prompt appears and waits for you indefinitely.
- Not set: if `autosel` is set, that choice is used and no prompt appears. If `autosel` is not set, it behaves as `timeout` 0.

You can also give the same ISO several data files and share one data file between ISOs, as long as the distros support it.

## Step 3: Boot and choose

When you boot an ISO that has a persistence entry, the page says a prompt appears (from Ventoy 1.0.12). You choose whether to use the backend file this time, and which one.

## Common mistakes the page points to

- **Wrong label.** Ubuntu-family distros use `casper-rw`, MX Linux uses `MX-Persist`, and Kali and CloneZilla use `persistence`. The label is set when you create the file.
- **Missing `persistence.conf`.** Kali and CloneZilla need it, and the script's `-c persistence.conf` option creates it.
- **File on the wrong partition.** It has to be on the first partition, the one where your ISOs live.
- **Fedora without `selinux=0`.** The page lists it as a requirement.
- **Unflushed copy.** Run `sync` after copying to the drive.

## Extend or shrink the data file

If the space runs out, you can use a bigger new file, but you would have to back up and restore your data. The page offers `ExtendPersistentImg.sh` to grow the file without losing data:

```bash
sudo bash ExtendPersistentImg.sh persistent.dat 2048
```

That adds 2048 MB. From Ventoy 1.0.53 a negative number shrinks the file:

```bash
sudo bash ExtendPersistentImg.sh persistent.dat -2048
```

Shrinking works only on ext4 files, because XFS cannot be shrunk without losing data. Make sure the file still holds everything inside it after the shrink.

## FAQ

### Do I need a separate partition for Ventoy persistence?
No. The page says you do not need to create a partition or add a persistence boot parameter. You need a data file on the first partition and the JSON entry.

### Can one ISO have several persistence files?
Yes. Give `backend` a list of paths and Ventoy shows a menu to choose before boot. Use `autosel` to pick a default.

### Does persistence work with every distro?
The page says Arch, Ubuntu and distros based on them are supported, and lists the tested ISOs above. Others may need extra steps or may not work.

### Which file systems can the data file use?
The script accepts ext2, ext3, ext4 and xfs. Only ext4 files can be shrunk.

---

*Toolbit is not affiliated with or endorsed by Ventoy.*
