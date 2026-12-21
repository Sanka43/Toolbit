---
title: "How to Install and Run Heretic"
description: "Install Heretic with pip, run it on a model, and pick a configuration."
---

# How to install Heretic

These steps follow the project's README for version 2.1.0. The package is on PyPI as `heretic-llm`; the source is on the [official GitHub releases page](https://github.com/p-e-w/heretic/releases).

## 1. Prepare Python

Install Python 3.10 or later, then install PyTorch 2.6 or later for your hardware (CUDA, ROCm or CPU) from the PyTorch website.

## 2. Install and run

```sh
pip install -U heretic-llm
heretic Qwen/Qwen3-4B-Instruct-2507
```

Replace the model name with the Hugging Face model you want to process. Heretic first benchmarks your system to choose a batch size.

## 3. Choose a configuration

Heretic reads `config.toml` from the working folder, or the file named in the `HERETIC_CONFIG_FILE` environment variable. Copy one of the configurations from the repository (for example `config.noslop.toml`) to change what it does. Configurations made for Heretic 1.x do not work with 2.x.

## 4. Save the result

When processing ends, you can save the model, upload it to Hugging Face, chat with it, or run benchmarks on it.
