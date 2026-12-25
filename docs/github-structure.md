---
title: "14. GitHub application structure"
section: Developer manual
order: 170
summary: GitHub as a backup file server; backup tags.
---

Files are uploaded to github: source code, DB dumps, user upload files  
Github is used a storage file server  
Security is high, no viruses. Almost impossible to get in or execute malicious code

![Backup tags](img/backup-tags.svg)

In terms of total destruction / loss of the web server the backup can be restored manually (Nuclear strike scenario). In this case the workflow will be similar to installation from scratch but the first step will be to restore the backup

## 14.1 Github view

![Backups stored as GitHub releases](img/shots/github-releases.png)
*Github view*

## 14.2 Backup tags

Tags allow to separate backups made from different setups of the application: development, staging and production. Based on the option selected during the deployment or manually specified in .env file, different tags will be attached to the backup.  
![Restore dialog: choose a backup by tag](img/shots/restore-dialog.png)
*Backup restore dialog*

You can see that there are the following tags available: sd0, sd1, sd2, sw0, sd3, sd4, sd5

sd - staging daily  
sw - staging weekly

A typical setup may have 3 instances: development, staging and production. All 3 instances can operate backups independently (can be created at any time). Scenario when there are more than instances of each kind - is not supported. The backups may overwrite each other.
