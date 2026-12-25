---
title: "8.5 Backup management"
section: Features, services and backlog
order: 44
summary: Automated backups, Docker isolation and retention.
---

![Container and host separation](img/isolation.svg)

A comprehensive backup system will be implemented to safeguard all content and data, providing the flexibility to restore the website from a previous version if needed.

Automated and Secure Backups: Backups will be scheduled to run automatically at regular intervals. These backups can be stored on a separate server if additional security and redundancy are required. The website will operate within a Docker container on a Linux host, with backups stored securely on the host system. This separation of backup data from the web environment protects the backups from potential malware or other threats affecting the live website.

Enhanced Backup Security via Docker: Running the website in a Docker container adds a layer of security, as backups stored on the host system remain isolated from the website environment itself. Even if a virus or malware gains access to the website, the backups will remain secure and unaffected by the container’s contents.

![Retention timeline](img/retention.svg)

Historical Backup Retention: Backups will be retained in a historical sequence, allowing us to go back to any point in time up to six months or longer. This historical retention ensures we can restore an uncorrupted version even if a compromised version was backed up—a valuable safeguard that would have prevented the issues currently faced.

By retaining multiple versions over time, we ensure the ability to restore the site to a previous state without risk of reintroducing corrupted data.
