---
title: "How to Install Cinetic Studio in Claude Code, Codex and Other Agents"
description: "Install the Cinetic Studio motion design skill with npx, as a Codex or Claude Code plugin, or from the release ZIP."
---

# How to install Cinetic

These steps follow the [official repository](https://github.com/Leonxlnx/cinetic) for version 3.0.0. Pick one method; you do not need all of them.

## Standalone skill

Run this in your terminal:

```sh
npx skills add Leonxlnx/cinetic --skill cinetic-studio
```

Or download `cinetic-studio.zip` from the [v3.0.0 release](https://github.com/Leonxlnx/cinetic/releases/tag/v3.0.0), unzip it and copy the `cinetic-studio` folder into your agent's skills directory. Keep the folder name and its contents as they are.

## Claude Code

Run these one at a time inside Claude Code:

```text
/plugin marketplace add Leonxlnx/cinetic
/plugin install cinetic@cinetic
```

## Codex CLI

Run these in your terminal:

```sh
codex plugin marketplace add Leonxlnx/cinetic
codex plugin add cinetic@cinetic
```

The plugins include Studio and the older Cinetic 2 Remotion kit. For new films, ask the agent to use Cinetic Studio.

## Local rendering tools

The bundled tools need Python 3.10+ and FFmpeg (with libx264 and ffprobe) on your `PATH`. Inside your film project's Python environment, install the optional packages:

```sh
python -m pip install numpy scipy skia-python uharfbuzz opencv-python-headless
```

Then give your agent a brief, for example: "Use $cinetic-studio to make a 20-second feature film for our app, with music and editable source."
