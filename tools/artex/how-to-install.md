---
title: "How to Install ARTEX with Docker"
description: "Set up ARTEX with Docker Compose, sign in with the setup token, and connect an AI model."
---

# How to install ARTEX

These steps follow the project's own guide for version 0.7.2. Get the code only from the [official GitHub repository](https://github.com/BaaRai/ARTEX). The full guide, with fixes for common errors, is in [INSTALL.md](https://github.com/BaaRai/ARTEX/blob/main/INSTALL.md).

## Before you start

You need Git and Docker with Docker Compose. An API key for an AI model is optional at this point; you can add it later or use a local Ollama model.

## Install with Docker

```bash
git clone https://github.com/BaaRai/ARTEX.git
cd ARTEX
cp .env.example .env
docker compose build artex artex-runner
docker compose --profile build-only build artex-worker artex-egress-proxy
docker compose up -d
```

Before the build, edit `.env` and set `POSTGRES_PASSWORD` and `ARTEX_RUNNER_TOKEN`.

On Docker Desktop for Windows or macOS, start it with the Desktop overlay instead of the last command:

```bash
docker compose -f docker-compose.yml -f docker-compose.desktop.yml up -d
```

## First sign-in

1. Open `http://localhost:8787`.
2. The setup page asks for a one-time token. Print it with `docker compose logs artex | grep "Setup token"`.
3. In **System → LLM**, add the model you want to use.

## Release archives

The release page also has prebuilt `.zip` archives for Windows, macOS and Linux, plus a `SHA256SUMS` file to check them against.
