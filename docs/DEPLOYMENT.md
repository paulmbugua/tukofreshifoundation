# Deployment

Local: start Docker Desktop, then run `ddev start`, `ddev composer install`, Drupal installation, module enablement, and configuration export. Production must use a fresh secret store, persistent database/private-files volumes, HTTPS, backups, a staging smoke test, and an approved rollback plan.

Cloudflare Tunnel should expose `tukofreshifoundation.co.ke` and `admin.tukofreshifoundation.co.ke` only after the origin is healthy. Never commit the tunnel UUID credential or production environment file.
