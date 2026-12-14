# Testing plan and evidence

Current evidence: `git diff --check` and static review are available; runtime tests are blocked because Docker Desktop's Linux engine is not running and PHP/Composer are not installed on the host.

Once the engine is available, run Composer validation/audit, Drush status, configuration import, Drupal functional tests, PHP syntax checks, Playwright smoke tests, keyboard navigation, responsive checks at 360/390/768/1024/1440/1920, and Lighthouse/axe audits. Record only executed tests as passed.
