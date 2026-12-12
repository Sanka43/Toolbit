---
title: "ExeBundle: Bundle a Windows App Into One EXE File"
description: "Download ExeBundle, a free-for-non-commercial Windows tool that packs an application, its DLLs and scripts into a single self-contained .exe."
---

# ExeBundle

ExeBundle is a Windows application bundler. It packs a program, along with the DLLs, scripts and other files it needs, into one `.exe` that runs without an installer. It is developed by [Florian Mücke](https://github.com/fmuecke/ExeBundle). This page describes version 0.94. Toolbit is not affiliated with or endorsed by the ExeBundle project. The official source is the [ExeBundle GitHub repository](https://github.com/fmuecke/ExeBundle).

## What ExeBundle does

- **Makes one executable.** You name a main program and any extra files, and ExeBundle writes a single `.exe` that contains all of them.
- **Bundles more than programs.** According to the README, it can include DLL dependencies, command-line tools, PowerShell, batch and Python scripts, configuration files and resources such as images.
- **Unpacks at run time.** When the bundle starts, it extracts its files to a cache, subfolder or temp folder, checks their integrity, launches the main program, and cleans up unless caching is on.
- **Changes nothing on the system.** The project says it does no global installation and changes no system state unless your own application does.

ExeBundle is not an installer framework and does not replace MSI, MSIX or setup wizards.

## Who it is for

It suits people who want to hand a colleague or customer one file to run: internal tools, portable utilities, diagnostic helpers and scripts. The README lists locked-down environments and CI/CD delivery as typical uses.

## Licence

ExeBundle is free for non-commercial use, including private use, education, open-source projects, non-profit organisations, and evaluation. Commercial use needs a separate licence. The core source code is developed in a separate private repository, so ExeBundle is not open source in the usual sense. Read the licence files in the repository before using it at work.

## Downloads and platforms

The official builds for version 0.94 are on GitHub releases.

| Platform | Files |
| --- | --- |
| Windows | `ExeBundle.exe`, `ExeBundle-0.94-x64.zip` |

ExeBundle runs on Windows only. The README says it has no runtime dependencies and needs no kernel drivers. The [installation guide](/exebundle/how-to-install) shows how to get and use it.

## Frequently asked questions

### Is ExeBundle free?

For non-commercial use, yes. The README lists private use, education, open-source projects, non-profit organisations and evaluation as free. Commercial use requires a separate licence.

### Does it need an installer?

No. `ExeBundle.exe` is a single file you can run directly. The project also publishes it through Winget, Scoop and Chocolatey.

### Does it work on macOS or Linux?

No. It is a Windows application bundler and the released files are for Windows.

### Can it bundle scripts?

Yes. The README gives an example that bundles a PowerShell script with a command line that starts it. The project's CLI reference has a script bundling guide for batch and other scripts.
