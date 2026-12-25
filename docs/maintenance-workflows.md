---
title: "9. Maintenance workflows"
section: Developer manual
order: 120
summary: Manual backup and restore, including from inside a container.
---

## 9.1 Create backup manually

In spite of backups are created automatically, you can create them manually

## 9.2 Restore backup

Backups are restored manually always, there is no automatic feature for this particular action.

## 9.3 Backup restore using a container

This scenario is for testing / development environments. The reason to execute maintenance scripts from the container is the lack of executable options on windows. In case of the host OS is linux the same procedure can be performed without logging into the container.

1. Start stack  
2. Login to wp-wrapper  
3. Navigate to var/www/html (this is the mount folder for the whole folder of the project)  
4. Execute $ source restore

![List of backups loaded from GitHub](img/shots/backup-list.png)
*Backup list*

The list of backups from github

![Backup downloaded and restored](img/shots/restore-success.png)
*Successful backup restore*

After downloading the database dump and the assets zip file from github, they are being restored. No need to restart the stack, all backups are rolled up in the fly.
