---
title: Schedule and retention
section: How backups work
order: 11
summary: How often snapshots run and how long they are kept.
---

## Schedule

| Setting | Value |
|---|---|
| Default frequency | Daily |
| Optional frequency | Hourly, on request |
| Maximum data loss with daily backups | Up to one day of changes |

## Retention

Snapshots are kept for **up to six months**.

Long retention matters because malware often stays hidden for weeks or months. A backup that only goes back a few days can be infected too. Six months of history lets us restore a version from before the infection started, not just yesterday's copy.

## Quarterly manual review

Every three months a person checks each site: pending updates, backup health, and a test that restores actually work. Automation alone does not replace a human check.
