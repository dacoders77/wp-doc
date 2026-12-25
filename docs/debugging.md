---
title: "Debugging and common errors"
section: Troubleshooting
order: 180
summary: Logs, line endings, permissions, entrypoints and certificates.
---

You can access logs even if the stack failed to run. Use

docker-compose logs wp-wrapper

To log access via default container name specified in docker-compose.yml, not the id or name of the running or previously run container.  

### 10.1.1 CRLF / LF line ending common issue

To convert all .sh files with CRLF line endings to LF line endings in a directory (and its subdirectories), you can use the following command:

```bash
find . -type f -name "*.sh" -exec sed -i 's/\r//' {} \;
```

### 10.1.1 Wp-mysql didn’t start

![wp-mysql did not start: /usr/bin/mysql not found](img/shots/wp-mysql-failed.png)

Problem:  
Mysql binary file or folder is not found

Solution:  
Make sure the latest version is set in the docker-compose. Manually delete the image. Rebuild the stack

### 10.1.1 Https is not working

![Let's Encrypt challenge failed](img/shots/https-failed.png)
```text
wp-apache-1   | Requesting a certificate for bor.com
wp-apache-1   | Performing the following challenges:
wp-apache-1   |
wp-apache-1   | Hint: The Certificate Authority failed to verify the temporary Apache configuration changes made by Certbot. Ensure that the listed domains point to this Apache server and that it is accessible from the internet.
wp-apache-1   |
wp-apache-1   | Challenge failed for domain bor.com
wp-apache-1   | http-01 challenge for bor.com
wp-apache-1   | Cleaning up challenges
wp-apache-1   | Some challenges have failed.
wp-apache-1   | Ask for help or search for solutions at https://community.letsencrypt.org. See the logfile /var/log/letsencrypt/letsencrypt.log or re-run Certbot with -v for more details.
```

Problem:  
Letsencrypt certificate is not obtained, can’t access the project via https. Http is working fine

Solution:  
Make sure that the domain name is spelled correctly. [www.mysite.com](http://www.mysite.com) and mysite.com is not the same. Make sure that AAA dns record is correct.

### 10.1.1 Custom-entrypoint.sh not found

Problem:  
No custom-entrypoint.sh file is found on stack startup.

Solution:  
Check line ending for file, if other .sh or command files are not running, the problem most likely is the same. Line ending must be in linux format - LF. Window line ending will not allow files to run since they are executed in the linux environment. This happens under non-linux development environments.

### 10.1.1 Custom-entrypoint.sh not found

Problem:  
No custom-entrypoint.sh file is found on stack startup.

Solution:  
Check line ending for file, if other .sh or command files are not running, the problem most likely is the same. Li

```text
wp-mysql-1    | Current repo 'dacoders77/miramar-bor' NOT EXISTS or IS PRIVATE on GitHub, so unable download file
wp-mysql-1    | SQL dump file 'dump.sql.gz' is not found, assuming blank WordPress instance setup
```

### 10.1.1 Docker: command not found

On windows - most likely delete this chapter

This is wp-mysql container  
Make sure the latest container is specified in docker-compose.yml. December 2024: mysql:8.0.40-debian. Or use mysql:latest  
Official docs: [https://hub.docker.com/_/mysql/tags](https://hub.docker.com/_/mysql/tags)

Stopped at:  
Waiting for DKIM-keys to be prepared..bash: docker: command not found  
.bash: docker: command not found

On docker-compose up --build

Can’t continue

Failed execution steps:  
Executed on windows from container  
Not everything from Source start executed

On docker-compose up --build, from entry point /usr/bin/mysql binaries not found  
Switched to mysql:8.0.40-debian # mysql:8.0.36-debian  
Started running good. Doesn't ask for entry-point

### 10.1.1 Custom-entrypoint.sh no such file or directory

On windows  
On docker-compose up:  
![custom-entrypoint.sh: no such file or directory](img/shots/entrypoint-missing.png)
```text
PS C:\Users\Nextb\ppp\miramar-bor> docker-compose up
[+] Running 8/8
 ✔ Network miramar-bor_default                 Created                                                                                                                         0.1s
 ✔ Volume "miramar-bor_mysql_client_binaries"  Created                                                                                                                         0.0s
 ✔ Volume "miramar-bor_letsencrypt"            Created                                                                                                                         0.0s
 ✔ Volume "miramar-bor_opendkim"               Created                                                                                                                         0.0s
 ✔ Volume "miramar-bor_mysql_server_data"      Created                                                                                                                         0.0s
 ✔ Container miramar-bor-wp-mysql-1            Created                                                                                                                         0.3s
 ✔ Container miramar-bor-wp-wrapper-1          Created                                                                                                                         0.3s
 ✔ Container miramar-bor-wp-apache-1           Created                                                                                                                         0.4s
Attaching to wp-apache-1, wp-mysql-1, wp-wrapper-1
wp-mysql-1    | exec /usr/local/bin/custom-entrypoint.sh: no such file or directory
wp-mysql-1 exited with code 0
Gracefully stopping... (press Ctrl+C again to force)
dependency failed to start: container miramar-bor-wp-mysql-1 is unhealthy
PS C:\Users\Nextb\ppp\miramar-bor>
```

We can see that all the containers and volumes were created successfully but the entry-point didn’t execute due to a generic error.

Fix line endings, and executional rights  
At this step will fix all the *.sh entry points at the same time in order not to get back to the same issue 3 times.

### 10.1.1 Exec format error. Missing executable rights

*.sh files do not have executable rights  
File encoding must be UTF-8 without BOM

On docker-compose up:  
![exec format error](img/shots/exec-format-error.png)
```text
PS C:\Users\Nextb\ppp\miramar-bor> docker-compose up  
[+] Running 4/4  
 ✔ Network miramar-bor_default         Created                                                                                                                                 0.1s
 ✔ Container miramar-bor-wp-mysql-1    Created                                                                                                                                 0.3s
 ✔ Container miramar-bor-wp-wrapper-1  Created                                                                                                                                 0.2s
 ✔ Container miramar-bor-wp-apache-1   Created                                                                                                                                 0.4s
Attaching to wp-apache-1, wp-mysql-1, wp-wrapper-1
wp-mysql-1    | exec /usr/local/bin/custom-entrypoint.sh: exec format error
wp-mysql-1 exited with code 0
wp-mysql-1    | exec /usr/local/bin/custom-entrypoint.sh: exec format error
Gracefully stopping... (press Ctrl+C again to force)
dependency failed to start: container miramar-bor-wp-mysql-1 is unhealthy
```

Use to set executable right for all *.sh files:

```bash
find . -type f -name "*.sh" -exec chmod +x {} \;
```

Observe all the *.sh files and check permissions:

```bash
find . -type f -name "*.sh" -exec ls -l {} \;
```

Or run the script :

```bash
source set-exec
```

### 10.1.1 #!/bin/bash: No such file or directory

Windows  
On docker-compose up --build

```text
wp-mysql-1    | jq is already the newest version (1.6-2.1).
wp-mysql-1    | 0 upgraded, 0 newly installed, 0 to remove and 30 not upgraded.
wp-mysql-1    | MYSQL_DUMP is 'dump.sql.gz'
wp-mysql-1    | /usr/local/bin/functions.sh: line 1: ﻿#!/bin/bash: No such file or directory
Gracefully stopping... (press Ctrl+C again to force)
```

Remove all the volumes, check that all entry points .sh files does not have BOM and rebuild the stack:

```bash
docker volume rm $(docker volume ls -q)
```

### 10.1.1  Unable to start container process

On linux

Run the stack

```text
root@24doc:/home/miramar-bor# docker-compose up
[+] Running 4/4
 ✔ Network miramar-bor_default         Created                                                                     0.3s
 ✔ Container miramar-bor-wp-mysql-1    Created                                                                     0.2s
 ✔ Container miramar-bor-wp-wrapper-1  Created                                                                     0.1s
 ✔ Container miramar-bor-wp-apache-1   Created                                                                     0.1s
Attaching to wp-apache-1, wp-mysql-1, wp-wrapper-1
Error response from daemon: failed to create task for container: failed to create shim task: OCI runtime create failed: runc create failed: unable to start container process: error during container init: exec: "/usr/local/bin/custom-entrypoint.sh": permission denied: unknown
```

This is a common error: line endings or executable permissions of command files are lost. Let’s check the permissions of the file.

```text
root@24doc:/home/miramar-bor/compose/wp-wrapper# ls -l docker-entrypoint.sh
-rw-rw-rw- 1 root root 3904 Dec 24 21:14 docker-entrypoint.sh
```

Or you can test the file for executable permissions this way:

```bash
test -x docker-entrypoint.sh && echo "Executable" || echo "Not executable"
```

Set executable permissions:

```bash
chmod +x docker-entrypoint.sh
```

Find all files and display permissions:

```bash
find . -type f -name "*.sh" -exec ls -l {} \;
```

```text
-rw-rw-rw- 1 root root 564 Dec 24 21:14 ./maintain/uploads-restore.sh
-rw-rw-rw- 1 root root 454 Dec 24 21:14 ./maintain/dump-restore.sh
-rw-rw-rw- 1 root root 509 Dec 24 21:14 ./maintain/uploads-backup.sh
-rw-rw-rw- 1 root root 408 Dec 24 21:14 ./maintain/env.sh
-rw-rw-rw- 1 root root 297 Dec 24 21:14 ./maintain/uploads-prepare.sh
-rw-rw-rw- 1 root root 28851 Dec 24 21:14 ./maintain/functions.sh
-rw-rw-rw- 1 root root 765 Dec 24 21:14 ./maintain/mail-check.sh
-rw-rw-rw- 1 root root 490 Dec 24 21:14 ./maintain/dump-backup.sh
-rw-rw-rw- 1 root root 1659 Dec 24 21:14 ./maintain/mail-config.sh
-rw-rw-rw- 1 root root 651 Dec 24 21:14 ./maintain/dump-prepare.sh
-rwxrwxrwx 1 root root 3904 Dec 24 21:14 ./compose/wp-wrapper/docker-entrypoint.sh
-rw-rw-rw- 1 root root 4209 Dec 24 21:14 ./compose/wp-apache/docker-entrypoint.sh
-rw-rw-rw- 1 root root 4211 Dec 24 22:17 ./compose/wp-mysql/docker-entrypoint.sh
```

All files do not have executable permissions except one - /wp-wrapper/docker-entrypoint.sh

Set executable permissions for all *.sh files:

```bash
find . -type f -name "*.sh" -exec chmod +x {} \;
```

Now we can see that all files have executable permissions:

```text
-rwxrwxrwx 1 root root 564 Dec 24 21:14 ./maintain/uploads-restore.sh
-rwxrwxrwx 1 root root 454 Dec 24 21:14 ./maintain/dump-restore.sh
-rwxrwxrwx 1 root root 509 Dec 24 21:14 ./maintain/uploads-backup.sh
-rwxrwxrwx 1 root root 408 Dec 24 21:14 ./maintain/env.sh
-rwxrwxrwx 1 root root 297 Dec 24 21:14 ./maintain/uploads-prepare.sh
-rwxrwxrwx 1 root root 28851 Dec 24 21:14 ./maintain/functions.sh
```

### 10.1.1 Command 'docker-compose' not found

Appears on a fresh installation for the first time:

```text
Command 'docker-compose' not found, but can be installed with:
snap install docker          # version 27.2.0, or
apt  install docker-compose  # version 1.29.2-6.3
See 'snap info docker' for additional versions.
Command 'docker' not found, but can be installed with:
snap install docker         # version 27.2.0, or
apt  install docker.io      # version 26.1.3-0ubuntu1
apt  install podman-docker  # version 5.0.3+ds1-5ubuntu1
See 'snap info docker' for additional versions.
Waiting for DKIM-keys to be prepared..Command 'docker' not found, but can be installed with:
```

### 10.1.1 ERROR: The Compose file './docker-compose.yml' is invalid

```text
ERROR: The Compose file './docker-compose.yml' is invalid because:
services.wp-wrapper.depends_on contains unsupported option: 'restart'
Error response from daemon: No such container: bor-wp-wrapper-1
Waiting for DKIM-keys to be prepared..Error response from daemon: No such container: bor-wp-wrapper-1
.Error response from daemon: No such container: bor-wp-wrapper-1
.Error response from daemon: No such container: bor-wp-wrapper-1
.Error response from daemon: No such container: bor-wp-wrapper-1
.Error response from daemon: No such container: bor-wp-wrapper-1
.Error response from daemon: No such container: bor-wp-wrapper-1
.Error response from daemon: No such container: bor-wp-wrapper-1
```

The Docker-compose version is too old. Update

### 10.1.1 Dependency failed to start: container is unhealthy

```text
wp-mysql-1    | GitHub CLI installed successfully.
wp-mysql-1    | GraphQL: Could not resolve to a Repository with the name 'dacoders77/miramar-bor.git'. (repository)
dependency failed to start: container bor-wp-mysql-1 is unhealthy
root@vultr:/home/bor#
```
