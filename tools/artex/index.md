---
title: "ARTEX: Self-Hosted AI Penetration Testing Platform"
description: "ARTEX is a free, self-hosted, open-source platform that uses AI agents to run penetration tests and keeps the evidence behind every finding."
---

# ARTEX

ARTEX is a self-hosted penetration testing platform driven by large language models. You give it a goal and a target you are allowed to test. A planner splits the goal into smaller tasks, workers run them with real security tools, and the results are written back so the test keeps moving. It is published by [BaaRai on GitHub](https://github.com/BaaRai/ARTEX) as a community continuation of the original project. This page describes version 0.7.2.

> **Test only what you are authorised to test.** Running ARTEX against systems you do not own or have written permission to test may be illegal.

## What it does

- **Explores instead of chatting.** Goal, task, tool run and write-back form a loop that keeps going until the goal is proven or a budget runs out.
- **Two linked graphs.** An asset graph records what exists on the target. A per-task graph records what was tried, what it produced and why.
- **Findings with evidence.** A recording proxy and a browser extension capture real traffic, so each finding links to the exact request and response.
- **Brakes on autonomy.** Human approvals, command allow rules, scope and deny gates, token and turn budgets, and a noise limit on the target.
- **Your choice of model.** Use an Anthropic or OpenAI-compatible endpoint, or a local model through Ollama.

## Platforms

| Platform | Release file |
| --- | --- |
| Windows x64 | `artex-0.7.2-windows-amd64.zip` |
| macOS (Apple silicon and Intel) | `artex-0.7.2-darwin-arm64.zip`, `artex-0.7.2-darwin-amd64.zip` |
| Linux (x64 and ARM64) | `artex-0.7.2-linux-amd64.zip`, `artex-0.7.2-linux-arm64.zip` |

The project recommends the Docker setup, which also needs PostgreSQL. See [how to install ARTEX](/artex/how-to-install).

## Price and licence

ARTEX is free and open source under the AGPL-3.0 licence. You supply your own AI model key or run a local model.
