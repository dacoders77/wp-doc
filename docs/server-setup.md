---
title: Server setup
section: Architecture
order: 12
summary: Why WordPress is deployed over SSH on a dedicated server instead of shared hosting.
---

## Manual deployment over SSH

WordPress is installed manually over SSH as standalone software, not through a shared-hosting control panel. The hosting provider supplies the server; we control everything on it.

## Why not shared hosting

| Shared hosting | SiteFix305 server |
|---|---|
| Often no SSH access | Full SSH access |
| Uploads over outdated FTP | Deployment over SSH and Git |
| Backups on the provider's schedule | Backups on our schedule, as often as needed |
| Provider-managed security | Custom security tooling we control |
| No control over source-code changes | Every change tracked in Git |

## Scheduling

Backups, code-repository pushes and maintenance tasks run as standard Linux cron jobs. This allows more frequent and customizable backups than typical hosting defaults.

## Example cron layout

```text
# m  h  dom mon dow  task
  0  3   *   *   *   snapshot files + database to the host backup store
 15  3   *   *   *   commit and push source changes to GitHub
 30  3   *   *   *   compare production with the GitHub archive, email on change
```

!!! note "Example only"
    Exact times and commands vary per site. Hourly schedules are available on request.
