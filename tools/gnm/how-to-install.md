---
title: "How to Install Google GNM with pip (Linux, macOS, Windows)"
description: "Step-by-step guide to installing Google GNM in Python 3.12+: set up LLVM and FFmpeg, pip install from GitHub, run a first test and fix common errors."
---

# How to install Google GNM

Google GNM installs from source with `pip`; there is no installer or PyPI release to download. These steps follow the official [README](https://github.com/google/GNM#installation), the package guides inside the repository and the [project site](https://google.github.io/GNM/).

## Requirements

- **Python 3.12 or newer** (tested with 3.12 and 3.13).
- **Git**, to clone the repository.
- **LLVM** for the default CPU renderer. GNM Prediction renders meshes and avatars with Mitsuba, which runs on Dr.Jit's LLVM CPU backend unless you choose an NVIDIA CUDA GPU.
- **FFmpeg** on your `PATH` for the video examples.
- **kagglehub** (optional), only if you load checkpoints from Kaggle.

## Step 1: Create a Python environment

Use a clean environment made with mamba/conda, venv or uv. With mamba:

```bash
mamba create -n gnm python=3.12
mamba activate gnm
```

## Step 2: Install LLVM and FFmpeg

### Linux

System LLVM is usually found automatically. On a minimal or headless machine, install LLVM 15 or newer and FFmpeg:

```bash
sudo apt-get install libllvm18 ffmpeg
```

### macOS

Install both with Homebrew, then tell Dr.Jit where LLVM is:

```bash
brew install llvm ffmpeg
export DRJIT_LIBLLVM_PATH="$(brew --prefix llvm)/lib/libLLVM.dylib"
```

### Windows

The PyPI `drjit` and `mitsuba` wheels do not include `LLVM-C.dll`. Install it, and FFmpeg, from conda-forge. Note the package name is `libllvm-c19`, not `libllvm19`:

```powershell
mamba install -n gnm -c conda-forge libllvm-c19 ffmpeg
```

## Step 3: Install GNM with pip

With the environment active, clone the repository and install the full ecosystem:

```bash
git clone https://github.com/google/gnm.git
cd gnm
pip install -e ".[all]"
```

### Install only what you need

The package has optional extras, so you can keep the install smaller:

| Command | Installs |
|---|---|
| `pip install -e .` | GNM Shape core (NumPy and TensorFlow) |
| `pip install -e ".[jax]"` | Shape with JAX support |
| `pip install -e ".[pytorch]"` | Shape with PyTorch support |
| `pip install -e ".[mitsuba]"` | Shape with Mitsuba rendering |
| `pip install -e ".[shape-all]"` | All Shape backends and Mitsuba |
| `pip install -e ".[predict-all]"` | GNM Head Prediction, with JAX and Mitsuba |
| `pip install -e ".[all]"` | The whole ecosystem |

## Step 4: Check that it works

Load the GNM Head model in Python and export its average mesh. The first run downloads the model weights and caches them in `~/.cache/gnm/models/`. `trimesh` is used here only to save the mesh; install it with `pip install trimesh` if it is missing.

```python
from gnm.shape import gnm_numpy
import trimesh

gnm_head = gnm_numpy.GNM.from_remote(
    version=gnm_numpy.GNMMajorVersion.V4,
    variant=gnm_numpy.GNMVariant.HEAD,
)
mesh = trimesh.Trimesh(
    vertices=gnm_head.template_vertex_positions,
    faces=gnm_head.triangles,
    process=False,
)
mesh.export("template_head.obj")
```

If `template_head.obj` appears, GNM is installed. For more, open the demo notebooks in `gnm/shape/demos/` or the GNM Prediction Colab notebook linked from the repository.

## Troubleshooting

### Rendering fails with an LLVM error

Dr.Jit cannot find LLVM. On macOS, check that `DRJIT_LIBLLVM_PATH` points to Homebrew's `libLLVM.dylib`. On Windows, set it to the DLL inside your environment:

```powershell
$env:DRJIT_LIBLLVM_PATH = "<env_path>\Library\bin\LLVM-C.dll"
```

On Windows you can also install LLVM with `winget install -e --id LLVM.LLVM` and set the path to `C:\Program Files\LLVM\bin\LLVM-C.dll`. On a headless Linux container, install `libllvm18` (any LLVM 15 or newer).

### I have an NVIDIA GPU and don't want LLVM

Render on the GPU instead by passing `device=RenderDevice.GPU` to the visualizers.

### Video examples fail

The video examples read and write video through `mediapy`, which needs `ffmpeg` on your `PATH`. Install it with your package manager (see step 2) and open a new terminal.

### pip refuses to install

Check your Python version with `python --version`. GNM needs 3.12 or newer.

### Loading from Kaggle fails

Checkpoints loaded with `GNMRemoteSource.KAGGLE` need an extra package: `pip install kagglehub`.

### Model downloads take up too much space

Prediction checkpoints are large (the `vit_large` models are well over 1 GB each). They are cached in `~/.cache/gnm/prediction/`; change the location with `GNM_PREDICTION_CACHE_DIR` or `GNM_CACHE_DIR`. For a lighter landmark model, use the `edge_xxs` preset.
