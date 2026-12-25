---
title: "8.3 Linux server"
section: Features, services and backlog
order: 42
summary: Manual SSH deployment, scheduling and automation.
---

GoDaddy will serve as the hosting provider, but WordPress will be deployed manually through SSH rather than the traditional shared hosting setup. This independent deployment of WordPress as standalone software provides key advantages in flexibility, control, and cybersecurity.

Manual Deployment Benefits: By setting up WordPress via SSH, we gain direct control over the server environment, enhancing security by avoiding shared hosting limitations. This configuration allows server admins to manage cybersecurity settings, handle custom security applications, and control source code changes without interference from shared hosting restrictions.

Linux Scheduling and Automation: Backup processes, code repository updates, and other maintenance tasks will be scheduled and managed through standard Linux cron jobs. This approach offers greater control and reliability than GoDaddy's default hosting options, enabling more frequent and customizable backups, efficient scheduling, and heightened control over essential functions.
