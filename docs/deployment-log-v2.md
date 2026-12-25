---
title: "16. Old deployment log v2"
section: Appendix
order: 210
summary: Deployment notes on a VPS.
---

Deploy from scratch on VPS server  
Clone the repository  
Use a token to git clone. Passwords are not supported. Use token in the place of tocken

source start

```text
# [Required and used if] your repo is a private one - to auth GitHub CLI to download db dump file(s) listed in MYSQL_DUMP from
# repo 'latest'-release assets on github in case if such file(s) does not exists in data/ directory so far at the init-step of
# wp-mysql container, as db dump file(s) are not stored directly in repository, so they're not there after you cloned the repo
GH_TOKEN=
```

Enter your github token

```text
# [Optional] Domain name(s) for which to obtain Let's Encrypt SSL certificate during wp-apache-container start. You should
# specify domain name here only after you make sure that current WordPress instance is really available via that domain
# name over HTTP, and if yes - you can specify domain name here to make this instance available over HTTPS as well
# If you prefer not to specify domain name right now - it's ok to postpone that but keep in mind you'll have to re-create
# wp-apache-container then via 'docker-compose up -d wp-apache' command for changes in .env file to take effect LETS_ENCRYPT_DOMAIN=
```

Specify domain to obtain SSH certificate  
Used: http://miramar.codefarm.pro/ will this form work or with no https?

```text
# [Optional] Domain name(s) for which to generate DKIM-keys and prepare info about DNS-records required to be set for
# each of those domains to make sure outgoing emails have valid signatures and are not recognized as spam by Gmail and
# other services. Also, this is useful in case when you want to setup WordPress instance to be available on a subdomain,
# but you still want outgoing emails to be sent from email address at main domain rather than that subdomain.
# If kept empty - value from LETS_ENCRYPT_DOMAIN is used by default
EMAIL_SENDER_DOMAIN=
```

Specify email sender domain  
I used: http://miramar.codefarm.pro/ will this form work or with no https?  
Do i need to have address like bor@miramar.codefarm.pro?  
How to set up these addresses?

```text
# [Required] [enum=production,staging,development] Type of the current WordPress installation, which can be 'production',
# 'staging' or 'development'. Currently, this is used to isolate the backups that are periodically created and uploaded
# into your github repo by all instances you have up and running, so that the backups automatically created by your
# production instance will NOT be overwritten by the backups coming from you local development and/or staging instance(s), if any
#
# WARNING: Do NOT choose 'production' here if you already have production instance somewhere up and running, as otherwise
# the backups coming from that already existing instance - will be overwritten by the instance you're now going to install
APP_ENV=production

» Use the up and down arrow keys to navigate and press Enter to select.
  (•) production
  ( ) staging
  ( ) development
```

Select backup strategy  
Usually Production

```text
ERROR: The Compose file './docker-compose.yml' is invalid because:
services.wp-wrapper.depends_on contains unsupported option: 'restart'
Error response from daemon: No such container: ppp-wp-wrapper-1
Waiting for DKIM-keys to be prepared..Error response from daemon: No such container: ppp-wp-wrapper-1
.Error response from daemon: No such container: ppp-wp-wrapper-1
```

Got error  
Canceled

Make sure no other stacks or containers running

$ source start

```text
root@24doc:/home/ppp# docker-compose -v
docker-compose version 1.29.2, build unknown
```

Current version is 2.31

Updated docker-compose

$ source start

```text
service "wp-mysql" has no container to start
```

```bash
$ docker-compose up --build
```

![Stack build output](img/shots/health-output.png)

Health output. Containers running  
But some features are down  
Ppp add here an error code which you can search and see bad errors. The output is too long on the screen, can see shit

Restore

In order to restore a backup, run the restore file. Docker stack must be up and running.

```bash
$ source restore
```

Select available backups

![Restore dialog: choose a backup by tag](img/shots/restore-dialog.png)

Backup

$ source backup

Will create a backup in the current state including the source code, database content and user uploaded files. All assets will be stored at the github.

![A backup release on GitHub with its assets](img/shots/github-release-detail.png)
You can browse created backup files on the github under Releases section. Apart from manual backup procedure execution, backups are created automatically on the daily basis unless other specified WHERE?

Cleanup

$ source cleanup

Will delete the project completely including all the containers, volume and networks. This strategy should be performed in case you are looking to start and deploy the project from scratch.
