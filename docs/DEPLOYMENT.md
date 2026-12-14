# Deployment

Production runs directly on Docker Engine with Docker Compose on the VPS; DDEV is optional for local development. Deploy from Git, build an immutable web image, keep database and private files on persistent volumes, and run database updates/configuration imports through Drush. Use a fresh secret store, HTTPS, backups, health checks, and an approved rollback plan.

The first deployment and release procedure is documented in `deploy/vps/README.md`.

Cloudflare Tunnel should expose `tukofreshifoundation.co.ke` and `admin.tukofreshifoundation.co.ke` only after the origin is healthy. Never commit the tunnel UUID credential or production environment file.
