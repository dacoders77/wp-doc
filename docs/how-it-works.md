---
title: "6. The way application works"
section: Deployment and usage
order: 80
summary: Container roles, GitHub storage and WordPress updates.
---

One container (wp-apache) runs wordpress itself. Another container (wp-mysql) runs DB.  
3rd container (wp-wrapper) runs auto backups hosted at github. Github gives an extra layer of security due to the fact that github itself is inaccessible for malware and malicious software. Github repository located at the Indi-engine private account. Contact administrator for access credentials at [admin@indi-engine.com](mailto:admin@indi-engine.com)

![Backup flow](img/backup-flow.svg)

![Wp update flow](img/wp-update-flow.svg)

## 6.1 Wordpress updates & plugins

Currently, this feature is disabled, meaning you cannot update WordPress or install plugins. This is because the WordPress application runs under the www-data user, which lacks the necessary permissions to perform updates. This restriction is intentionally implemented to enhance security and prevent unauthorized modifications.

How to Update WordPress and Manage Plugins:

Although direct updates are not possible under the default configuration, you can still update WordPress or uninstall plugins by following these steps:

1. Login as root – Gain elevated permissions to make system-wide changes.  
2. Perform the update or installation – Install the necessary updates or plugins manually.  
3. Commit the changes – Save the modifications to ensure they persist.  
4. Push to the repository – Store the updated state in version control for consistency.  
5. Restore the backup – Deploy the latest backup to reflect the updates in the environment.

By following this process, you can maintain security while ensuring your WordPress instance remains up to date.
