# WP Doc theme

Lightweight WordPress theme for WP Doc (WordPress emergency recovery and backups). No page builder.

- `wp-doc/` — the theme
- `.github/workflows/deploy.yml` — every push to `main` uploads the theme to the server

## What the theme does on activation
Creates the pages it needs (Home, Blog, Emergency recovery, WP Doc Care, Who we help, Get help, and the six problem pages), sets Home as the front page and Blog as the posts page. Existing pages with the same slug are kept.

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
