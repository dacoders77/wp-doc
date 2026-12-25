---
title: Docker isolation
section: Backups
order: 22
summary: Why malware in the website cannot reach the backups.
---

## The design

The website runs inside a Docker container on a Linux host. Backups are stored on the host system, outside the container.

![Container and host separation](img/isolation.svg)

## Why it matters

If malware gets into WordPress, it lives inside the container. The backup store is not part of the container, so the infection cannot modify or delete the restore points.

This is exactly what failed in the [Miramar case](/docs/case-study-miramar-hoa/): the only backup sat with the infected site and contained the same malware.

## What this protects against

| Threat | Protected? |
|---|---|
| Malware injected through a vulnerable plugin | Yes: backups live outside the container |
| Attacker with WordPress admin access | Yes: WordPress admins have no host access |
| Accidental deletion of content | Yes: restore from a snapshot |
| Total loss of the server | Covered by the off-server [hard copy](/docs/hard-copy-archive/) and GitHub archive |
