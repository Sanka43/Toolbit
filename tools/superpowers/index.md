---
title: "Superpowers: Skills and Workflow for AI Coding Agents"
description: "Superpowers is a free, open-source set of skills that gives coding agents like Claude Code, Codex and Cursor a plan-first, test-driven way of working."
---

# Superpowers

Superpowers is a software development method for AI coding agents, packaged as a set of skills plus a few starting instructions that make the agent use them. It is published by [obra on GitHub](https://github.com/obra/superpowers). This page describes version 7.1.0.

## How it works

1. **Brainstorm.** When you start building something, the agent asks what you are really trying to do instead of jumping into code.
2. **Spec.** It shows the design back to you in short chunks you can read and approve.
3. **Plan.** It writes an implementation plan detailed enough for someone with no project context to follow, built on red/green test-driven development, YAGNI and DRY.
4. **Build.** When you say go, subagents work through each task while their work is inspected and reviewed.

The skills trigger on their own, so you do not need to call them.

## Supported agents

The project provides install steps for Claude Code, Codex (app and CLI), Cursor, Gemini CLI, GitHub Copilot CLI, Antigravity, Devin CLI, Factory Droid, Grok Build CLI, Kimi Code, OpenCode, Qwen Code and others. See [how to install Superpowers](/superpowers/how-to-install).

## Price and licence

Superpowers is free and open source under the MIT licence. It installs as a plugin or extension, so there is no separate file to download.
