# Tuko Freshi Foundation development guide

## Scope

This repository is the independent Tuko Freshi Foundation demonstration platform for `tukofreshifoundation.co.ke` and `admin.tukofreshifoundation.co.ke`. It must never imply affiliation with NICHE, the Government of Kenya, UNICEF, the World Bank, FCDO, or any other institution without written authorization.

## Rules

- Use Drupal CMS 2.3.x / Drupal 11 resolved through Composer and DDEV.
- Never edit Drupal core or contributed modules directly.
- Put custom PHP in `web/modules/custom/tukofreshi_foundation` and the public theme in `web/themes/custom/tukofreshi`.
- Treat all impact figures, county indicators, stories, partners, and API responses as synthetic until verified; label demo content visibly.
- Do not collect health data, child-identifying data, passwords, or secrets in demo forms.
- Export reviewed configuration to `config/sync` after structural changes.
- Run `composer validate`, PHP syntax checks, and the relevant Drupal/Playwright tests before marking work complete.
- Use English and Kiswahili architecture; medical or nutrition copy requires human review before publication.

## Local commands

```powershell
ddev start
ddev composer install
ddev drush site:install standard --account-name=admin --account-pass='change-me'
ddev drush en tukofreshi_foundation -y
ddev drush cr
```

The initial installation requires Docker Desktop to be running. Never commit a real password, uploaded files, database dump, or production `.env` file.
