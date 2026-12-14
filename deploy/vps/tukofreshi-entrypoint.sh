#!/bin/sh
set -eu

settings=/opt/drupal/web/sites/default/settings.php
if [ ! -f "$settings" ]; then
  cat > "$settings" <<'PHP'
<?php

$databases['default']['default'] = [
  'database' => getenv('DB_DATABASE') ?: 'db',
  'username' => getenv('DB_USERNAME') ?: 'db',
  'password' => getenv('DB_PASSWORD') ?: 'db',
  'prefix' => '',
  'host' => getenv('DB_HOST') ?: 'database',
  'port' => getenv('DB_PORT') ?: '3306',
  'namespace' => 'Drupal\\Core\\Database\\Driver\\mysql',
  'driver' => 'mysql',
];
$settings['hash_salt'] = getenv('DRUPAL_HASH_SALT') ?: 'replace-me';
$settings['trusted_host_patterns'] = [
  '^tukofreshifoundation\\.co\\.ke$',
  '^admin\\.tukofreshifoundation\\.co\\.ke$',
  '^server\\.ekazi\\.co\\.ke$',
  '^217\\.20\\.121\\.93$',
  '^127\\.0\\.0\\.1$',
  '^localhost$',
];
PHP
fi

mkdir -p /opt/drupal/web/sites/default/files
chown -R www-data:www-data /opt/drupal/web/sites/default/files
exec /usr/local/bin/docker-php-entrypoint "$@"
