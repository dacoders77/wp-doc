---
title: Introduction
section: Prologue
order: 1
summary: How SiteFix305 keeps WordPress sites recoverable. Written for IT teams, developers and auditors.
---

## What SiteFix305 is

SiteFix305 is a managed backup, monitoring and disaster-recovery service for WordPress. It is built on one assumption: **any website can be breached.** Firewalls and updates lower the risk but do not remove it, so the service is designed around a fast, verified way back to a clean copy.

The service is fully managed. Clients install nothing. Our team deploys the stack, runs the backups, watches for unauthorized changes and performs every restore.

![SiteFix305 architecture](img/architecture.svg)

## What the service covers

| Area | What we provide |
|---|---|
| Hosting setup | WordPress deployed in a Docker container on a Linux server over SSH, not on shared hosting |
| Backups | Automated snapshots, daily by default and hourly on request, stored outside the website container |
| Code archive | Every source-code change pushed to a private GitHub repository |
| Monitoring | Daily comparison of production code with the archive; email alerts on unauthorized changes |
| Retention | Restore points going back up to six months or longer |
| Recovery | Same-day restore by our team |
| Continuity | Hard copy of source code, content and documents on USB, plus manuals for every role |

## How to read these docs

- New here? Start with [How it works](/docs/how-it-works/) and [Architecture](/docs/architecture/).
- Evaluating risk? Read [Docker isolation](/docs/docker-isolation/), [Change monitoring](/docs/change-monitoring/) and [Access levels](/docs/access-levels/).
- Want proof? See the [Miramar HOA case study](/docs/case-study-miramar-hoa/).
