# VPS production runbook

The VPS is the production runtime. It needs Docker Engine and the Compose plugin; DDEV is not required.

## First deployment

```bash
git clone https://github.com/paulmbugua/tukofreshifoundation.git /opt/apps/tukofreshifoundation
cd /opt/apps/tukofreshifoundation/deploy/vps
cp .env.example .env
chmod 600 .env
nano .env
docker compose config --quiet
docker compose build web
docker compose up -d database web
docker compose ps
```

Install Drupal only after the database health check succeeds. Use a unique production admin password interactively or through a secret manager.

## Release workflow

```bash
cd /opt/apps/tukofreshifoundation
git fetch origin
git checkout main
git pull --ff-only origin main
cd deploy/vps
docker compose build web
docker compose up -d database web
docker compose exec -T web vendor/bin/drush updatedb -y
docker compose exec -T web vendor/bin/drush config:import -y
docker compose exec -T web vendor/bin/drush cache:rebuild
docker compose ps
```

Back up the database and uploaded files before each release, including copies outside the VPS. Roll back by deploying the previous Git commit and restoring the matching database backup when required.

## Direct-production rule

Production changes are made in Git and deployed as immutable image rebuilds. Do not modify PHP, Twig, YAML, or Composer files inside a running container; those edits disappear on the next rebuild and cannot be audited or rolled back.
