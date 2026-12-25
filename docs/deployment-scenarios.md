---
title: "8. Deployment scenarios"
section: Developer manual
order: 100
summary: Local development on Windows/macOS and hard copy deployment.
---

There are multiple deployment and installation strategies available such as production deployment for live application use, development installation for local testing and a few more.

## 8.1 Local development installation

Since most of the development is done under Windows, the following scenarios will describe exactly this case. Not all the features of the SiteFix305 will work due to OS restrictions, lack of real domain name and few more constraints.

### 8.1.1 Local none-linux deployment. Solution 1

Deployed on a local computer under non linux OS.  
Why? Most of the development is performed on Windows or MacOS based computers. Bash script files execution will not be possible. Installation in Linux, including Linux with GUI will be similar to live server deployment.

The following features will not work:

SSH certificate  
Send mail

Outgoing mail will be sent but will not be delivered since the DKIM record will not confirm the ownership of the domain and all the mail will be blocked as spam.

Steps:

1. Clone repo  
2. Rename docker-compose.yml to bak  
3. Create new docker-compose.yml  
4. Make a minimal container  
5. Mount the whole work dir of the project as volume  
6. Run container  
7. Go to container  
8. Fix line endings for LS instead of CRLF for files: start, maintain/functions.sh  
9. Execute Source start. Last step will fail?  
10. Stop container  
11. Go back to live docker-compose file  
12. Run stack

### 8.1.2 Local none-linux deployment. Solution 2

In this case we will not create a temporary container to execute the installation script (source start). This scenario is still a “from scratch” type of deployment. We will manually create a copy of the file .env.dist and add all the variables directly after which we will perform the execution of the stack via

docker-compose up --build

1. Clone the repo  
2. Copy .env.dist  
3. Add variables  
4. Start docker stack

## 8.2 Hard copy backup deployment

Prerequisites:  
You have a VPS server, zipped archive file and you want to restore a backup.

VPS project dir location home/miramar-bor  
A zipped archive is approximate file size is 650mb (fresh wordpress and a theme)

```bash
scp miramar-bor.zip root@pass:/home
```

For very large files, unstable networks might cause interruptions. If this occurs, consider using rsync with the --partial option, which allows resuming interrupted transfers

```bash
rsync --partial --progress miramar-bor.zip root@pass:/home
```

Transfer ip file via ss to VPS

Executable right of all sh and executable files may be lost - check it

Describe how to make a hard copy from VPS. How to create that zip file, how to download it via ssh, etc

This scenario shows the way of deploying the project after server loss (total data damage, physical loss, etc). The Hard copy of the project will be used.

Power independent  
Doesn’t have a connection to any network including internet

Impossible to damage using any type of software

Physical destruction of the device - is the only risk
