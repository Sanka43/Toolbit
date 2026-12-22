---
title: "LocalSend Not Finding Devices? Fixes for Windows, Android and iPhone"
meta_title: "LocalSend Not Finding Devices? Fixes That Work"
description: "LocalSend can't see your other device? Check Wi-Fi isolation, VPN, firewall port 53317, iPhone Local Network permission, or add the IP manually."
excerpt: "LocalSend finds devices over your local network. When it can't, the cause is almost always the router, a firewall, a VPN or a permission."
published_at: 2026-12-22
updated_at: 2026-12-22
tool: localsend
---

LocalSend does not use the internet or a server. Your devices find each other over the local network, so when one is missing from the list, something is blocking that local traffic. The usual causes are router settings, a firewall, a VPN or a phone permission.

This guide is compiled from the official LocalSend [README](https://github.com/localsend/localsend#readme) and its [protocol documentation](https://github.com/localsend/protocol). We have not tested each step on every device. To install the app first, see [how to install LocalSend](/localsend/how-to-install). The [LocalSend page](/localsend) lists the current release.

## How LocalSend finds other devices

The protocol documentation describes two discovery methods:

- **Multicast (the default).** When the app starts, it announces itself to a multicast address, `224.0.0.167` on port `53317`. Other devices on the network answer.
- **HTTP scan (legacy mode).** If multicast fails, the app can send a request to the local IP addresses it can reach.

The same documentation says some devices do not support multicast or may not be allowed to run a server. That is why a device can be reachable one way and invisible the other.

Transfers use HTTPS, with a certificate generated on each device, according to the README.

## Quick checks first

Rule these out before changing any settings:

1. Both devices are on the **same Wi-Fi network** (or the same wired network).
2. LocalSend is open on both devices. The README says the app can start hidden in the tray, but a quit or force-stopped app cannot be discovered.
3. Both devices run a recent version. Check the [LocalSend page](/localsend) for the current one.
4. Restart the app, then the device.

## Router: guest networks and AP isolation

The README says to make sure AP isolation is off on your router. It adds that this is usually the default, but some routers have it on, especially for guest networks.

AP isolation stops devices on the same Wi-Fi from talking to each other. If your phone is on a "guest" network and your laptop is on the main one, LocalSend cannot connect them. Put both devices on the same network and turn AP isolation off. The setting name differs between routers.

## Firewall: allow port 53317

The README gives this firewall table:

| Traffic | Protocol | Port | Action |
| --- | --- | --- | --- |
| Incoming | TCP and UDP | 53317 | Allow |
| Outgoing | TCP and UDP | Any | Allow |

On Linux with `ufw`:

```bash
sudo ufw allow 53317
```

With `firewalld`, the README gives:

```bash
sudo firewall-cmd --permanent --add-port=53317/tcp
sudo firewall-cmd --permanent --add-port=53317/udp
sudo firewall-cmd --reload
```

On Windows, allow LocalSend through Windows Defender Firewall, or create an inbound rule for port 53317 on TCP and UDP. The README does not describe the Windows steps or network profiles, and the exact screens differ by version, so use Microsoft's firewall documentation for those.

## iPhone and Mac: Local Network permission

The README says to toggle the Local Network permission on macOS and iOS. On an iPhone, open **Settings**, find LocalSend and check that **Local Network** is on. If it is already on, turn it off and on again, then reopen the app.

## VPNs

The README says that if a VPN is on, you should allow local traffic or switch the VPN off for the transfer. Some VPN apps have a setting that allows access to the local network. Names vary by app.

## Hotspots and other setups

The README does not describe hotspot behaviour, so we do not promise one. If you share files between two phones, put both on the same Wi-Fi network, or connect one to the other's hotspot, then check whether devices appear. If they do not, use the manual method below.

## Add or send to a device by IP address

If automatic discovery fails, the README lists manual sending: enter the receiver's IP address yourself. The protocol's HTTP scan exists for this case.

Find the receiving device's IP address in its network settings. Then look for the option to send to an IP address in the app's send screen and enter it. The exact name and place can change between versions. The default port is `53317`. If the connection still fails, the firewall or AP isolation is blocking it.

The command-line version, `localsend-cli`, also accepts an IP address: for example `localsend-cli send --to 192.168.27.26 report.pdf`, from the README.

## Slow transfers

If devices connect but transfers are slow, the README suggests 5 GHz Wi-Fi.

## When nothing works

Work from the cheapest test to the most involved:

1. Connect both devices to a phone hotspot or a different router. If that works, the original router is the cause.
2. Turn off the firewall on one device for a minute. If devices appear, add the port rule, then turn the firewall back on.
3. Open an issue on the [LocalSend GitHub repository](https://github.com/localsend/localsend/issues). Include your operating systems, app version and what you already tried.

## Frequently asked questions

### Why can't LocalSend see my phone?

The most common reasons are AP isolation or a guest network, a firewall blocking port 53317, a VPN, and a missing Local Network permission on iPhone.

### Which port does LocalSend use?

`53317`, for both TCP and UDP, according to the README and protocol documentation.

### Does it need the internet?

No. It works over your local network. See the [LocalSend page](/localsend).

### Is it safe on public Wi-Fi?

The README says transfers use HTTPS. Public networks often turn on AP isolation, so devices may not find each other anyway.

---

*Toolbit is not affiliated with or endorsed by the LocalSend project.*
