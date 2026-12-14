# Tuko Freshi Foundation

**Nourishing Lives. Empowering Communities.**

Independent Drupal CMS 2.3.x demonstration platform for nutrition, health, food security, social protection, safeguarding, knowledge management, and programme learning in Kenya.

## Status

Stage A foundation is implemented: repository architecture, DDEV configuration, Composer constraints, a provisional accessible theme, custom foundation module, documentation, deployment templates, CI, and demo-safe content model. The Drupal runtime and automated tests are pending Docker Desktop startup and Composer installation.

All impact data, county indicators, stories, partners, and API responses must remain explicitly synthetic until verified and approved.

## Quick start

1. Start Docker Desktop.
2. `ddev start`
3. `ddev composer install`
4. `ddev drush site:install standard --account-name=admin --account-pass='use-a-local-secret'`
5. `ddev drush en tukofreshi_foundation -y`
6. `ddev launch`

See [`docs/DEPLOYMENT.md`](docs/DEPLOYMENT.md) and [`docs/IMPLEMENTATION_PLAN.md`](docs/IMPLEMENTATION_PLAN.md).

## Domains

- Public: `https://tukofreshifoundation.co.ke`
- Administration: `https://admin.tukofreshifoundation.co.ke`

The admin hostname is an access route to the same Drupal application; roles and permissions, not hostname alone, protect administration.

## Repository

Origin: `https://github.com/paulmbugua/tukofreshifoundation`

Production deployment, DNS, Cloudflare Tunnel, payment accounts, analytics, and external integrations require explicit authorization and environment secrets.
