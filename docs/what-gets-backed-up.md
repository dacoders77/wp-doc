---
title: What gets backed up
section: Backups
order: 20
summary: Every part of a WordPress site that a snapshot captures.
---

## Snapshot contents

| Item | Location |
|---|---|
| Database | All WordPress tables: posts, pages, users, settings, plugin data |
| Uploads | `wp-content/uploads/` (images, PDFs, documents) |
| Plugins | `wp-content/plugins/` |
| Themes | `wp-content/themes/` |
| Core and configuration | WordPress core files and site configuration |

A snapshot holds everything needed to bring the site back exactly as it was at that moment.

## Where snapshots are stored

- **Host backup store:** on the Linux host, outside the website container. See [Docker isolation](/docs/docker-isolation/).
- **GitHub:** source code is also pushed to a private repository. See [Change monitoring](/docs/change-monitoring/).
- **Optional separate server:** for clients who need more redundancy.
- **Hard copy:** a full copy on USB, delivered to the client. See [Hard copy archive](/docs/hard-copy-archive/).

!!! warning "To confirm"
    Any files or tables excluded from snapshots, such as caches or logs.
