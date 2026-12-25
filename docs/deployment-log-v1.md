---
title: "15. Old deployment log"
section: Appendix
order: 200
summary: First deployment notes on Windows.
---

```bash
git clone https://github.com/indi-engine/miramar.git
```

Get a copy of the repository

```bash
docker-compose up --build
```

Build the docker environment

```text
[+] Running 6/7
 ✔ Network miramar_default                 Created                                                                                                                                                            0.2s
 ✔ Volume "miramar_opendkim"               Created                                                                                                                                                            0.0s
 ✔ Volume "miramar_letsencrypt"            Created                                                                                                                                                            0.0s
 ✔ Volume "miramar_mysql_server_data"      Created                                                                                                                                                            0.0s
 ✔ Volume "miramar_mysql_client_binaries"  Created                                                                                                                                                            0.0s
 ✔ Container miramar-wp-mysql-1            Created                                                                                                                                                            0.8s
 - Container miramar-wp-wrapper-1          Creating                                                                                                                                                           0.3s
Error response from daemon: invalid volume specification: '/run/desktop/mnt/host/c/Users/Nextb/ppp/miramar:/:rw': invalid mount config for type "bind": invalid specification: destination can't be '/'
```

```text
Error response from daemon: invalid volume specification: '/run/desktop/mnt/host/c/py/ppp:/:rw': invalid mount config for type "bind": invalid specification: destination can't be '/'
```

On windows  
.env file is not created -> run env.sh  
In windows powershell - no way to execute linux shell script -> install wsl (Windows Subsystem for Linux)

```bash
wsl -- install
```

Or use git bash

```bash
./env.sh
```

Execute the script (git bash)

```text
# [Required and used if] your repo is a private one - to auth GitHub CLI to download db dump file(s) listed in MYSQL_DUMP from
# repo 'latest'-release assets on github in case if such file(s) does not exists in data/ directory so far at the init-step of
# wp-mysql container, as db dump file(s) are not stored directly in repository, so they're not there after you cloned the repo
GH_TOKEN=
```

```text
# [Optional] Domain name(s) for which to obtain Let's Encrypt SSL certificate during wp-apache-container start. You should
# specify domain name here only after you make sure that current WordPress instance is really available via that domain
# name over HTTP, and if yes - you can specify domain name here to make this instance available over HTTPS as well
# If you prefer not to specify domain name right now - it's ok to postpone that but keep in mind you'll have to re-create
# wp-apache-container then via 'docker-compose up -d wp-apache' command for changes in .env file to take effect
LETS_ENCRYPT_DOMAIN=
```

If your WordPress site is accessible via a domain (for example, example.com), you should set the LETS_ENCRYPT_DOMAIN variable to this domain name. If you don’t have a domain yet or don’t want to set it up at the moment, you can leave it empty, but you will need to update it later.

```text
# [Optional] Domain name(s) for which to generate DKIM-keys and prepare info about DNS-records required to be set for
# each of those domains to make sure outgoing emails have valid signatures and are not recognized as spam by Gmail and
# other services. Also, this is useful in case when you want to setup WordPress instance to be available on a subdomain,
# but you still want outgoing emails to be sent from email address at main domain rather than that subdomain.
# If kept empty - value from LETS_ENCRYPT_DOMAIN is used by default
EMAIL_SENDER_DOMAIN=
```

The EMAIL_SENDER_DOMAIN variable in your .env file is used to specify the domain name that will be used for sending emails. This is typically used to configure DKIM (DomainKeys Identified Mail) and DNS records to ensure outgoing emails from your WordPress instance are properly authenticated and not marked as spam by email services like Gmail.

There are the following of deployment:

- Production  
- Staging  
- Development

Production is used for live services

Staging is for ..

Development is used for local development. Email functionality will not work under this option since there is no domain name attached to the project. Nkip records and other settings must be entered in order to prove that you are the owner of the domain name, it’s real and you are not a fake person. Otherwise emails will not be delivered.

After the execution the .env file will be created which can be edited manually afterwards.

```text
docker-compose up
[+] Running 3/3
 ✔ Container miramar-wp-mysql-1    Recreated                                                                                                                                                                  1.2s
 ✔ Container miramar-wp-wrapper-1  Created                                                                                                                                                                    0.3s
 ✔ Container miramar-wp-apache-1   Created                                                                                                                                                                    0.5s
Attaching to wp-apache-1, wp-mysql-1, wp-wrapper-1
wp-mysql-1    | exec /usr/local/bin/custom-entrypoint.sh: no such file or directory
wp-mysql-1 exited with code 0
Gracefully stopping... (press Ctrl+C again to force)
dependency failed to start: container miramar-wp-mysql-1 is unhealthy
```

Determine line endings:

```bash
file custom-entrypoint.sh
```

CRLF line endings, the file will not be executed:  
custom-entrypoint.sh: Bourne-Again shell script, ASCII text executable, with CRLF line terminators !!!!!!!!!!!!!!!!!!

```bash
docker ps
```

Show running containers

![docker ps: three containers up and running](img/shots/docker-ps.png)
Docker stack is operating well, 3 containers are up and running

Navigate to 127.0.0.1  
![Fresh WordPress install screen at 127.0.0.1](img/shots/wp-install.png)
![WordPress installed](img/shots/wp-install-success.png)
![WordPress login page](img/shots/wp-login.png)
If you see brand new wordpress, it means that back-ups didn’t work. Because have already had a development version of the site which is not the same as default (shown above)
