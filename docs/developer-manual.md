---
title: "7. Developer manual"
section: Developer manual
order: 90
summary: Base repository access and the main execution flow.
---

The following section of the manual is intended for software developers, server administrators, and DevOps engineers.

![Start flow](img/start-flow.svg)

## 7.1 Obtain access to the base repository

By default, you cannot access the base repository. The main reason is that child repositories containing source code and backups (which may include user-sensitive data) cannot be set to private if the base repository is public—even though **SiteFix305** itself is open-source.  

However, if you’ve read this manual and still don’t have access, you’re likely interested in contributing! Feel free to send us a message to request access.  
![Invitation to collaborate on the base repository](img/shots/github-invite.png)
*Github email invitation screenshot*

![GitHub email invitation](img/shots/github-invite-email.png)
*Github invitation example screenshot*

## 7.2 Main execution flow

Start the application. The docker stack with all the containers will fire up.

```bash
source start
```

If .env file exists, then the docker stack will be executed bypassing creation of the .env file

1. .env.dist is used as a blueprint for .env. Create .env via running maintain/env.sh  
2. Start docker stack in the background  
3. Wait DKIM keys from wp-wrapper container  
4. Wait for SSH keys

Project execution begins with the "start" file, which determines whether it is being run for the first time. If the .env file is missing from the root directory, the software recognizes this as the initial execution. In this case, the user will be prompted to answer a series of questions in the installation dialog. You can find more details about this process in the .env file section of this manual.

After the setup is complete, all three containers will start running.
