---
title: "5. Features"
section: Deployment and usage
order: 70
summary: Commands: start, backup, restore, reset, cleanup, hardcopy.
---

SiteFix305 contains a number of features that are accessible via command line execution. An open SSH or PowerShell VPS session is required to operate the features. The commands are executed the Linux way, starting with

![Commands](img/commands.svg)

source

Most of the commands execute various functions from functions.sh:

Root  
```text
├── maintain
│           ├── functions.sh            functions file
│           ├── mail-check.sh
│           └── ..
│
├── start                   commands
├── backup
├── restore
└── ..
```
*File and commands structure*

## 5.1 Start

Initial command when the project is deployed for the first time. .env file will be created at this step which doesn’t exist at the initial state. The file .env.dist will be used as a blueprint and all the variables that are not blank will be requested from the user. The .env file contains a number of important settings of the application such as: time zone, email sender domain, ssl domain, backups rotation, etc. The detailed .enf file description can be found [here](/docs/stack-settings/#132-file-env)

The following prerequisite must be met before the deployment:

1. Edit .env.dist file. Add all things that you need  
2. Obtain GitHub token

## 5.2 Backup

Creates a manual backup.

## 5.3 Restore

Restores a backup manually.

## 5.4 Reset

Resets the docker stack to an initial condition including the deletion of the volume and networks.

## 5.5 Cleanup

Cleans up the workspace.

## 5.6 Make zipped backup

This command will manually create a zip file which will contain a full copy of all the files and folders. After the deployment, you will be able to work with github and push commits and backups.

```bash
source hardcopy
```

## 5.7 Restore zipped backup

There is no specific "restore" feature. Restoring a zipped backup, which is a standard ZIP archive, is straightforward: simply extract its contents and execute the file. Once extracted, the stack will be deployed and ready for execution.

## 5.8 Restore wordpress with no SiteFix305

This is not a feature but a procedure for running a WordPress instance outside the SiteFix305 environment.

To do this, extract the contents of the zipped backup file. Then, create a new YAML file that includes only the WordPress and MySQL containers. Configure the database connection by updating the docker-compose.yml file and WordPress settings. Finally, deploy the stack using only these two containers.

If you need a fresh copy of the official WordPress container, you can find it here:  
[https://hub.docker.com/_/wordpress](https://hub.docker.com/_/wordpress)
