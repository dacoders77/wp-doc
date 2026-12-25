---
title: "Case study: HOA in Miramar"
section: Case studies
order: 60
summary: A condominium association's website taken over by malware, and how it was recovered.
---

## Situation

A condominium association in Miramar, Florida asked us to restore its website. The site had been down for weeks, leaving residents, owners and business partners without information and the association out of step with Florida's requirements to publish official documents online.

## What we found

| Finding | Detail |
|---|---|
| Takeover | Admins could not log in; attackers controlled the site completely |
| Malicious payload | Code on the home page deployed spyware to visitors' devices |
| Infected backup | The hosting company's only backup contained 45 instances of malware |
| Infection date | The oldest malware file dated back about nine months before discovery |
| Open entry point | At least one path to recreate malware files was still open (closed during the audit) |
| Outdated software | PHP 7.4; a page-builder theme from 2020, four years out of date |
| Missing files | Theme files were corrupted or missing in both the live site and the backup |
| Hosting | Shared hosting with no SSH access; content uploaded over FTP |
| Credentials | The only record was an outdated printed page |
| Support | The original developer had gone out of business; no documentation existed |

## Why standard recovery failed

The hosting backup was taken after the infection began, so restoring it would have restored the malware. Attempts to reverse-engineer the infection to extract clean content were not successful.

## What we did

1. Ran a full security audit and closed the open entry point.
2. Rebuilt the site on WordPress in a Docker container on a server we control over SSH.
3. Set up automated backups on the host, outside the container, with long retention.
4. Connected the source code to a private GitHub repository with change monitoring.
5. Delivered a hard copy on USB and manuals for every role.
6. Scheduled quarterly manual reviews.

## Outcome

The association can now be back online the same day if it is ever attacked again, with clean restore points going back months, not just the last infected copy.
