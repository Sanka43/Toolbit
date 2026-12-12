---
title: "How to Install ImageMagick on Windows, macOS and Linux"
description: "Download the portable ImageMagick build for Windows, macOS or Linux, run the magick command and convert your first image."
---

# How to install ImageMagick

These steps use version 7.1.2-37. Download from the [official GitHub releases page](https://github.com/ImageMagick/ImageMagick/releases/latest) or the [official site](https://imagemagick.org/script/download.php).

## Before you start

ImageMagick is used from a terminal. The GitHub release files are portable builds, so there is no installer: you extract them and run the program from the folder. The official site lists other install methods and installers.

## Windows

1. Download `ImageMagick-7.1.2-37-portable-Q16-x64.7z`. A tool that opens `.7z` files, such as 7-Zip, is needed.
2. Extract it to a folder, for example `C:\Tools\ImageMagick`.
3. Add that folder to your PATH, or run `magick.exe` from inside it.
4. Open a new terminal and run:

```powershell
magick -version
```

## macOS

1. Download the `macos-arm64.tar.xz` build. It is for Apple Silicon.
2. Extract it:

```bash
tar -xf ImageMagick-7.1.2-37-*-macos-arm64.tar.xz
```

3. Run the `magick` program from the extracted folder.

## Linux

1. Download the `linux-x64.tar.xz` build.
2. Extract it and run `magick`:

```bash
tar -xf ImageMagick-7.1.2-37-*-linux-x64.tar.xz
```

## Convert an image

```bash
magick input.png output.jpg
```

To resize while converting:

```bash
magick input.png -resize 800x output.jpg
```

## Troubleshooting

- If a command is not found, check the folder is on your PATH.
- Q16 and HDRI builds exist for each platform. If unsure, use the Q16 build.
- Set up a [security policy](https://imagemagick.org/security-policy/) before processing untrusted images.
- Ask for help on the [ImageMagick discussions or issues pages](https://github.com/ImageMagick/ImageMagick/issues).

Back to the [ImageMagick overview](/imagemagick).
