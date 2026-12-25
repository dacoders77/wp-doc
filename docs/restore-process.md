---
title: Restore process
section: Recovery
order: 20
summary: What happens from the moment a problem is reported until the site is back online.
---

## Restore from a SiteFix Care backup

1. **Report.** The client calls (305) 789-6565 or submits the form. One phone call starts the process.
2. **Pick the restore point.** We identify the last snapshot taken before the problem began. With up to six months of history, this can be weeks back if the infection was hidden.
3. **Restore.** The site's files and database are replaced with the clean snapshot.
4. **Verify.** We check that the site loads, the admin works, and the problem is gone.
5. **Report back.** The client is told what happened and what was restored.

Target: the site is back online **the same day**.

## Emergency recovery (no SiteFix backup)

For sites that were hacked before they were protected, recovery works from whatever survived:

1. **Security assessment.** WordPress core, file structure, uploaded files and the database.
2. **Vulnerability assessment.** Finding how the attacker got in.
3. **Malware scan.** The whole site is scanned for malicious code.
4. **Removal of all threats and malware.**
5. **Updates.** WordPress core, themes and plugins are updated where possible. Where that is not possible, content is extracted and migrated to a new, clean installation.

!!! warning "To confirm"
    A guaranteed restore time in hours, if you want to publish one.
