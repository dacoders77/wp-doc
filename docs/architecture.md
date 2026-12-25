---
title: "3. Architecture"
section: Architecture
order: 10
summary: Three containers on a Linux VPS, backups on GitHub.
---

The software operates within a Docker environment deployed on a Linux-based Virtual Private Server (VPS). The stack comprises three containers, each dedicated to specific features and services.  

![Architecture](img/architecture.svg)

1. WordPress Container: This container hosts and runs the WordPress instance.  
2. Database Server Container: This container manages the database operations required for WordPress.  
3. Business Logic Container: This container executes the core functionality and manages the application's main processes.  

Each container performs distinct tasks that contribute to the overall functionality of the application, which will be detailed in this manual. The primary feature of the software is its robust backup capability. Backups are created on a scheduled basis but can also be executed or restored manually. Additionally, backups can be restored directly from a USB flash drive for enhanced portability and convenience. The backup files, including source code and assets, are securely stored on GitHub, ensuring reliable access and version control.  

Architecture conceptual diagram:

```text
├── base repository            base repository
└── child repository           forked repository for backups
    └── docker                 docker stack
        ├── word-press
        ├── mysql              containers
        └── service
```

*Architecture diagram*
