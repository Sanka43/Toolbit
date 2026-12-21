---
title: "How to Install Superpowers in Claude Code, Codex, Cursor and Gemini CLI"
description: "Install the Superpowers skills plugin in your AI coding agent with one command."
---

# How to install Superpowers

Superpowers installs separately in each coding agent you use. These are the commands from the [official repository](https://github.com/obra/superpowers) for version 7.1.0.

## Claude Code

```bash
/plugin install superpowers@claude-plugins-official
```

## Codex app and Codex CLI

In the Codex app, open **Plugins** in the sidebar and add **Superpowers** from the Coding section. In Codex CLI, run `/plugins`, search for `superpowers` and choose **Install Plugin**.

## Cursor

In Cursor Agent chat:

```text
/add-plugin superpowers
```

## Gemini CLI

```bash
gemini extensions install https://github.com/obra/superpowers
```

Update later with `gemini extensions update superpowers`.

## GitHub Copilot CLI

```bash
copilot plugin marketplace add obra/superpowers-marketplace
copilot plugin install superpowers@superpowers-marketplace
```

## Other agents

The repository README lists steps for Antigravity, Devin CLI, Factory Droid, Grok Build CLI, Kimi Code, OpenCode, Qwen Code and more.

## Check it works

Start a new session and ask the agent to help you build something. It should start by asking questions about what you want rather than writing code straight away.
