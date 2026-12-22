---
title: "Superpowers: A Spec, Plan and Test Workflow for AI Coding Agents"
meta_title: "Superpowers: Spec, Plan, TDD Workflow for AI Agents"
description: "Superpowers adds a skills-based workflow to coding agents: brainstorm, plan, isolate, build with TDD, review. See the seven steps and supported agents."
excerpt: "Superpowers is a set of composable skills that make a coding agent ask first, plan in small tasks, write tests first and review before merging."
published_at: 2026-12-22
updated_at: 2026-12-22
tool: superpowers
---

Superpowers is a development methodology for coding agents, delivered as a set of skills plus starting instructions. This overview is compiled from the project README, not tested in an agent. See the [Superpowers page](/superpowers) and [how to install](/superpowers/how-to-install).

## The idea

Instead of writing code immediately, the agent steps back and asks what you are trying to do, shows you a spec in chunks short enough to read, and only plans after you sign off. The README says the skills trigger automatically, so you do not invoke them yourself.

## The seven-step workflow

From the README's "Basic Workflow":

1. **brainstorming:** draws out what you want through questions and plays it back for correction. Larger projects get a written design document.
2. **writing-plans:** breaks approved design into bite-sized tasks, each with exact file paths and verification steps.
3. **using-git-worktrees:** creates an isolated workspace on a new branch and checks for a clean test baseline.
4. **subagent-driven-development or executing-plans:** either a fresh subagent per task with a review after each (most thorough), or inline execution with one review at the end (cheapest).
5. **test-driven-development:** RED-GREEN-REFACTOR. Write a failing test, watch it fail, write minimal code, watch it pass, commit. The README says code written before tests is deleted.
6. **requesting-code-review:** reviews against the plan and reports issues by severity. Critical issues block progress.
7. **finishing-a-development-branch:** verifies tests and offers merge, PR or keep, then cleans up.

The README also lists skills for debugging (systematic-debugging, verification-before-completion), parallel agents, receiving code review, and writing new skills.

## Supported agents

Install steps differ per agent, and the README says to install separately for each one you use. It documents Claude Code, Antigravity, Codex (app and CLI), Cursor, Devin CLI, Factory Droid, Gemini CLI, GitHub Copilot CLI, Grok Build CLI, Kimi Code, OpenCode, Pi, Qwen Code, Hermes Agent and Muse. For Claude Code the README gives:

```bash
/plugin install superpowers@claude-plugins-official
```

## When a session misbehaves

The README says to ask the agent to "figure out what went wrong with superpowers in this session". That invokes the diagnosing-superpowers skill, which reads the transcript and reports with evidence.

## What this guide does not claim

The README says the agent can work autonomously for a couple of hours without deviating from the plan, as a description of typical use. No benchmark or productivity figure is published there, so this guide gives none.

## FAQ

### Is it free?
The README states an MIT license. It also mentions commercial support for enterprises.

### Do I have to call the skills myself?
No. The README says they trigger automatically.

### Does the project accept new skills?
The README says it generally does not accept new-skill contributions.

---

*Toolbit is not affiliated with or endorsed by Superpowers or Prime Radiant.*
