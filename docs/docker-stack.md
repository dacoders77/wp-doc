---
title: "12. Docker stack and container structure"
section: Developer manual
order: 150
summary: Development requirements, volumes and the three containers.
---

The docker stack contains 3 containers each of which performs a specific function described in this chapter. All the startup information is contained in docker-compose.yml

![Volumes](img/volumes.svg)

## 12.1 Development environment (move form here?)

Most development environments are deployed on Windows or macOS, which can lead to a number of issues, such as missing executable rights, incorrect line endings, file encoding problems, cached volumes, etc. These obstacles are generally not present on Linux-based operating systems. After cloning a repository and pulling/pushing changes to GitHub, line endings may be set to Windows style instead of Linux style, which can also cause issues when running the stack. Common errors and workarounds can be found on the Errors and debugging chapter.

Development environment requirements (mostly Windows):

| Requisite | Description |
| :---- | :---- |
| Encoding | UTF-8 with no BOM |
| Line endings | LF |
| File execution | Executable rights enabled |

*Table: Development environment reqs*

## 10.2 Volumes

Volumes and bind mounts  
Volumes - for the whole stack  
Bind mounts for each container

You can discover volumes without running the whole stack, use a tmp container:

```bash
docker run --rm -it -v mysql_server_data:/shared-data ubuntu bash
```

Show opendkim volume contents, keys, etc

Stacks’ volumes description:

| Volume | Description |
| :---- | :---- |
|  mysql_server_data:  |  |
|  mysql_client_binaries: | The mysql executable files are obtained automatically when the container is created. Then these files are copied to the volume and executed from wp-wrapper container to make and restore database backups  |
|  letsencrypt: |  |
|  opendkim: |  |

## 12.3 Container: wp-apache

This is the official Wordpress docker container: [https://hub.docker.com/_/wordpress](https://hub.docker.com/_/wordpress)  
Apache web server container.  
Show only files that we operate: execs, logs, etc.  
Talk about what files are loaded to containers during deployment, what files are accessed via volumes

Setup files location: /compose/wp-apache/

Files:

| File | Description |
| :---- | :---- |
| docker-entrypoint.sh | Our own entrypoint which will be renamed to custom-entrypoint.sh on stack build while mounting volumes. After the execution of this file the original entrypoint of the container will start |
| Dockerfile | Generic docker file. Updates the OS in the container. Tools and features installation like Python, Certbot, Opendkim, etc. Some apache settings |
| php.system.ini | Php custom settings. Limits file uploads to 20MB. Disables dangerous PHP functions like exec and shell_exec for security. Logs PHP errors to /var/log/vol/php.log. Disables dynamic loading of PHP extensions. Turns off OPcache to avoid caching for performance. If enabled, the open_basedir setting would restrict file access to certain directories. This configuration ensures security, controls file uploads, and manages PHP performance. |
| wp-customfilters.php | Modifies URLs in WordPress content to use the correct scheme and domain (helpful when switching between local development environments and production). It ensures any URLs in attachment links, post content, and site URL settings are updated with the correct host. It provides a custom 404 redirection to a /not-found/ page for better user experience when a page is not found. This functionality is useful in environments where the domain or scheme might change (such as moving between a local development environment and a production environment), especially if SSL certificates and HTTPS are involved |

## 12.4 Container: wp-mysql

Show

Files:

| File | Description |
| :---- | :---- |
| docker-entrypoint.sh | Entrypoint file. Handles the setup of MySQL data, including downloading and importing SQL dump files, installing necessary tools, and ensuring the container is properly initialized |

## 12.5 Container: wp-wrapper

Show

Files:

| File | Description |
| :---- | :---- |
| docker-entrypoint.sh | Our own entrypoint which will be renamed to custom-entrypoint.sh on stack build while mounting volumes. After the execution of this file the original entrypoint of the container will start |
| Dockerfile |  |
| php.system.ini |  |
| wp-customfilters.php |  |
