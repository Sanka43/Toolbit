---
title: "ARTEX: How a Self-Hosted AI Pentest Platform Uses Planner, Workers and Evidence"
meta_title: "ARTEX AI Pentest Platform: Planner, Workers, Evidence"
description: "ARTEX is a self-hosted, LLM-driven pentest platform. See its planner and worker loop, evidence capture, approval gates and budgets, and the legal basics."
excerpt: "A planner splits a goal into intents, workers run real tools, and findings stay tied to captured requests. Here is how it works and how its safety controls are described."
published_at: 2026-12-22
updated_at: 2026-12-22
tool: artex
---

**Only test systems you own or have written permission to test.** Unauthorized testing is illegal in most places, and an autonomous tool makes that risk larger, not smaller.

ARTEX is a self-hosted, LLM-driven penetration testing platform. This overview is compiled from the project README, not tested, and nothing here was run against any target. See the [ARTEX page](/artex) and [how to install](/artex/how-to-install).

## The model: planner, workers, two graphs

Per the README, a planner splits a goal into intents and workers execute them with real tools. Results are written to two linked graphs: a shared asset graph (what exists) and a per-task exploration graph (what was tried and why). The loop continues until the goal is proven. The README notes most planner wake-ups dispatch zero intents, which signals the work is done.

For multi-step attack chains the planner keeps a todolist per task and dispatches the next step only when its prerequisites are satisfied by facts. Workers can search each other's execution traces while staying confined to the intent they claimed.

## Evidence

- A recording MITM proxy traces Bash and HTTP tool calls, so a finding can carry the request and response behind it.
- A browser extension captures traffic from authenticated sessions. The README says bodies are truncated at 256 KiB, binary bodies are skipped, and everything stays in your local traffic store.
- An optional shared browser (off by default) lets you watch and take over for CAPTCHAs or 2FA.

## Safety controls the README describes

- **Interception gate:** tool calls can require human approval, with rules by string, regex or argv prefix.
- **Scope and target gate:** assets outside declared scope are not explored, and the gate can refuse unapproved targets.
- **Turbo mode:** a per-task switch, off by default, that auto-accepts approval requests. The README says it does not widen scope on its own, and deny rules still refuse.
- **Budgets:** environment variables cap tokens and turns per task and per worker run.

Review these settings before any run. The README describes the controls, but this guide cannot confirm how they behave in your setup.

## Setup in short

It is a Go binary with an embedded UI and PostgreSQL, run through Docker Compose. It works with an Anthropic or OpenAI-compatible endpoint, or a local Ollama. The README's quick start builds the images, runs `docker compose up -d`, and opens `http://localhost:8787`, where a one-time setup token from the logs is requested. It warns that the worker and egress-proxy images must be built separately or the first task fails, and that Docker Desktop on Windows or macOS needs an extra overlay file. Follow the README's INSTALL guide for the exact commands.

## FAQ

### Is it a chatbot around a scanner?
The README says no: it describes a closed loop of planning, dispatch, tool execution and write-back.

### Can I run it on a target I do not own?
Not legally without permission. Keep a written scope and authorization.

### Does it need a cloud API?
No. The README lists a local Ollama as an option.

---

*Toolbit is not affiliated with or endorsed by ARTEX.*
