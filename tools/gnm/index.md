---
title: "GNM: Google's Open-Source 3D Parametric Human Models"
description: "GNM is Google's Apache-2.0 ecosystem of 3D human head and body models plus a perception stack that predicts 3D heads from images and video."
---

# GNM

GNM (Generative aNthropometric Model, pronounced like "genome") is an open-source ecosystem of 3D parametric human models from [Google](https://github.com/google/GNM). It gives researchers and developers a statistical model of human shape that can be controlled with parameters, plus tools that estimate those parameters from real images. Toolbit is not affiliated with Google; the official source is the [GNM GitHub repository](https://github.com/google/GNM) and the official site is [google.github.io/GNM](https://google.github.io/GNM/).

## What GNM includes

- **GNM Head.** A high-detail model of the human head and face. Identity, expression and pose are controlled separately, and the model includes eyeballs, teeth and tongue. A [technical report](https://arxiv.org/abs/2607.23687) describes it.
- **GNM Body (preview).** One model for the full body, head and hands, with skeletal and soft-tissue identity kept apart. It shares the head model's API and expression space.
- **GNM Head Prediction.** An inference and fitting suite that converts photos and single-camera video into 3D GNM Head meshes, and can drive OpenXR avatars.
- **Several frameworks.** The shape library supports NumPy, JAX, PyTorch and TensorFlow.

## Who it is for

GNM is aimed at computer vision, graphics and generative AI work: avatar creation, face and body reconstruction, animation and research. It is a Python library, not a desktop app, so you need to be comfortable with Python environments.

## Data and privacy

The project states that all models were built from consented or synthetic data only, and that predicted parameters describe general geometry and expression, not a person's identity.

## Downloads

GNM is installed from source with `pip`; the repository has no versioned software release. Its GitHub releases page holds supporting files, such as demo OpenXR avatars in glTF format. The [installation guide](/gnm/how-to-install) has the steps.

## Frequently asked questions

### Is GNM free for commercial use?

Yes. It is released under the Apache 2.0 license, which allows both non-commercial and commercial use.

### Which Python version does it need?

Python 3.12 or newer. The README says it is tested with 3.12 and 3.13.
