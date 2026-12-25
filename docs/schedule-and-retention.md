---
title: Schedule and retention
section: Backups
order: 21
summary: How often snapshots run and why they are kept for months.
---

## Schedule

| Setting | Value |
|---|---|
| Default frequency | Daily |
| Optional frequency | Hourly |
| Data at risk with daily backups | At most one day of changes |
| Scheduler | Linux cron |

## Retention

Backups are kept in a historical sequence going back **up to six months or longer**.

![Retention timeline](img/retention.svg)

Long retention is the key safeguard. Malware often hides for weeks or months before anyone notices. In the [Miramar case](/docs/case-study-miramar-hoa/), the hosting company's backup contained 45 instances of malware, planted months earlier. A backup that only goes back a few days would have been useless. With six months of history we can restore a version from before the infection started.
