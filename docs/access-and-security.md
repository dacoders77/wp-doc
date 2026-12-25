---
title: Access and security
section: Security
order: 30
summary: What access the service needs and how it is protected.
---

## Principles

- Backups are stored **apart from the live site**, so a compromised server does not reach the restore points.
- The backup repository is **private**.
- Every restore is performed by the SiteFix305 team, not by automated self-service.

## Access we need

!!! warning "To confirm"
    How we connect to the client's server (SSH, SFTP, a hosting control panel, or a plugin), what permissions the account needs, and whether the client can revoke it at any time.

## Encryption

!!! warning "To confirm"
    Whether snapshots are encrypted at rest and in transit, and with what method.

## What we never do

!!! warning "To confirm"
    Your policy on client data: for example, never copying customer records outside the backup repository, and deleting backups when a contract ends.
