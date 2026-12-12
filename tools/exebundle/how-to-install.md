---
title: "How to Install and Use ExeBundle on Windows"
description: "Get ExeBundle from GitHub or a package manager and bundle your first Windows program into a single executable."
---

# How to install ExeBundle

These steps use version 0.94. Download only from the [official GitHub releases page](https://github.com/fmuecke/ExeBundle/releases/latest).

## Before you start

You need a Windows PC. ExeBundle is a command-line program, so you run it from a terminal such as PowerShell or Command Prompt. It has no runtime dependencies according to the project.

## Windows

There are three ways to install it.

**Direct download**

1. Download `ExeBundle.exe` from the releases page. The README says the file can be verified with its `.sha256` checksum.
2. Put it in a folder you can reach from the terminal.

A zip build, `ExeBundle-0.94-x64.zip`, is also published.

**Package managers**

```powershell
winget install fmuecke.ExeBundle
```

```powershell
scoop bucket add fmuecke https://github.com/fmuecke/scoop-bucket
scoop install exebundle
```

```powershell
choco install exebundle
```

## Bundle your first program

To bundle a Windows executable into one file:

```text
ExeBundle.exe -e MyApp.exe -o MyApp-Bundled.exe -a
```

To bundle a PowerShell script:

```text
ExeBundle.exe -e script.ps1 -o script-bundled.exe --cmdline "powershell -ExecutionPolicy Bypass -File {exe}" --files script.ps1
```

The result is one executable with no external files. The [CLI reference](https://github.com/fmuecke/ExeBundle/blob/main/CLI-REFERENCE.md) in the repository lists every option.

## Troubleshooting

- Commercial use needs a separate licence. Check the repository's licence files if you are not sure your use is non-commercial.
- Interfaces may change between releases. Breaking changes are listed in the repository's changelog.
- For bugs, open an issue on the [ExeBundle GitHub page](https://github.com/fmuecke/ExeBundle/issues).

Back to the [ExeBundle overview](/exebundle).
