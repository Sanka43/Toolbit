---
title: "How to Install PowerToys on Windows"
description: "Install Microsoft PowerToys from GitHub, WinGet or the Microsoft Store, and choose between the per-user and machine-wide installers."
---

# How to install PowerToys

These steps use version 0.102.3290. Download from the [official GitHub releases page](https://github.com/microsoft/PowerToys/releases/latest), the Microsoft Store or WinGet.

## Before you start

You need a Windows PC. Check whether it has an x64 or ARM64 processor in Settings, under System, then About. Microsoft lists system requirements in its [installation docs](https://learn.microsoft.com/windows/powertoys/install).

## Windows

**From GitHub**

1. Open the latest release and expand **Assets**.
2. Download the installer that matches your processor and scope:
   - `PowerToysUserSetup-0.102.3290.0-x64.exe` for x64, current user only (the README's pick for most devices)
   - `PowerToysSetup-0.102.3290.0-x64.exe` for x64, all users
   - `PowerToysUserSetup-0.102.3290.0-arm64.exe` or `PowerToysSetup-0.102.3290.0-arm64.exe` for ARM64
3. Run the installer and follow the prompts.

**With WinGet**

User scope, which is the default:

```powershell
winget install Microsoft.PowerToys -s winget
```

Machine-wide:

```powershell
winget install --scope machine Microsoft.PowerToys -s winget
```

The README says updating through winget keeps your current install scope.

**From the Microsoft Store**

The README also lists a Microsoft Store listing. Search for PowerToys there, or use the link in the [repository README](https://github.com/microsoft/PowerToys#-installation).

## Using PowerToys

Open PowerToys from the Start menu. In its settings window, switch on the utilities you want and set their shortcuts.

## Troubleshooting

- If you are not sure which build you installed, use the same scope when you reinstall or update.
- For bugs, search the [PowerToys issues](https://github.com/microsoft/PowerToys/issues) first.

Back to the [PowerToys overview](/powertoys).
