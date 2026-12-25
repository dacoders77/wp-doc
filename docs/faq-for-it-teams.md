---
title: FAQ for IT teams
section: Reference
order: 91
summary: Short answers to the questions IT departments ask first.
---

## Does this replace our security tools?

No. SiteFix305 does not promise to stop every attack. It guarantees a fast way back when one succeeds. Keep your firewall and patching; we cover recovery.

## What are the RPO and RTO?

RPO is at most one day with daily backups, or about an hour with hourly backups. RTO target is the same day.

## How far back can you restore?

Up to six months or longer.

## Can malware in the site corrupt the backups?

No. The site runs in a Docker container and backups are stored on the host, outside it. See [Docker isolation](/docs/docker-isolation/).

## Who gets alerted on unauthorized changes?

The server admin and the client's designated security officer, by email. See [Change monitoring](/docs/change-monitoring/).

## What happens if we change providers?

You keep everything: the hard copy, the GitHub history and the manuals. See [Manuals and handover](/docs/manuals-and-handover/).

## What does it cost?

SiteFix Care is $70 per website per month. Emergency recovery starts from $950 per website, one time.
