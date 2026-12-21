---
title: "Heretic: Change LLM Behaviour Without Training"
description: "Heretic is a free, open-source Python tool that modifies local language models without retraining. The repository is archived; version 2.1.0 is the last release."
---

# Heretic

> **Archived project.** The Heretic repository was archived by its owner on GitHub, so it is read-only and no longer receives updates. Version 2.1.0 is still available.

Heretic changes how a language model behaves instead of only running it. It does not retrain the model. It compares example prompts, scores the results and steers the model towards the goal you choose. It is published by [p-e-w on GitHub](https://github.com/p-e-w/heretic). This page describes version 2.1.0.

## What it can change

The default configuration reduces refusals. Other configurations that ship with it:

- Reduce slop (stock, repetitive phrasing).
- Reduce humour.
- Reduce sycophancy.
- Change emotional tone.
- Shorten responses.

You can also write your own scorer plugin to aim at something else.

## What you need

- Python 3.10 or later with PyTorch 2.6 or later.
- A graphics card with enough memory for the model. Optional 4-bit quantisation lowers that to about what a quantised copy of the model needs.

The project says a 4-billion-parameter model takes about 30 to 40 minutes on an RTX 3090 with the default settings.

See [how to install Heretic](/heretic/how-to-install).

## Use it responsibly

A model with fewer refusals will answer requests it would normally decline. You are responsible for how you use and share the models you make, and for following the licence of the original model.

## Price and licence

Heretic is free and open source under the AGPL-3.0 licence.
