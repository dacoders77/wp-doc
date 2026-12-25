---
title: "1. Introduction"
section: Overview
order: 20
summary: What SiteFix305 is and who this manual is for.
---

This software is an application primarily developed using Linux Bash scripts for automated backup creation and restoration. It is open-source and distributed under the GNU General Public License (GNU GPL). Designed to operate within a Docker environment, it efficiently manages backups across multiple services and containers.

![Architecture](img/architecture.svg)

The primary objective of this software is to provide a highly secure and reliable backup solution, specifically tailored for WordPress—one of the most widely used free and open-source content management systems (CMS).

A key feature of the software is its ability to create highly secure, power-independent backups in the form of hard copies. These backups are invaluable in extraordinary scenarios such as server failures, natural disasters, or other critical emergencies, ensuring that data remains accessible even under adverse conditions.  

The application offers an efficient and user-friendly approach to safeguarding data, leveraging Docker's containerized architecture for flexibility and scalability. By automating backup and restoration processes, it ensures consistent performance and simplifies the maintenance of WordPress installations.  

This manual is intended for both administrators and developers. Administrators will find detailed instructions on deploying the application, configuring backup settings, and restoring data when needed. Developers can explore sections on the project’s architecture, contributing to its enhancement, or continuing its development through forks. Whether for routine backup management or extending functionality, this software is an essential tool for ensuring the security and resilience of WordPress environments.
