---
title: "How to Install GNM on Linux, macOS and Windows"
description: "Set up Python 3.12, LLVM and FFmpeg, then install Google's GNM 3D human model ecosystem from GitHub with pip."
---

# How to install GNM

GNM installs from source. These steps follow the [README](https://github.com/google/GNM#installation) and the [project site](https://google.github.io/GNM/).

## Before you start

You need Python 3.12 or newer. Create a clean environment with the tool you prefer (conda/mamba, venv or uv), for example:

```bash
mamba create -n gnm python=3.12
mamba activate gnm
```

The prediction suite renders with Mitsuba, which uses a CPU backend that needs LLVM, unless you render on an NVIDIA CUDA GPU. The video examples also need `ffmpeg` on your `PATH`.

## Linux

System LLVM is usually found automatically. On a minimal or headless machine, install LLVM 15 or newer, and FFmpeg:

```bash
sudo apt-get install libllvm18 ffmpeg
```

## macOS

Install LLVM and FFmpeg with Homebrew, then point Dr.Jit at the LLVM library:

```bash
brew install llvm ffmpeg
export DRJIT_LIBLLVM_PATH="$(brew --prefix llvm)/lib/libLLVM.dylib"
```

## Windows

The PyPI wheels do not include `LLVM-C.dll`. Install it, and FFmpeg, from conda-forge:

```powershell
mamba install -n gnm -c conda-forge libllvm-c19 ffmpeg
```

If it is not picked up, set `$env:DRJIT_LIBLLVM_PATH` to the `LLVM-C.dll` inside your environment's `Library\bin` folder.

## Install GNM

With the environment active, clone the repository and install the full ecosystem:

```bash
git clone https://github.com/google/gnm.git
cd gnm
pip install -e ".[all]"
```

To install only one component, follow the README inside `gnm/shape` or `gnm/prediction`. Loading checkpoints from Kaggle also needs `pip install kagglehub`.
