---
title: "How to Package a Windows App or Script as a Single Portable EXE with ExeBundle"
meta_title: "Package a Windows App as One Portable EXE"
description: "ExeBundle packs an app, DLLs or a script into one .exe with no installer. Commands, how it unpacks at runtime, and the license limits for commercial use."
excerpt: "Two commands cover most uses: bundle an executable, or bundle a PowerShell script. Here is what happens at runtime and what the license allows."
published_at: 2026-12-22
updated_at: 2026-12-22
tool: exebundle
---

ExeBundle packages an application and its files into one self-contained Windows `.exe`. This guide is compiled from its README, not tested on a machine. Downloads are on the [ExeBundle page](/exebundle) and [how to install](/exebundle/how-to-install).

## Install it

From the README: download `ExeBundle.exe` (a `.sha256` is provided for verification), or use a package manager:

```powershell
winget install fmuecke.ExeBundle
scoop bucket add fmuecke https://github.com/fmuecke/scoop-bucket
scoop install exebundle
choco install exebundle
```

## Bundle an executable

```text
ExeBundle.exe -e MyApp.exe -o MyApp-Bundled.exe -a
```

## Bundle a PowerShell script

```text
ExeBundle.exe -e script.ps1 -o script-bundled.exe --cmdline "powershell -ExecutionPolicy Bypass -File {exe}" --files script.ps1
```

The README notes the `build` command is optional because it is the default. For batch and other scripts, it points to the Script Bundling Guide in CLI-REFERENCE.md.

## What happens at runtime

Per the README: files are extracted locally (cache, subdirectory or temp), integrity is verified, the main executable launches, and files are cleaned up unless cached. No global installation is performed and no system state changes unless your app does so. It runs in user mode, with no kernel drivers.

You can bundle executables and DLLs, command-line tools, scripts (PowerShell, batch, Python), configuration files and assets.

## What it is not

The README says it is not an installer framework and not a replacement for MSI or MSIX. It targets portable tools and utilities, not system-wide deployment.

## License

Free for non-commercial use: private use, education, open source, non-profit, and evaluation. Commercial use needs a separate license. Read LICENSE-FAQ.md in the repository before using it at work. The core source is developed in a private repository, and the README says interfaces may change between releases.

## FAQ

### Does the user need to install anything?
The README says no. The result is one file with no installer.

### Can I ship a script without Python or PowerShell setup?
The README lists distributing scripts as standalone executables as a use case. Check the CLI reference for how the interpreter is provided.

---

*Toolbit is not affiliated with or endorsed by ExeBundle.*
