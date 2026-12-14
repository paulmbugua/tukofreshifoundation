FROM composer:2 AS build

WORKDIR /app
COPY composer.json .gitignore ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-progress --optimize-autoloader --ignore-platform-req=ext-gd
COPY . ./

FROM drupal:11-apache

WORKDIR /opt/drupal
COPY --from=build /app /opt/drupal
COPY deploy/vps/tukofreshi-entrypoint.sh /usr/local/bin/tukofreshi-entrypoint
RUN sed -i 's/\r$//' /usr/local/bin/tukofreshi-entrypoint \
  && chmod 0755 /usr/local/bin/tukofreshi-entrypoint
RUN mkdir -p web/sites/default/files \
  && chown -R www-data:www-data web/sites/default/files \
  && chmod -R ug+rwX web/sites/default/files
ENTRYPOINT ["tukofreshi-entrypoint"]
CMD ["apache2-foreground"]
