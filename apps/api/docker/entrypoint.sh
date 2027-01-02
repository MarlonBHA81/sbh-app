#!/bin/sh
# Production entrypoint for the api container.
#
# Two jobs before handing off to supervisord:
#   1. Re-assert storage ownership — the media-storage named volume mounts over
#      /app/storage/app *after* the build-time chown, leaving it root-owned so
#      php-fpm (www-data) can't write uploads.
#   2. Render the php-fpm pool from environment variables, so the request
#      concurrency ceiling can be raised when you move to a bigger VPS WITHOUT
#      rebuilding the image. The stock php-fpm pool is pm.max_children=5, which
#      caps the whole app at ~5 concurrent API requests regardless of host size.
#
# Defaults below suit an ~8 GB box (each PHP child ≈ 30–80 MB resident). On a
# 4 GB box, lower PHP_FPM_MAX_CHILDREN to ~10. On 16 GB, ~48 is reasonable.
set -e

chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

: "${PHP_FPM_PM:=dynamic}"
: "${PHP_FPM_MAX_CHILDREN:=24}"
: "${PHP_FPM_START_SERVERS:=6}"
: "${PHP_FPM_MIN_SPARE_SERVERS:=4}"
: "${PHP_FPM_MAX_SPARE_SERVERS:=12}"
: "${PHP_FPM_MAX_REQUESTS:=500}"

# php-fpm refuses to start (taking the whole API down) unless
#   min_spare <= start_servers <= max_spare <= max_children.
# Pull the spares into range so lowering only PHP_FPM_MAX_CHILDREN is safe.
[ "$PHP_FPM_MAX_SPARE_SERVERS" -le "$PHP_FPM_MAX_CHILDREN" ] || PHP_FPM_MAX_SPARE_SERVERS=$PHP_FPM_MAX_CHILDREN
[ "$PHP_FPM_MIN_SPARE_SERVERS" -le "$PHP_FPM_MAX_SPARE_SERVERS" ] || PHP_FPM_MIN_SPARE_SERVERS=$PHP_FPM_MAX_SPARE_SERVERS
[ "$PHP_FPM_START_SERVERS" -le "$PHP_FPM_MAX_SPARE_SERVERS" ] || PHP_FPM_START_SERVERS=$PHP_FPM_MAX_SPARE_SERVERS
[ "$PHP_FPM_START_SERVERS" -ge "$PHP_FPM_MIN_SPARE_SERVERS" ] || PHP_FPM_START_SERVERS=$PHP_FPM_MIN_SPARE_SERVERS

# Drop-in named to sort AFTER the base www.conf and the image's zz-docker.conf,
# so these [www] directives win. Unset directives (user, group, listen=9000)
# are inherited from the base pool.
{
  echo "; Generated at container start from PHP_FPM_* env — do not edit by hand."
  echo "[www]"
  echo "pm = ${PHP_FPM_PM}"
  echo "pm.max_children = ${PHP_FPM_MAX_CHILDREN}"
  if [ "$PHP_FPM_PM" = "dynamic" ]; then
    echo "pm.start_servers = ${PHP_FPM_START_SERVERS}"
    echo "pm.min_spare_servers = ${PHP_FPM_MIN_SPARE_SERVERS}"
    echo "pm.max_spare_servers = ${PHP_FPM_MAX_SPARE_SERVERS}"
  fi
  # Recycle a worker after N requests so a slow per-request leak can't grow
  # unbounded over days of uptime.
  echo "pm.max_requests = ${PHP_FPM_MAX_REQUESTS}"
} > /usr/local/etc/php-fpm.d/zzz-pool.conf

exec supervisord -c /etc/supervisord.conf
