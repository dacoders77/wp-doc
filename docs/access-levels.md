---
title: Access levels
section: Security
order: 40
summary: Who can change what, from content to the server itself.
---

![Access tiers](img/access-tiers.svg)

## Tiers

| Role | Can | Cannot |
|---|---|---|
| Content user | Update text, upload photos and publish documents | Change configuration, plugins, site structure or create pages |
| WordPress admin | Install plugins, create pages, customize the site | Touch the server, Docker, backups or cron |
| Server admin (root) | Manage Linux, Docker, backups, monitoring and source code | n/a: SiteFix305 team only |

## Why tiers matter

Most WordPress incidents start with an account that has more access than it needs. Content users cannot break the structure by accident, and even a compromised WordPress admin account cannot reach the server or the backups.
