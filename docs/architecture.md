---
title: Architecture
section: Architecture
order: 10
summary: The components of a SiteFix305 deployment and how data moves between them.
---

## Overview

Each client site runs on its own Linux server. WordPress runs inside a Docker container; backups, schedules and monitoring run on the host around it.

![Architecture diagram](img/architecture.svg)

## Components

| Component | Runs on | Role |
|---|---|---|
| WordPress container | Docker on the Linux host | Serves the website: WordPress, PHP, web server |
| Database | MySQL | Posts, pages, users, settings and plugin data |
| Host backup store | Linux host, outside the container | Dated snapshots of files and database |
| Code archive | Private GitHub repository | Every source-code change, pushed daily or hourly |
| Change monitor | Linux host | Compares production with the GitHub archive and sends alerts |
| Scheduler | Linux cron | Runs backups, code pushes and maintenance jobs |
| TLS | Let's Encrypt | Free, automatically renewed HTTPS certificates |
| Mail | Postfix with OpenDKIM | Sends alerts and site mail with DKIM signatures |

## Data flow

1. Cron triggers a backup. Files and the database are written to the host backup store as a dated snapshot.
2. Source-code changes are committed and pushed to the private GitHub repository.
3. The change monitor compares the live code with the archived version.
4. If something changed without authorization, an email goes to the server admin and the designated security officer.
5. After manual review, unauthorized changes are rolled back from the archive.

!!! note "Separate backup server"
    For extra redundancy, snapshots can also be copied to a separate server.
