---
title: What gets backed up
section: How backups work
order: 10
summary: Every part of a WordPress site that a snapshot captures.
---

## Included in every snapshot

| Item | Location in a standard install |
|---|---|
| Database | All WordPress tables: posts, pages, users, settings, plugin data |
| Uploads | `wp-content/uploads/` (images, PDFs, documents) |
| Plugins | `wp-content/plugins/` |
| Themes | `wp-content/themes/` |
| Content and configuration | The rest of `wp-content/` and the site's configuration |

A snapshot contains everything needed to bring the site back as it was at that moment: pages, posts, images, plugins, themes and the database.

## Hard copy archive

SiteFix Care clients also receive a complete copy of the website and its documents on a USB drive delivered to their office, so a future provider can take over without starting from zero.

!!! warning "To confirm"
    Any files or tables excluded from snapshots (for example cache folders or log tables).
