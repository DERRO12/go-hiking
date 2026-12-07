#!/usr/bin/env bash
# Tefxia Outdoors: update the live site from GitHub.
#
#   cd ~/test.kibokogroup.com && bash deploy.sh
#
# Pulls the latest code, installs PHP packages, runs database migrations (which also carry
# content updates such as the rebrand), refreshes caches. Your .env, uploads in storage/ and
# everything the admin changed in the database are kept.
# Use `bash deploy.sh --no-pull` when cPanel's Git tool has already pulled the code.
set -euo pipefail
cd "$(dirname "$0")"

# Use PHP 8.3+ (Laravel 13). cPanel's EasyApache path is tried first.
PHP=${PHP:-php}
for p in /opt/cpanel/ea-php84/root/usr/bin/php /opt/cpanel/ea-php83/root/usr/bin/php; do
    if [ -x "$p" ]; then PHP="$p"; break; fi
done
echo "Using $($PHP -r 'echo PHP_VERSION;') at $PHP"

# Shared hosting limits processes/threads; stop git from spawning many ("unable to create threaded lstat")
git config core.preloadIndex false; git config index.threads 1; git config pack.threads 1; git config checkout.workers 1

if [ "${1:-}" != "--no-pull" ]; then
    echo "==> Pulling latest code"
    # files the server itself writes (logs, caches, built assets) must never block a pull
    git checkout -- storage/logs storage/framework bootstrap/cache public/build 2>/dev/null || true
    git pull --ff-only origin main
fi

echo "==> Composer packages"
if [ -f vendor/autoload.php ] && [ "${COMPOSER_INSTALL:-0}" != "1" ]; then
    echo "    Using the vendor/ folder from git (set COMPOSER_INSTALL=1 to reinstall)"
else
if [ ! -f "$HOME/composer.phar" ] && ! command -v composer >/dev/null 2>&1; then
    echo "    Composer not found, installing it to ~/composer.phar"
    ( cd "$HOME" && $PHP -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" && $PHP composer-setup.php --quiet --filename=composer.phar && rm -f composer-setup.php ) || true
fi
if [ -f "$HOME/composer.phar" ]; then
    $PHP "$HOME/composer.phar" install --no-dev --optimize-autoloader --no-interaction || echo "    composer install failed, using the vendor/ folder from git"
elif command -v composer >/dev/null 2>&1; then
    composer install --no-dev --optimize-autoloader --no-interaction || echo "    composer install failed, using the vendor/ folder from git"
else
    echo "    No Composer available, using the vendor/ folder from git"
fi
fi
echo "==> Maintenance mode on"
$PHP artisan down --retry=10 || true

echo "==> Database migrations (schema + content updates)"
$PHP artisan migrate --force

echo "==> Storage link, permissions, caches"
[ -L public/storage ] || $PHP artisan storage:link || true
chmod -R 775 storage bootstrap/cache || true
$PHP artisan optimize:clear
$PHP artisan optimize

echo "==> Maintenance mode off"
$PHP artisan up
echo "Deployed $(git log -1 --format='%h %s')"
