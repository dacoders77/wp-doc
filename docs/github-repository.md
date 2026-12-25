---
title: "8.4 GitHub code repository"
section: Features, services and backlog
order: 43
summary: Code archive, monitoring and manual review.
---

![Monitoring loop](img/monitoring.svg)

To safeguard the project’s code, all source code changes will be systematically backed up to a GitHub repository on a daily schedule, with the flexibility to increase this frequency to hourly if needed.

Custom Cybersecurity Monitoring: A specialized cybersecurity application will continuously monitor the codebase by comparing the current production version with the archived version on GitHub. If unauthorized changes are detected, the application will alert both the server admin and the designated cybersecurity officer via email, enabling them to respond immediately.

Manual Review Process: Upon receiving a notification of changes, a manual review process will be initiated to confirm whether these alterations were authorized. If the changes were unauthorized, steps will be taken to revert to the previous code version and reinforce security protocols, ensuring the site remains protected against potential breaches.

This rigorous approach to code security helps ensure any changes to the codebase are intentional and verified, significantly reducing the risk of undetected vulnerabilities.
