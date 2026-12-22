---
title: "Syncthing vs Resilio Sync vs Nextcloud: Private File Sync Compared"
meta_title: "Syncthing vs Resilio Sync vs Nextcloud Compared"
description: "Compare Syncthing, Resilio Sync and Nextcloud for syncing files without a big-tech cloud: server needs, privacy, mobile support and backup limits."
excerpt: "Syncthing moves files directly between your devices, Nextcloud keeps them on a server you run, and Resilio is a closed-source alternative. Here is how they differ."
published_at: 2026-12-22
updated_at: 2026-12-22
tool: syncthing
---

Syncthing syncs folders directly between your own devices, with no server holding your files. Nextcloud is a self-hosted server that stores your files, calendar and more. Resilio Sync is a proprietary peer-to-peer tool. Pick Syncthing for device-to-device sync, Nextcloud for a full private cloud, and be careful treating any of them as a backup.

This comparison is compiled from the official Syncthing documentation and FAQ, the Nextcloud server README and the Resilio website, read on 22 December 2026. Some of Syncthing's statements about Resilio come from the Syncthing project itself, so they are not neutral. We have not tested the three side by side. [Syncthing](/syncthing) is at version 2.2.0.

## Sync, backup and cloud storage are different things

- **Sync** keeps the same files on several devices. A change or a deletion on one device spreads to the others.
- **Backup** keeps old copies so you can recover from mistakes.
- **Cloud storage** keeps files on someone's server and gives you access from anywhere.

The Syncthing FAQ is direct about this. Asked whether Syncthing is an ideal backup application, it says no, because all changes to your files, including deletions, are propagated to all your devices. It says you can enable versioning, but encourages you to use other tools to keep your data safe.

## How each one works

| | Syncthing | Nextcloud | Resilio Sync |
| --- | --- | --- | --- |
| Where files live | On your own devices, exchanged directly when they are online at the same time | On a server you choose | Peer to peer, per the Syncthing FAQ |
| Licence | Open source (MPL-2.0) | Open source (AGPL-3.0 per the server README) | Proprietary, per the Syncthing FAQ |
| Beyond file sync | No | Calendar, contacts, mail, video chat and other apps | Not confirmed |

Syncthing says it does not upload your data to the cloud. It exchanges data between your machines as soon as they are online at the same time. That means a device that is switched off cannot receive changes until it is back on.

The Nextcloud README describes storing your files, contacts and calendars on a server of your choosing, and syncing them among your devices. You can sign up with a provider, install a server yourself, or use a hosting provider.

On Resilio, the Syncthing FAQ describes Resilio Sync as proprietary and says it uses a closed protocol. Resilio's own website currently centres on business products, so check what it offers for personal use today. We did not confirm that.

## Setup effort

- **Syncthing.** Each device has an ID, and both sides must add each other before connecting. The FAQ says device IDs are not sensitive. The [how-to guide](/syncthing/how-to-install) covers sharing a folder.
- **Nextcloud.** You need a server, either your own or a provider's. That gives more features and more upkeep.
- **Resilio.** We did not test setup.

The Syncthing FAQ also admits its setup is more complicated than BitTorrent/Resilio Sync.

## Privacy and encryption

Syncthing has an optional feature that lets you set a password on a folder when sharing it with another device, so that device only receives encrypted data. The docs label this beta and testing only. With Nextcloud, privacy depends on where you host it. Its README lists encryption mechanisms and two-factor authentication.

## Mobile support

- Syncthing's official project does not support iOS. The FAQ says the team has no plans to, because of iOS limits on background processing. It names an open-source iOS app, sushitrain, and a commercial packaging, Mobius Sync, as options. We have not tested either. Check Syncthing's page for Android availability.
- Nextcloud's README says you can sign up through its apps. We did not check iOS details.
- Resilio's availability on mobile was not verified here. The Syncthing FAQ lists several platforms including iOS and Android, citing Wikipedia.

## Conflicts and versioning

Syncthing lets you set file versioning per folder. It is off by default. Options include trash can, simple, staggered and external. Versioning only applies to changes received from other devices, so a local change cannot be archived.

## Which to choose

| You want | Pick |
| --- | --- |
| Folders kept in sync between your computers and Android phone | Syncthing |
| One place with files, calendar, contacts and sharing with other people | Nextcloud |
| A closed-source alternative | Resilio, after checking its current personal offer |
| Protection against accidental deletion | A real backup tool, plus versioning |

For one-off transfers between nearby devices, [LocalSend](/localsend) is simpler than any sync tool.

## FAQ

### Is Syncthing a backup?

No, according to its own FAQ, because deletions and changes spread to every device.

### Does Syncthing need a server?

No. Devices connect to each other. The FAQ says it exchanges data between your machines whenever they are online at the same time.

### Syncthing or Nextcloud?

Syncthing for syncing folders between devices you own. Nextcloud for a server that stores files and offers extra apps.

### Does it work on iPhone?

Not officially. The FAQ points to third-party apps, which are separate projects.

---

*Toolbit is not affiliated with or endorsed by Syncthing, Nextcloud or Resilio.*
