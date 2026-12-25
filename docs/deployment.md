---
title: "4. Deployment"
section: Deployment and usage
order: 60
summary: Fresh install, migration, hard copy restore and disaster recovery.
---

There are a number of scenarios used for project deployment and backup restore. All backups. Including the source code, database files, word press files and other assets are stored exclusively on github. In this case the github is used not as the code storage but also as a file server. This is a convenient and highly secured way to store backups. Github is a non-executable environment similar to email, online photo gallery, drop-box, etc. where files can be uploaded but nothing can be executed.

![Deployment scenarios](img/deployment-scenarios.svg)

Base repository is where all the blue-print source code is stored. Then a child repository is forked from the base (initial deployment) and the client instance is being created. After that all the client files will be stored in the child repository. Base and client repositories are private and can not be accessed without special permissions. Users can create special zip archives that contain all the files of the project (docker, database, wordpress, bash scripts, etc)

## 4.1 Initial deployment (fresh copy)

Fresh project VPS deployment scenario. This work-flow is used for fresh copies, when a project is created for the first time and there is no need to create or restore backups yet.

Request base repository access

Make a fork - child repository. We called it: miramar-bor

Create a work dir. We created: home/bor

Clone child repository:

```bash
git clone https://github.com/dacoders77/miramar-bor.git .
```

Obtain token: Github -> Developer Settings -> Personal access tokens -> Tokens (classic)  
Use the obtained token as password

Will get an error otherwise:

```text
Username for 'https://github.com':
Password for:
remote: Support for password authentication was removed on August 13, 2021.
remote: Please see https://docs.github.com/get-started/getting-started-with-git/about-remote-repositories#cloning-with-https-urls for information on currently recommended modes of authentication.
fatal: Authentication failed for 'miramar-bor.git''
```

```bash
source start
```

Enter the same github token, letsencrypt domain: we used “miramar.codefarm.pro”

```text
» Use the up and down arrow keys to navigate and press Enter to select.
  (•) production
  ( ) staging
  ( ) development
```

Select “production”, all other options are used for development when you have multiple instances pushing backups to the same child repository. Other options will assign different tags for backups that are pushed to the repo. This will help not to mix backup files together.

```text
[+] Running 4/4
 ✔ Network bor_default         Created  
 ✔ Container bor-wp-mysql-1    Created  
 ✔ Container bor-wp-wrapper-1  Created  
 ✔ Container bor-wp-apache-1   Created  
Attaching to wp-apache-1, wp-mysql-1, wp-wrapper-1
wp-mysql-1    | 2025-01-25 15:32:04-05:00 [Note] [Entrypoint]: Entrypoint script for MySQL Server 8.0.36-1debian12 started.
wp-mysql-1    | 2025-01-25 15:32:04-05:00 [Note] [Entrypoint]: Switching to dedicated user 'mysql'
wp-mysql-1    | 2025-01-25 15:32:04-05:00 [Note] [Entrypoint]: Entrypoint script for MySQL Server 8.0.36-1debian12 started.
```

Successful running docker setup output

## 4.2 Migration to a new server (non-urgent backup restore)

This scenario is used when you need to move / migrate to a new server or in case of a regular backup restore process. Given: there is a server which already contains backups and was previously set up. It means that the code on github is up to date and backup files are stored in the releases section. This is a regular procedure which can be used if you are not able to access your server but still have access to github.

Git clone child repo

Source start

Source restore -> select backup to restore

## 4.3 Hard copy backup restore (natural disaster recover)

This scenario should be executed in the most difficult situations when there is no access neither to the server (due to physical destruction, fire / water damage, etc) nor to the github. It can be a combination of a natural disaster and hacker / virus attack.

Create new VPS server

Upload zip file from USB drive

Unpack zip

## 4.4 Deployment for development purposes

The SiteFix305 software is open-source and distributed under the GNU General Public License (GNU GPL). You can fork the base repository and continue developing your own version of SiteFix305 according to your needs.

Various developer environments and popular workflows are discussed at the end of this manual to help you get started with customization and further development.

## 4.4 Disaster recovery deployment

Scenario: Total data damage due to physical server destruction or server loss. This scenario is also valid in the case when data center is not accessible due to economic or political restrictions (sanctions)

Recovery Process:

For office workers or executives (non tech):

- Contact your system administrator. In case there is no system administrator - hire a new one. This software is well documented, tested and can be maintained by a 3rd party.  
- Provide physical access to the location where the hard copy is stored  
- Unseal the file  
- Follow the procedure

For server admins, software developers and DevOps engineers:

- Retrieve the USB drive from the secure storage.  
- Verify the integrity of the backup using checksum validation.  
- Deploy the backup to a new server following the project’s deployment guide.
