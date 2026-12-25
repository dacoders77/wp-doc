---
title: "7. Technology stack"
section: Reference
order: 31
summary: Operating system, runtime, database, tooling and services.
---

| Term | Definition |
| :---- | :---- |
| Debian Linux | A free and open-source operating system (OS) popular for its stability and security. It's a popular choice for servers due to its wide range of software packages and focus on security. Website: https://www.debian.org/ |
| MySQL | A popular open-source relational database management system (RDBMS). It's known for its speed, reliability, and ease of use. MySQL is commonly used for a wide range of applications, from simple websites to complex web applications. Website: https://www.mysql.com/ |
| PHP | A general-purpose scripting language widely used for creating dynamic and interactive web pages. It's known for its ease of use and extensive libraries for various functionalities. Website: https://www.php.net/ |
| Docker | A platform for developing, deploying, and running applications in containers.  Containers provide a lightweight, portable, and isolated environment for running applications. Docker simplifies development, testing, and deployment by packaging code and its dependencies together. Website: https://www.docker.com/ |
| GitHub | A cloud-based hosting platform for version control using Git. It allows developers to collaborate on projects by tracking changes in code, managing different versions, and coordinating development efforts. GitHub offers free accounts with public repositories and paid plans for private repositories with additional features. Website: https://github.com/ |
| Let's Encrypt | A free, automated, and open certificate authority (CA) that provides SSL/TLS certificates for websites. Let's Encrypt simplifies the process of obtaining and installing these certificates, which are essential for securing communication between web servers and browsers. Website: https://letsencrypt.org/ |
| OpenDKIM | An open-source software application that implements the DKIM (DomainKeys Identified Mail) email authentication standard. DKIM helps in preventing email spoofing by digitally signing outgoing emails, allowing verification of the sender's domain. Website: http://www.opendkim.org/ |
| Composer | : A dependency manager for PHP used to declare and manage the libraries and frameworks required by a PHP project. Composer simplifies the process of installing and updating these dependencies, ensuring consistency and compatibility. Website: https://getcomposer.org/ |
| Apache | A free and open-source web server software. It's one of the most popular web servers globally, known for its reliability, performance, and security. Apache can host websites and applications, serving content to users who access them through their web browsers. Website: https://httpd.apache.org/ |
| Cron | A scheduling tool used in Linux/Unix systems to execute tasks and commands automatically at specific times or intervals. Cron allows automating repetitive tasks, such as backups, system maintenance, or data processing. |
| Postfix | A free and open-source mail transfer agent (MTA) used for sending and receiving emails on servers. Postfix is popular for its reliability, flexibility, and wide range of configuration options. It can be integrated with other email server components like DKIM and Let's Encrypt for secure email handling. Website: https://www.postfix.org/documentation.html  |

*Table 2: Technology stack*

!!! warning "Versions to confirm"
    The SRS records PHP 7.4 on the legacy site and Divi 4.7.4 (legacy) / 4.27.2 (current at the time of the audit). Pin the production versions of Debian, Docker, Apache, PHP, MySQL, Composer, Postfix and OpenDKIM here.
