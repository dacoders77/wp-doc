---
title: Technology stack
section: Architecture
order: 11
summary: The open-source software a SiteFix305 deployment is built on.
---

## Stack

| Technology | Purpose |
|---|---|
| [Debian Linux](https://www.debian.org/) | Server operating system, chosen for stability and security |
| [Docker](https://www.docker.com/) | Runs WordPress in an isolated container, separate from backups |
| [Apache](https://httpd.apache.org/) | Web server |
| [PHP](https://www.php.net/) | Runs WordPress |
| [MySQL](https://www.mysql.com/) | Database |
| [Composer](https://getcomposer.org/) | Manages PHP dependencies |
| [GitHub](https://github.com/) | Private repository for source-code history |
| [Let's Encrypt](https://letsencrypt.org/) | Free, automated TLS certificates |
| [Postfix](https://www.postfix.org/) | Mail transfer agent for alerts and site mail |
| [OpenDKIM](http://www.opendkim.org/) | Signs outgoing mail with DKIM to prevent spoofing |
| Cron | Schedules backups, code pushes and maintenance |

## Why open source

Every component is free, widely used and well documented. A future provider can take over the stack without licenses or proprietary tools, which is part of the [continuity promise](/docs/manuals-and-handover/).
