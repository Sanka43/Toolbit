---
title: "ImageMagick Cheat Sheet: Batch Convert, Resize and Compress Images"
meta_title: "ImageMagick Cheat Sheet: Batch Convert and Resize"
description: "Copy-paste ImageMagick 7 commands to batch convert, resize, compress, watermark and combine images on Windows, macOS and Linux, tested on 7.1.2-37."
excerpt: "A recipe sheet for ImageMagick 7: convert formats, resize and crop, process a whole folder, compress, add a watermark and build a PDF. The commands were run on Windows."
published_at: 2026-12-22
updated_at: 2026-12-22
tool: imagemagick
---

In ImageMagick 7, every task starts with the `magick` command: `magick input.png output.jpg`. For a whole folder, loop over the files in your shell, or use `magick mogrify` with `-path` so the originals stay untouched. The commands below cover the common jobs.

We ran these on **Windows with ImageMagick 7.1.2-37 (Q16 x64, portable build)** on 22 December 2026, using generated test images. We did not run them on macOS or Linux, though the `magick` syntax is the same. If you have not installed it yet, see [how to install ImageMagick](/imagemagick/how-to-install). The [ImageMagick page](/imagemagick) has the current download.

## magick vs convert

ImageMagick 7 uses a single `magick` command. When we ran the old form, the program printed: `Use "magick" instead of the deprecated command "magick convert".` Use `magick` for new scripts. The portable Windows build also ships `mogrify.exe` and other tools, but calling them as `magick mogrify` keeps everything under one command.

## Convert formats

```sh
magick input.png output.jpg
magick input.png output.webp
magick input.png -quality 80 output.webp
```

ImageMagick picks the output format from the file extension. All three ran without errors in our test.

HEIC photos: the `magick -list format` output of our build listed HEIC as read-only (`r--`), so reading a `.heic` file and writing a `.jpg` should work. We did not have a HEIC file to test, and builds differ, so run `magick -list format` on yours.

## Resize and crop

```sh
magick input.png -resize 800x output.jpg          # width 800, keep proportions
magick input.png -resize 800x600! output.png      # force exact size, may stretch
magick input.png -resize "1000x1000>" output.png  # only shrink larger images
magick input.png -resize 50% output.png           # half size
magick input.png -thumbnail 200x200 thumb.png     # small preview
magick input.png -crop 400x300+100+100 +repage out.png   # 400x300 box from x=100,y=100
magick input.png -gravity center -crop 800x800+0+0 +repage square.png
```

In our run, a 1600x1200 image resized to `800x` came out 800x600, and `-resize 50%` gave 800x600 too. The `>` form left images already smaller than the limit unchanged. Use quotes around `>` in shells, because it can mean output redirection.

`+repage` clears the leftover canvas offset after a crop.

## Batch a whole folder

**Bash (macOS, Linux, Git Bash):**

```bash
mkdir -p out
for f in *.png; do magick "$f" -resize 500x -quality 85 "out/${f%.png}.jpg"; done
```

**PowerShell:**

```powershell
New-Item -ItemType Directory -Force out | Out-Null
Get-ChildItem *.png | ForEach-Object { magick $_.FullName -resize 600x -quality 85 "out\$($_.BaseName).jpg" }
```

**mogrify, one command:**

```sh
magick mogrify -path out -format jpg -quality 85 -resize 400x *.png
```

Both loops worked in our test. A warning about `mogrify`: without `-path` and `-format` it overwrites the original files. Always point `-path` at a separate folder, and test on copies first.

## Compress and strip metadata

```sh
magick input.png -quality 80 -strip output.jpg
```

`-quality` sets the JPEG or WebP quality, and `-strip` removes embedded profiles and metadata such as camera information. Lower quality makes smaller files and visibly more compression, so compare results. In our test the output was a normal JPEG file. We did not measure savings on real photos.

## Add a watermark

Text:

```sh
magick input.png -gravity southeast -fill white -pointsize 36 -annotate +20+20 "Your name" out.png
```

Logo with a transparent background:

```sh
magick input.png logo.png -gravity southeast -geometry +20+20 -composite out.png
```

Both worked in our test. Text rendering needs a font available on your system, so a missing font can cause an error or a fallback.

## Combine images into a PDF

```sh
magick page1.jpg page2.jpg combined.pdf
```

This wrote a two-page PDF in our test. Reading PDFs back into images needs extra software (Ghostscript), which we did not test.

## Common errors

- **Command not found.** The folder with `magick` is not on your PATH.
- **Wrong format or missing delegate.** Check `magick -list format` for the format you need and whether it is readable or writable.
- **Overwritten files.** Caused by `mogrify` without `-path`. Keep backups.
- **Paths with spaces.** Wrap them in quotes.

## FAQ

### What is the difference between magick and convert?

`magick` is the ImageMagick 7 command. `magick convert` still runs, but prints a deprecation notice telling you to use `magick`.

### How do I convert HEIC to JPG?

`magick photo.heic photo.jpg`, if your build supports reading HEIC. Check with `magick -list format`.

### Does ImageMagick lose quality?

Saving to JPEG or lossy WebP recompresses the image, so some detail is lost. PNG is lossless.

### Is it safe on untrusted images?

Image libraries have had security problems in the past. ImageMagick has a security policy mechanism, described on its website. Keep the program updated and do not process files from unknown sources on a server without reading that page.

---

*Toolbit is not affiliated with or endorsed by ImageMagick Studio LLC.*
