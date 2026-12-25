---
title: Architecture
section: Getting started
order: 2
summary: The components of the service and how data moves between them.
---

## Components

| Component | What it does |
|---|---|
| Backup container | A Docker-based job that collects the site's files and database on schedule. |
| Backup repository | A private GitHub repository that stores every backup as a dated snapshot. |
| Change monitor | Compares the live site with the last clean copy every day and flags unauthorized changes. |
| Operations team | People who review alerts, run restores, and do the quarterly manual review. |

## Data flow

1. On schedule, the backup container reads the site's database and files.
2. The snapshot is written to the private backup repository, separate from the live server.
3. Each snapshot becomes a restore point. Older snapshots stay available for up to six months.
4. The change monitor compares the live site with the latest clean snapshot and raises an alert on any unexpected change.

## Why backups live apart from the site

An infected site often infects backups stored next to it, including backups kept by the hosting company. Storing snapshots in a separate private repository means a compromise of the web server does not reach the restore points.

!!! warning "To confirm"
    Where the backup container runs (on the client server, or on SiteFix305 infrastructure pulling over a secure connection).
