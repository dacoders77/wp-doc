---
title: Change monitoring
section: Backups
order: 23
summary: How unauthorized code changes are detected, reviewed and rolled back.
---

## Code archive

All source-code changes are pushed to a private GitHub repository on a daily schedule, or hourly if needed. The repository holds a full history of every version.

## Monitoring loop

A custom monitoring application continuously compares the production code with the archived version on GitHub.

![Monitoring loop](img/monitoring.svg)

1. **Compare.** Production is checked against the archive.
2. **Alert.** On any unauthorized change, an email goes to the server admin and the designated cybersecurity officer.
3. **Review.** A person confirms whether the change was authorized.
4. **Roll back.** Unauthorized changes are reverted to the previous version and security is reinforced.

## Why a human reviews every alert

Automation finds differences; it cannot tell a planned update from an attack. Manual review keeps false alarms from causing rollbacks and makes sure real attacks are never ignored.
