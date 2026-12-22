---
title: "Google GNM: Open-Source 3D Human Head and Body Models for Python"
description: "Google GNM is a free, Apache-2.0 family of 3D parametric human models (GNM Head, GNM Body preview) plus a prediction suite that fits 3D heads from photos and video in Python."
---

# Google GNM

**Google GNM** (Generative aNthropometric Model, said like "genome") is an open-source ecosystem of 3D parametric human models published by Google on [GitHub](https://github.com/google/GNM). It gives you a statistical model of the human head and body that you control with numbers (identity, expression and pose), and a perception stack that estimates those numbers from ordinary images and video. Everything is a Python library released under Apache 2.0.

Toolbit is not affiliated with Google. The official sources are the [GNM repository](https://github.com/google/GNM) and the [GNM project site](https://google.github.io/GNM/).

## What is GNM?

GNM belongs to the family of **3D morphable models (3DMMs)**: statistical models learned from a large set of 3D scans that can generate many different human shapes from a compact set of parameters. Models like this are used in computer vision, computer graphics and generative AI to represent human geometry. The GNM project describes its goal as being the most accurate and complete 3D parametric human model, and it ships both the models and the tools that fit them to real footage.

The current open-source release has two packages:

- **GNM Shape**, which contains **GNM Head** and a preview of **GNM Body**.
- **GNM Head Prediction**, an inference and fitting suite for monocular images and video.

## GNM Head: the 3D face and head model

GNM Head models the outer facial skin together with the eyeballs, teeth and gums, and an articulated tongue, all in one mesh. According to its model guide, a single 17,821-vertex topology is driven by:

- **253 identity components** for the shape of a specific face,
- **383 localized expression components** for animation,
- **a 4-joint rig** (neck, head, left eye, right eye) for pose.

It also includes a **semantic sampler**: you can ask for an expression such as "happy" or "surprise", or sample identities by attributes, instead of tuning raw coefficients. Texture coordinates use the standard UDIM layout. Google published a [technical report on GNM Head](https://arxiv.org/abs/2607.23687) on arXiv.

## GNM Body (preview)

GNM Body is one linear model for the full body, head, face and hands. It keeps skeletal identity and soft-tissue identity separate and uses an articulated swing-twist rig. GNM Head and GNM Body share the same API and the same facial expression space. The project labels the body model a preview and says a unified holistic human model is still to come.

## GNM Head Prediction: 3D heads from photos and video

The prediction suite turns unconstrained RGB images and single-camera video into GNM Head meshes. It runs in four stages:

1. **GNM Landmarks Regressor (GLR)** predicts 729 dense 2D facial and mouth landmarks with uncertainty, in a large `vit_large` preset or a lightweight `edge_xxs` preset.
2. **GNM Mesh Regressor (GMR)** gives a first estimate of identity, expression and pose.
3. **Fitter**, built on JAX, refines that estimate against the landmarks and can solve for one shared identity across several photos or a whole video.
4. **OpenXR Mapper** converts expressions into 68 standard OpenXR blendshapes that can drive XR runtimes, game engines and 3D rigs.

Checkpoints download on first use and are cached under `~/.cache/gnm/`. The repository also links a Colab notebook for trying the prediction demo in the browser.

## Use cases

- **Avatars and XR:** drive an OpenXR character from a webcam or phone video.
- **Face reconstruction:** fit a 3D head to one photo, several photos or a video.
- **Animation:** generate and blend expressions for 3D characters.
- **Synthetic data and research:** sample varied identities and expressions for computer vision and graphics experiments.

## Requirements

- Python 3.12 or newer (the README says it is tested with 3.12 and 3.13).
- LLVM for the default CPU renderer (Mitsuba via Dr.Jit), unless you render on an NVIDIA CUDA GPU.
- `ffmpeg` on your `PATH` for the video examples.
- Works on Linux, macOS and Windows; the project runs CI on all three.

GNM is a developer library with no desktop app or installer. The [GNM install guide](/gnm/how-to-install) covers each operating system step by step.

## Data and privacy

The project states that every GNM model and every perception model was built only from consented or synthetic data. It also states that predicted parameters describe general geometry and expression, are not uniquely identifying, and are meant for reconstruction, fitting and animation, not for recognising people.

## Alternatives

Other well-known parametric human models include **FLAME** (a head model) and **SMPL / SMPL-X** (body models, SMPL-X with hands and face), both from the Max Planck Institute for Intelligent Systems. They are widely used in research but come under their own licences, so check the terms before commercial use. GNM's main differences are its Apache 2.0 license, the eyes, teeth and tongue in the head model, and the bundled prediction stack.

## Downloads

You install Google GNM from source with `pip`. The repository has no versioned software release. Its GitHub releases page only holds supporting files, such as website media and demo OpenXR avatars in glTF format.

## Frequently asked questions

### Is Google GNM free for commercial use?

Yes. The models and code are released under the Apache 2.0 license, which the project says suits both non-commercial and commercial applications.

### How do I install GNM with pip?

Clone `https://github.com/google/gnm.git`, enter the folder and run `pip install -e ".[all]"` inside a Python 3.12+ environment. The [install guide](/gnm/how-to-install) covers the LLVM and FFmpeg prerequisites for each OS.

### Which Python version does GNM need?

Python 3.12 or newer. The README says it is tested with Python 3.12 and 3.13.

### What is the difference between GNM Head and GNM Body?

GNM Head is a detailed model of the head and face, including eyes, teeth and tongue. GNM Body is a preview model of the full body, head and hands. They share the same API and expression space.

### Can GNM make a 3D face from a single photo?

Yes. GNM Head Prediction estimates a 3D GNM Head mesh from an image or a monocular video, and it can map the expression to OpenXR blendshapes.

### Do I need a GPU to use GNM?

No. By default the renderer runs on the CPU through LLVM. You can render on an NVIDIA CUDA GPU instead with `device=RenderDevice.GPU`.
