---
title: "Cinetic: Motion Design Skill for AI Coding Agents"
description: "Download Cinetic Studio, a free MIT-licensed skill that lets Claude Code, Codex and other coding agents make launch films and explainers from code."
---

# Cinetic

Cinetic is a free, open-source motion design skill for AI coding agents, made by [Leonxlnx](https://github.com/Leonxlnx). You describe a film in plain words, such as a product launch, a feature demo or a short explainer, and the agent writes the script, animates the artwork, cuts it to music and checks the exported file. You get the video and the code that produced it. This page describes version 3.0.0 (Cinetic Studio). Toolbit is not affiliated with the project; the official source is the [Cinetic GitHub repository](https://github.com/Leonxlnx/cinetic).

## What Cinetic does

- **Directs the whole edit.** Studio gives the agent guidance on what should move first, how lettering holds still through a cut, and how one shot turns into another.
- **Keeps the film editable.** Because the film is code, a change like swapping one colour name for another is a one-line edit followed by a re-render.
- **Checks its own work.** Bundled scripts render contact sheets, measure where the pacing drags and review the delivered file.
- **Includes compositing effects.** The repository lists eight effects with runnable examples, masks and timing.

## Who it is for

Cinetic suits developers and small product teams who already use a coding agent and want short launch or feature videos without opening a timeline editor. It is a skill for the agent, not a standalone app.

## Downloads

The v3.0.0 release on GitHub has `cinetic-studio.zip` and `cinetic-studio.skill`, which contain the same skill folder. You can also install it with `npx skills add` or as a Codex or Claude Code plugin. The [installation guide](/cinetic/how-to-install) covers each route.

## Frequently asked questions

### Is Cinetic free?

Yes. The skill is released under the MIT license. Sound recordings linked from its catalogue have their own terms, so check each one before you publish a film.

### Which agents does it work with?

The README gives install steps for Codex CLI and Claude Code, and the standalone skill can be copied into any agent's skills folder.

### Do I need anything else to render?

The bundled local tools need Python 3.10 or newer and FFmpeg with libx264 and ffprobe. The direction guides also work with your own renderer.
