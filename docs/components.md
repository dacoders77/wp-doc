---
title: "11. Components"
section: Developer manual
order: 140
summary: Let's Encrypt, cron and MySQL inside the stack.
---

The application operates multiple services, containers and libraries. Debugging and logs discovery can seem to be an overwhelming process since different services run in different containers and locations.

![Certs dkim flow](img/certs-dkim-flow.svg)

### 11.1 Letsencrypt service
What is let’s encrypt?  
What does it do  
Certbot  
In which container runs  
Work without https?

```text
wp-apache-1 | Starting Apache httpd web server: apache2.
wp-apache-1 | Saving debug log to /var/log/letsencrypt/letsencrypt.log
wp-apache-1 | Plugins selected: Authenticator apache, Installer apache
wp-apache-1 | Requesting a certificate for www.miramar.codefarm.pro
wp-apache-1 | Performing the following challenges:
wp-apache-1 | http-01 challenge for www.miramar.codefarm.pro
wp-apache-1 | Waiting for verification...
wp-apache-1 | Challenge failed for domain www.miramar.codefarm.pro
wp-apache-1 | http-01 challenge for www.miramar.codefarm.pro
wp-apache-1 |
wp-apache-1 | Certbot failed to authenticate some domains (authenticator: apache). The Certificate Authority reported these problems:
wp-apache-1 | Domain: www.miramar.codefarm.pro
wp-apache-1 | Type: dns
wp-apache-1 | Detail: DNS problem: NXDOMAIN looking up A for www.miramar.codefarm.pro - check that a DNS record exists for this domain; DNS problem: NXDOMAIN looking up AAAA for www.miramar.codefarm.pro - check that a DNS record exists for this domain
wp-apache-1 |
wp-apache-1 | Hint: The Certificate Authority failed to verify the temporary Apache configuration changes made by Certbot. Ensure that the listed domains point to this Apache server and that it is accessible from the internet.
wp-apache-1 |
wp-apache-1 | Cleaning up challenges
wp-apache-1 | Some challenges have failed.
wp-apache-1 | Ask for help or search for solutions at https://community.letsencrypt.org. See the logfile /var/log/letsencrypt/letsencrypt.log or re-run Certbot with -v for more details.
wp-apache-1 | Stopping Apache httpd web server: apache2.
wp-apache-1 | Starting periodic command scheduler: cron.
```

```text
Certbot failed to authenticate some domains (authenticator: apache). The Certificate Authority reported these problems:
Domain: miramar.codefarm.com
Type: unauthorized
Detail: 80.74.145.140: Invalid response from http://miramar.codefarm.com/.well-known/acme-challenge/AjHXWF_E90N-MrWdo3cmw7s3ZX37ZYLOVRsS7GvL3g4: 404
```

Let’s encrypt error logs output examples.

In the example above we can see that the certificate was not obtained and the http-01 challenge failed. Certbot places a file at the webserver which then will be accessed to prove the ownership of the domain. In the example above this challenge failed due to incorrect domain name specification during deployment of the project. The domain name entered: www.miramar.codefatm.pro and maramar.codefarm.com. Both domain name are incorrect due to the fact that only the domain name miramar.codefarm.pro is mentioned in the AAA dns record.

Letsencrypt log location: /var/log/letsencrypt/letsencrypt.log

### 11.2 Crontab
Linux job scheduler. Cron check certificate consistently. If expired - will get a new one

### 11.3 Mysql
Database server. Mysql source binaries are accessible for wp-wrapper via volumes in order to create and restore backups.
