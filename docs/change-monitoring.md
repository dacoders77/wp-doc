---
title: Change monitoring
section: How backups work
order: 12
summary: How unauthorized changes to a live site are detected and rolled back.
---

## How it works

Every day the live site is compared with the last clean snapshot. If something changed that nobody authorized, the team is alerted, reviews the change, and rolls it back.

## What happens on an alert

1. The monitor flags the difference between the live site and the clean copy.
2. A team member reviews it to separate legitimate edits from malicious ones.
3. Malicious or unauthorized changes are rolled back from the clean snapshot.
4. The client is told what changed and what was done.

!!! warning "To confirm"
    How the client approves legitimate changes (for example a planned site update) so they are not flagged.
