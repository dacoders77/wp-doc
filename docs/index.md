---
title: Website Development and Cyber Security Package
section: Prologue
order: 1
summary: Software Requirements Specification for an HOA website rebuild with backups, monitoring and recovery. Developer reference.
---

## Document

| Field | Value |
|---|---|
| Document | Software Requirements Specification |
| Version | V.0.0.6 |
| Date | 11/21/2024 |
| Author | Boris B. Voinov, Indi-Engine |
| Client | Condominium association, Miramar, FL |
| Audience | Developers, server administrators, future service providers |

!!! note "Published edition"
    This is the full text of the specification. The client's name, address, phone numbers, staff names, default credentials and private file links are replaced with placeholders.

![Solution architecture](img/architecture.svg)

## Revision history

| Date | Description | Author | Comments |
|---|---|---|---|
| 11/03/24 | Basic initial version | Boris Voinov | To be reviewed |
| 11/12/24 | Revision | Boris Voinov | Document compiled |
| 11/12/24 | New set of features | Pavel Perminov | Backup strategy and deployment updated |

## Document approval

The following Software Requirements Specification has been accepted and approved by the following:

| Printed name | Title | Date |
|---|---|---|
| Client representative | Stakeholder | 11/06/24 |
| Boris B. Voinov | CEO | 11/06/24 |
| Pavel P. Perminov | Software dev head | 11/06/24 |
| Juan C. Osorio | Operation manager | 11/06/24 |

## Table of contents

| Section | Page |
|---|---|
| 1 Introduction | [Introduction](/docs/introduction/) |
| 2 Problem | [Problem](/docs/problem/) |
| 2.1 Cyber security audit and backend discovery report | [Security audit](/docs/security-audit/) |
| 2.2 Access credentials document | [Access credentials](/docs/access-credentials/) |
| 3 Solution | [Solution](/docs/solution/) |
| 4 Disclaimer | [Disclaimer](/docs/disclaimer/) |
| 5 Project stages | [Project stages](/docs/project-stages/) |
| 6 Terms and definitions | [Terms and definitions](/docs/terms-and-definitions/) |
| 7 Technology stack | [Technology stack](/docs/technology-stack/) |
| 8.1 Website configuration | [Website configuration](/docs/website-configuration/) |
| 8.2 Website update and content management | [Content management](/docs/content-management/) |
| 8.3 Linux server | [Linux server](/docs/linux-server/) |
| 8.4 GitHub code repository | [GitHub repository](/docs/github-repository/) |
| 8.5 Backup management | [Backup management](/docs/backup-management/) |
| 9 WordPress template and theme | [WordPress theme](/docs/wordpress-theme/) |
| 10 Website structure and content | [Website structure](/docs/website-structure/) |
| 10.2.1 – 10.2.11 Page specifications | [Home](/docs/page-home/), [Contact](/docs/page-contact/), [About](/docs/page-about/), [Documents](/docs/page-documents/), [Amenities](/docs/page-amenities/), [Facilities](/docs/page-facilities/), [Gallery](/docs/page-gallery/), [Login / Owners](/docs/page-login-owners/), [About v2](/docs/page-about-v2/), [Contact v2](/docs/page-contact-v2/), [Footer](/docs/page-footer/) |
| Appendix A. Manuals | [Manuals](/docs/appendix-manuals/) |
