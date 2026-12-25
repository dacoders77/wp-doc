---
title: SiteFix305 documentation
section: Getting started
order: 1
summary: How the SiteFix305 backup and recovery service works, written for IT teams evaluating it.
---

## What SiteFix305 is

SiteFix305 is a fully managed backup and disaster-recovery service for WordPress sites. It does not try to prevent every attack. It makes recovery fast and predictable: when a site is hacked, broken or deleted, the last clean version is restored the same day.

The service is fully managed. The site owner installs nothing and configures nothing; our team sets up the backup system, runs it, and performs every restore.

## How it works, in one picture

```text
  ┌──────────────────────┐   daily (hourly optional)   ┌───────────────────────────┐
  │  Client WordPress    │ ──────────────────────────▶ │  Private backup repository │
  │  files + database    │                             │  (kept apart from the site)│
  └──────────┬───────────┘                             └─────────────┬─────────────┘
             │  daily comparison with the clean copy                 │
             ▼                                                       │ restore point
  ┌──────────────────────┐   unauthorized change found               │ (up to 6 months back)
  │  Change monitoring   │ ──────────────▶ alert ─▶ review ─▶ roll back ◀┘
  └──────────────────────┘
```

## Where to go next

| If you want to know… | Read |
|---|---|
| Which components run where | [Architecture](/docs/architecture/) |
| Exactly what is captured | [What gets backed up](/docs/what-gets-backed-up/) |
| How often, and how far back | [Schedule and retention](/docs/schedule-and-retention/) |
| What happens during a restore | [Restore process](/docs/restore-process/) |
| How we access your server | [Access and security](/docs/access-and-security/) |
