---
title: Access and security
section: Security
order: 41
summary: How the server, traffic and mail are secured, and what access we need.
---

## Transport security

All sites are served over HTTPS with certificates from Let's Encrypt, renewed automatically.

## Mail security

Outgoing mail, including monitoring alerts, is sent through Postfix and signed with OpenDKIM so receiving servers can verify it really came from the client's domain.

## Credentials

Access credentials are managed digitally and kept up to date. In the [Miramar case](/docs/case-study-miramar-hoa/), the only record of the site's credentials was an outdated printed page.

## Access we need

!!! warning "To confirm"
    How we connect to a client's server, what permissions the account needs, and how a client can revoke access.

## Encryption

!!! warning "To confirm"
    Whether snapshots are encrypted at rest and in transit, and with what method.
