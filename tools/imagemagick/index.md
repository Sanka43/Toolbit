---
title: "ImageMagick: Free Command-Line Image Converter and Editor"
description: "Download ImageMagick, a free open-source software suite for converting, resizing and editing images from the command line on Windows, macOS and Linux."
---

# ImageMagick

ImageMagick is a free, open-source software suite for creating, editing, composing and converting bitmap images. It supports a wide range of file formats and is used from the command line or through programming APIs. It is developed by the [ImageMagick project](https://github.com/ImageMagick/ImageMagick). This page describes version 7.1.2-37. Toolbit is not affiliated with or endorsed by the ImageMagick project. The official source is the [ImageMagick GitHub repository](https://github.com/ImageMagick/ImageMagick), and the official site is [imagemagick.org](https://imagemagick.org).

## What ImageMagick does

- **Converts and edits images.** Change formats, resize, crop, composite one image over another, and add borders.
- **Scripts and batches.** The README stresses scripting and automation, for running the same steps over many files.
- **Handles colour.** It supports colour management with profiles.
- **Includes advanced tools,** such as connected component labelling, Canny edge detection, Fourier transforms and complex text layout.
- **Has APIs.** It is written in C and can be built into software.

It has no main window. You use it by typing commands.

## Who it is for

ImageMagick suits developers, web publishers and anyone who processes many images and wants repeatable commands.

## Security note

The README advises creating a security policy that fits your local environment before use, and checking it with the project's validation tool. This matters most if you process images from untrusted sources. See [imagemagick.org/security-policy](https://imagemagick.org/security-policy/).

## Downloads and platforms

The official builds for version 7.1.2-37 on GitHub are portable builds.

| Platform | Files |
| --- | --- |
| Windows (x64) | `ImageMagick-7.1.2-37-portable-Q16-x64.7z` |
| macOS (Apple Silicon) | `...-macos-arm64.tar.xz` |
| Linux (x64) | `...-linux-x64.tar.xz` |

HDRI variants of the builds are also published. See the [installation guide](/imagemagick/how-to-install), and the [official download page](https://imagemagick.org/script/download.php) for installers and other options.

## Frequently asked questions

### Is ImageMagick free?

Yes. The project describes it as free and open source.

### What is the difference between Q16 and HDRI?

Q16 is the 16-bit-per-channel build. HDRI builds use high dynamic range. The project's site explains the trade-offs; check it before choosing.

### Does it have a graphical interface?

Not as the main way to use it. It is a command-line suite and library.

### Is there an older version?

Yes, the README mentions a legacy version 6, kept separately.
