---
title: "Heretic: Training-Free Refusal Removal for Local LLMs (Archived Project)"
meta_title: "Heretic LLM Tool: What It Does and Its Status"
description: "Heretic modifies local language models without training, using ablation and an optimizer. Usage, scorers, hardware notes, and the archived status."
excerpt: "Heretic steers a model's behavior with contrasting prompts and scorers instead of training. Note that the repository is archived."
published_at: 2026-12-22
updated_at: 2026-12-22
tool: heretic
---

Heretic is a command-line tool that modifies a language model's behavior without training. The repository is **archived** (a banner on the README points to issue 601 for details), so expect no further updates. This overview is compiled from the README, not tested. See the [Heretic page](/heretic) and [how to install](/heretic/how-to-install).

## What it does

Heretic uses mathematical techniques to steer a model based on contrasting example prompts and scorers. By default it suppresses refusals. Other configuration files in the repository target slop, humor, sycophancy, emotional alignment and response length.

Modifying a model changes its safety behavior. Check the model's license and your local rules, and do not deploy a modified model where refusals are a safety control.

## Basic usage

The README asks for Python 3.10+ and PyTorch 2.6+ for your hardware:

```sh
pip install -U heretic-llm
heretic Qwen/Qwen3-4B-Instruct-2507
```

Replace the model name with your own. Settings load from `config.toml` in the working directory, or from the path in `HERETIC_CONFIG_FILE`. Configuration files for 1.x are not compatible with 2.x; see the migration guide in the repository.

When processing ends you can save the model, upload it to Hugging Face, chat with it, run standard benchmarks, or combine those.

## Hardware

The README gives one data point: on an RTX 3090 with the default config, processing Qwen3-4B-Instruct-2507 takes about 30 to 40 minutes. A 4-bit quantization option (`quantization` set to `bnb_4bit`) reduces VRAM at a slight accuracy cost. Other models and GPUs will differ.

## How it works

An Optuna TPE optimizer searches for parameters that minimize or maximize scores from scorer plugins. By default the scores are refusal rate and KL divergence from the original model. Modifiers include Arbitrary-Rank Ablation (the default) and directional ablation ("abliteration"). You can add your own scorers without editing the package.

## Claims left out

The README cites third-party comparisons that favor Heretic. This guide does not repeat those rankings, since they are the project's own selection and not verified here.

## FAQ

### Do I need to understand model internals?
The README says no for basic use.

### Is it still maintained?
The repository is archived, so assume no new releases.

---

*Toolbit is not affiliated with or endorsed by Heretic or any model provider.*
