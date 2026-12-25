# SiteFix305 website

This repository is a WordPress site whose front end is built and maintained by **Claude Code**.

## How it works
1. **You describe it.** The site owner explains in plain words what the site should look like and say: pages, sections, colors, text.
2. **Claude Code builds it.** Claude turns that description into a lightweight custom WordPress theme (`wp-doc/`), with no page builder.
3. **GitHub deploys it.** Every push to `main` runs a GitHub Action (`.github/workflows/deploy.yml`) that uploads the theme to the WordPress server. Changes go live in about a minute.

## What you can and can't edit in WordPress
- **The design and page content are not editable in WordPress.** Layout, colors, menus and the text of every page live in the theme code. Editing a page in wp-admin changes nothing on the live site. To change any of it, ask Claude Code.
- **Blog posts are the only part edited normally.** Write them in wp-admin (Posts → Add New), or ask Claude to write one: it adds a Markdown file to `posts/` and the deploy publishes it.

## Repository layout
- `wp-doc/` — the WordPress theme
- `posts/` — blog posts written by Claude, one Markdown file each
- `tools/` — scripts the deploy uses to publish posts
- `.github/workflows/deploy.yml` — auto-deploy to the server

## What the theme does on activation
Creates the pages it needs (Home, Blog, Emergency recovery, SiteFix Care, Who we help, Get help, and the six problem pages), sets Home as the front page and Blog as the posts page. Existing pages with the same slug are kept.

## Leads
The "Get help" form saves every request under **Leads** in wp-admin and also tries to email the admin address.

## Deploy setup (one time, on the server)
```
adduser --disabled-password --gecos "" deploy
mkdir -p /var/www/wordpress/wp-content/themes/wp-doc
chown -R deploy:www-data /var/www/wordpress/wp-content/themes/wp-doc
mkdir -p /home/deploy/.ssh
ssh-keygen -t ed25519 -N "" -f /home/deploy/.ssh/github_deploy
cat /home/deploy/.ssh/github_deploy.pub >> /home/deploy/.ssh/authorized_keys
chown -R deploy:deploy /home/deploy/.ssh && chmod 700 /home/deploy/.ssh && chmod 600 /home/deploy/.ssh/authorized_keys
cat /home/deploy/.ssh/github_deploy   # paste into the SSH_KEY secret, then delete this file
```
GitHub repo → Settings → Secrets and variables → Actions:
- `SSH_HOST` — server IP
- `SSH_USER` — `deploy`
- `SSH_KEY` — the private key printed above

## Blog posts
Write each post as `posts/<slug>.md`:
```
---
title: Post title
slug: post-title
status: draft        # or publish
excerpt: One-line summary
categories: Hacked sites
---
Markdown body...
```
On push, the workflow converts it to HTML and creates or updates the post on the server (matched by slug). Deleting a file does not delete the post in WordPress.

## Documentation (/docs/)
Technical docs for IT teams live in `docs/*.md` (front matter: `title`, `section`, `order`, `summary`). The deploy builds them into the theme and serves them at `/docs/` with a sidebar, "On this page" links and previous/next navigation. Use `!!! warning "To confirm"` blocks for open items.
