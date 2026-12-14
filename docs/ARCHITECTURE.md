# Architecture

Drupal CMS 2.3.x is the application distribution. Drupal core, contributed modules, custom code, configuration, Canvas/page entities, content, media, and secrets are treated as separate portability concerns.

The public hostname and admin hostname route to the same application. Access is controlled by Drupal permissions, moderation, private files, trusted host configuration, and (in production) network and identity controls.

Custom extension points:

- `web/modules/custom/tukofreshi_foundation`: Foundation-specific routes, content model, demo-data safeguards, and future integration adapters.
- `web/themes/custom/tukofreshi`: provisional public theme and design tokens.
- `config/sync`: reviewed, exported configuration only.
- `deploy/vps`: production-oriented container and tunnel templates; credentials remain outside Git.
