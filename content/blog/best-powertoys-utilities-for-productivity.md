---
title: "The PowerToys Utilities Actually Worth Using (and How to Set Them Up)"
meta_title: "Best PowerToys Utilities and How to Set Them Up"
description: "Which PowerToys utilities save time: FancyZones, PowerToys Run, PowerRename, Color Picker and more, with default shortcuts and setup tips from Microsoft's docs."
excerpt: "PowerToys bundles dozens of utilities. These are the ones worth learning first, with the default shortcuts as Microsoft documents them."
published_at: 2026-12-22
updated_at: 2026-12-22
tool: powertoys
---

Microsoft PowerToys ships a long list of utilities, and most people use only a few. A good starting set is FancyZones for window layouts, PowerToys Run or Command Palette for launching things, PowerRename for bulk renaming, Color Picker for screen colours and Always On Top for pinning a window. Turn on only what you will use.

The shortcuts and descriptions below come from the official [PowerToys documentation on Microsoft Learn](https://learn.microsoft.com/windows/powertoys/), read on 22 December 2026, for version 0.102.3290. We have not tested each utility ourselves. Shortcuts can be changed in PowerToys Settings, and defaults change between releases, so confirm them in your version. Install steps are in [how to install PowerToys](/powertoys/how-to-install), and the [PowerToys page](/powertoys) has the current download.

## Start with these five

| Utility | What it does | Default shortcut |
| --- | --- | --- |
| FancyZones | Snap windows into custom layouts | Layout editor: Win + Shift + ` |
| PowerToys Run | Quick launcher for apps, files and calculations | Alt + Space |
| Command Palette | Launch apps, run commands, switch windows | Win + Alt + Space |
| Color Picker | Pick a colour from anywhere on screen | Win + Shift + C |
| Always On Top | Pin the active window above others | Win + Ctrl + T |

## FancyZones layouts

FancyZones lets you define zones on your desktop and snap windows into them. To open the layout editor, use **Win + Shift + `** or the **Open layout editor** button in PowerToys Settings.

The docs describe these ways to snap a window:

- Drag the window and hold **Shift** to show the zones, then drop it in a zone. You can change this behaviour in the settings.
- Use **Win + arrow keys** to snap a window to a zone.
- Hold **Ctrl** while dragging to select several zones, or use **Win + Ctrl + Alt + arrow keys** to expand a window across zones.
- If two windows share a zone, **Win + PgUp / PgDn** cycles between them.

## PowerToys Run and Command Palette

PowerToys Run opens with **Alt + Space**, and the shortcut can be changed in Settings. According to the docs, **Ctrl + Shift + Enter** opens the selected application as administrator. Run also has plugins, and the docs list value generator commands such as `guid`, `sha1 abc` and `base64 abc`.

Command Palette is the newer launcher. The docs say to press **Win + Alt + Space** and start typing, and describe it as customizable and extensible. It must be enabled and running in the background. Microsoft's utility list also describes it as a way to reach frequently used commands, apps and tools. Both launchers appear in the docs, so try each and keep the one you prefer.

## PowerRename with patterns

PowerRename renames many files at once. Select files in File Explorer, right-click and choose **Rename with PowerRename**. It only appears if the utility is enabled. The window has Search for and Replace with fields and a preview pane, and you can undo a rename afterwards.

The docs describe three features worth knowing:

- **Regular expressions.** PowerRename uses the ECMAScript grammar. The Search value is read as a regular expression only when you turn that option on.
- **Counters.** With Enumerate items on, `${}` inserts a counter starting at zero. `${padding=3}` adds leading zeroes, `${start=1}` changes the first number and `${increment=X}` changes the step.
- **Preview first.** Check the Preview pane before you apply the rename.

## Color Picker and screen tools

Color Picker activates with **Win + Shift + C** by default. You can change what that does under Activation Behavior. After activating it, click a colour to copy it to the clipboard in the format you configure, and scroll up to zoom in on the area under your cursor.

Other utilities in Microsoft's list that suit screen work are Screen Ruler (measure pixels), Text Extractor (copy text from the screen using OCR) and ZoomIt (zoom, annotate and record for presentations). We did not verify their default shortcuts.

## Keyboard Manager and the rest

Keyboard Manager remaps keys and creates custom shortcuts. We did not read its docs page in detail, so check Microsoft's page before you change keys that you rely on. The full list also includes Image Resizer, File Locksmith, Workspaces, Peek, Awake and Hosts File Editor.

## Turn off what you don't use

PowerToys has a Settings page where you can turn each utility on or off. The docs state, for example, that PowerToys Run works only if PowerToys is running in the background and Run is enabled. Switching off utilities you will not use keeps the tray app simpler. We did not measure any effect on performance, so we make no claim about it.

## FAQ

### Is PowerToys safe?

It is a Microsoft open-source project under the MIT licence. Download it from the official GitHub releases, Microsoft Store or WinGet, as the [install guide](/powertoys/how-to-install) explains.

### What is the PowerToys Run shortcut?

**Alt + Space** by default, according to Microsoft's docs. You can change it in Settings.

### Does PowerToys slow my PC?

We do not have measurements. Disable utilities you do not use.

### Can I export my settings?

We did not confirm a settings export feature in the pages we read. Check the Settings page of your version.

---

*Toolbit is not affiliated with or endorsed by Microsoft. PowerToys and Windows are trademarks of Microsoft.*
